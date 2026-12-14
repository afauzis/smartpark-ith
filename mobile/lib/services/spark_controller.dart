import 'dart:async';
import 'dart:convert';
import 'package:firebase_database/firebase_database.dart';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import '../models/spark_models.dart';
import '../utils/sha256.dart';
import 'local_storage.dart';
import 'spark_api_service.dart';

class VehicleSearchResult {
  final bool found;
  final bool inActiveSlot;
  final bool waitingInQueue;
  final String title;
  final String detail;
  final String? slotLabel;
  final String? plate;
  final String? uniqueCode;

  const VehicleSearchResult({
    required this.found,
    required this.title,
    required this.detail,
    this.inActiveSlot = false,
    this.waitingInQueue = false,
    this.slotLabel,
    this.plate,
    this.uniqueCode,
  });
}

class SparkController extends ChangeNotifier {
  static const String firebaseRestRoot =
      'https://smartpark-ith-default-rtdb.firebaseio.com';

  final SparkLocalStore _store = SparkLocalStore();
  final SparkApiService _api = SparkApiService();

  SparkLiveSnapshot _liveSnapshot = SparkLiveSnapshot.empty();
  SparkLiveSnapshot? _simulatedSnapshot;
  SparkUser? _currentUser;
  String? _apiToken;
  String? _customBaseUrl;
  String? _lastWorkingBaseUrl;
  bool _darkMode = false;
  bool _gateBusy = false;
  bool _authBusy = false;
  final List<String> _liveNotifications = <String>[];
  final Map<String, String> _previousSlotStatus = <String, String>{};

  StreamSubscription<DatabaseEvent>? _rtdbSubscription;
  Timer? _restPollTimer;
  Timer? _uiCountdownTimer;
  bool _receivedRealtimeEvent = false;
  bool _disposed = false;
  String? _previousSlotsSignature;
  DateTime? _lastLiveChangeAt;
  bool? _lastKnownFullState;
  String? _lastDetectedSlotForUser;

  SparkLiveSnapshot get snapshot => _simulatedSnapshot ?? _liveSnapshot;
  bool get isSimulationMode => _simulatedSnapshot != null;
  SparkUser? get user => _currentUser;
  bool get isLoggedIn => _currentUser != null;
  bool get isAdmin => _currentUser?.isAdmin ?? false;
  bool get darkMode => _darkMode;
  bool get gateBusy => _gateBusy;
  bool get authBusy => _authBusy;
  List<String> get liveNotifications => List.unmodifiable(_liveNotifications);

  bool get isEspOnline {
    if (isSimulationMode) return true;
    final last = _lastLiveChangeAt;
    if (last == null) return false;
    return DateTime.now().difference(last).inSeconds <= 20;
  }

  String get espStatusLabel => isEspOnline ? 'ONLINE' : 'OFFLINE';

  String get espDetailLabel {
    if (isSimulationMode) return 'Mode simulasi aktif';
    final last = _lastLiveChangeAt;
    if (last == null) return 'Belum ada update sensor baru dari ESP32';
    final secs = DateTime.now().difference(last).inSeconds;
    final elapsed = secs < 5
        ? 'baru saja'
        : (secs < 60 ? '$secs dtk' : '${secs ~/ 60} mnt');
    return isEspOnline
        ? 'Update sensor $elapsed lalu'
        : 'Terakhir aktif $elapsed lalu';
  }

  String get effectiveBaseUrl {
    if (_customBaseUrl != null && _customBaseUrl!.trim().isNotEmpty) {
      return SparkApiService.normalizeBaseUrl(_customBaseUrl!);
    }
    if (_lastWorkingBaseUrl != null && _lastWorkingBaseUrl!.isNotEmpty) {
      return _lastWorkingBaseUrl!;
    }
    if (_liveSnapshot.remoteApiUrl != null &&
        _liveSnapshot.remoteApiUrl!.trim().isNotEmpty) {
      return SparkApiService.normalizeBaseUrl(_liveSnapshot.remoteApiUrl!);
    }
    return SparkApiService.defaultBaseUrl();
  }

  List<String> _candidateBaseUrls() {
    final seen = <String>{};
    final list = <String>[
      if (_customBaseUrl != null && _customBaseUrl!.trim().isNotEmpty)
        SparkApiService.normalizeBaseUrl(_customBaseUrl!),
      if (_lastWorkingBaseUrl != null && _lastWorkingBaseUrl!.isNotEmpty)
        _lastWorkingBaseUrl!,
      if (_liveSnapshot.remoteApiUrl != null &&
          _liveSnapshot.remoteApiUrl!.trim().isNotEmpty)
        SparkApiService.normalizeBaseUrl(_liveSnapshot.remoteApiUrl!),
      'http://192.168.100.244:8000',
      'http://10.0.2.2:8000',
      'http://localhost:8000',
    ];
    return list.where((u) => seen.add(u)).toList();
  }

  String? get customBaseUrl => _customBaseUrl;

  ParkingSlotData? get autoDetectedUserSlot {
    final u = _currentUser;
    if (u == null) return null;
    final myPlate = normalizeAlphaNum(u.vehiclePlate);
    final myCode = normalizeAlphaNum(u.parkingCode);
    if (myPlate.isEmpty && myCode.isEmpty) return null;

    for (final s in snapshot.slots) {
      if (!s.isOccupied) continue;
      final sPlate = normalizeAlphaNum(s.plat);
      final sCode = normalizeAlphaNum(s.kodeUnik);
      if ((myPlate.isNotEmpty && sPlate == myPlate) ||
          (myCode.isNotEmpty && sCode == myCode)) {
        return s;
      }
    }
    return null;
  }

  OcrQueueEntry? get autoDetectedUserInQueue {
    final u = _currentUser;
    if (u == null) return null;
    final myPlate = normalizeAlphaNum(u.vehiclePlate);
    final myCode = normalizeAlphaNum(u.parkingCode);
    if (myPlate.isEmpty && myCode.isEmpty) return null;

    for (final q in snapshot.waitingQueue) {
      final qPlate = normalizeAlphaNum(q.plat);
      final qCode = normalizeAlphaNum(q.kodeUnik);
      if ((myPlate.isNotEmpty && qPlate == myPlate) ||
          (myCode.isNotEmpty && qCode == myCode)) {
        return q;
      }
    }
    return null;
  }

  Future<void> initialize({
    bool enableFirebase = true,
    bool loadStorage = true,
  }) async {
    if (loadStorage) {
      await _store.load();
      _darkMode = _store.get<bool>('dark_mode') ?? false;
      _customBaseUrl = _store.get<String>('api_base_url');
      _apiToken = _store.get<String>('api_token');
      final savedUser = _store.getMap('user');
      if (savedUser != null) {
        _currentUser = SparkUser.fromMap(savedUser);
      }
      _safeNotify();
    }

    if (enableFirebase) {
      _startRealtimeStreams();
    }

    if (_apiToken != null &&
        _apiToken!.isNotEmpty &&
        _currentUser != null &&
        !_currentUser!.isCloudFallback) {
      unawaited(refreshUserProfile());
    }
  }

  void _startRealtimeStreams() {
    try {
      _rtdbSubscription?.cancel();
      _rtdbSubscription = FirebaseDatabase.instance.ref().onValue.listen(
        (event) {
          _receivedRealtimeEvent = true;
          final rootMap = asMap(event.snapshot.value);
          _applyRootData(rootMap);
        },
        onError: (_) {
          _receivedRealtimeEvent = false;
        },
      );
    } catch (_) {
      _receivedRealtimeEvent = false;
    }

    unawaited(refreshRealtimeViaRest());
    _restPollTimer?.cancel();
    _restPollTimer = Timer.periodic(const Duration(seconds: 4), (_) {
      if (!_receivedRealtimeEvent) {
        unawaited(refreshRealtimeViaRest());
      }
    });

    _uiCountdownTimer?.cancel();
    _uiCountdownTimer = Timer.periodic(const Duration(seconds: 5), (_) {
      _safeNotify();
    });
  }

  Future<void> refreshRealtimeViaRest() async {
    try {
      final res = await http
          .get(Uri.parse('$firebaseRestRoot/.json'))
          .timeout(const Duration(seconds: 5));
      if (res.statusCode >= 200 && res.statusCode < 300) {
        final decoded = jsonDecode(res.body);
        if (decoded is Map) {
          _applyRootData(Map<String, dynamic>.from(decoded));
        }
      }
    } catch (_) {}
  }

  void _applyRootData(Map<String, dynamic> rootMap) {
    final smartpark = rootMap.containsKey('smartpark')
        ? asMap(rootMap['smartpark'])
        : rootMap;
    final slotsSignature = jsonEncode(asMap(smartpark['slots']));
    if (_previousSlotsSignature == null) {
      _previousSlotsSignature = slotsSignature;
    } else if (slotsSignature != _previousSlotsSignature) {
      _previousSlotsSignature = slotsSignature;
      _lastLiveChangeAt = DateTime.now();
    }

    final next = SparkLiveSnapshot.fromRootMap(
      rootMap,
      syncedAt: DateTime.now(),
    );

    final isFullNow = next.isFull;
    if (_lastKnownFullState != null && _lastKnownFullState != isFullNow) {
      final timeNow = _formatClock(DateTime.now());
      _pushNotification(
        isFullNow
            ? 'Area parkir penuh (3/3 slot terisi) • $timeNow'
            : 'Slot parkir kembali tersedia (${next.availableCount} kosong) • $timeNow',
      );
    }
    _lastKnownFullState = isFullNow;

    for (final slot in next.slots) {
      final prev = _previousSlotStatus[slot.key];
      if (prev != null && prev != slot.status) {
        final timeNow = _formatClock(DateTime.now());
        final detail = slot.isOccupied
            ? '${slot.label} kini TERISI'
            : '${slot.label} kini KOSONG & siap digunakan';
        _pushNotification('$detail • $timeNow');
      }
      _previousSlotStatus[slot.key] = slot.status;
    }

    _liveSnapshot = next;

    final detected = autoDetectedUserSlot;
    if (detected != null) {
      if (_lastDetectedSlotForUser != detected.label) {
        _lastDetectedSlotForUser = detected.label;
        final timeNow = _formatClock(DateTime.now());
        _pushNotification(
          'Kamera AI mendeteksi kendaraanmu (${_currentUser?.vehiclePlate ?? detected.plat}) di ${detected.label} • $timeNow',
        );
      }
    } else {
      _lastDetectedSlotForUser = null;
    }

    _safeNotify();
  }

  void _pushNotification(String message) {
    _liveNotifications.insert(0, message);
    if (_liveNotifications.length > 10) {
      _liveNotifications.removeRange(10, _liveNotifications.length);
    }
  }

  Future<void> toggleDarkMode() async {
    _darkMode = !_darkMode;
    await _store.set('dark_mode', _darkMode);
    _safeNotify();
  }

  Future<void> setCustomServerUrl(String? url) async {
    final cleaned = url?.trim() ?? '';
    _customBaseUrl = cleaned.isEmpty
        ? null
        : SparkApiService.normalizeBaseUrl(cleaned);
    _lastWorkingBaseUrl = null;
    await _store.set('api_base_url', _customBaseUrl);
    _safeNotify();
  }

  Future<Map<String, dynamic>> testServerConnection([String? candidateUrl]) {
    final target = (candidateUrl != null && candidateUrl.trim().isNotEmpty)
        ? candidateUrl
        : effectiveBaseUrl;
    return _api.pingInfo(target);
  }

  void toggleSimulationPreview() {
    if (_simulatedSnapshot != null) {
      _simulatedSnapshot = null;
      _safeNotify();
      return;
    }

    final nowStr = _formatDateTime(
      DateTime.now().subtract(const Duration(minutes: 14)),
    );
    _simulatedSnapshot = SparkLiveSnapshot.fromRootMap({
      'antrean_plat': {
        'antrean_11': {
          'kode_unik': 'PK-9A2F10',
          'plat': 'DD 8821 XY',
          'slot': '-',
          'status': 'menunggu_slot',
          'waktu_gerbang': _formatDateTime(DateTime.now()),
        },
        'antrean_10': {
          'kode_unik': 'PK-5C3B56',
          'plat': 'DB 3630 EN',
          'slot': 'slot_a',
          'status': 'terpakai',
          'waktu_gerbang': nowStr,
        },
        'antrean_9': {
          'kode_unik': 'PK-77BB70',
          'plat': 'W 4568 QF',
          'slot': 'slot_b',
          'status': 'terpakai',
          'waktu_gerbang': nowStr,
        },
      },
      'smartpark': {
        'gate': 'CLOSE',
        'gate_override': true,
        'gate_updated_at': 0,
        'gate_last_actor': 'Admin Syafiq',
        'gate_last_source': 'Simulasi Expo',
        'slots': {
          'slot_a': {
            'status': 'TERISI',
            'jarak': 2.4,
            'ldr': 920,
            'plat': 'DB 3630 EN',
            'kode_unik': 'PK-5C3B56',
            'waktu_parkir': nowStr,
          },
          'slot_b': {
            'status': 'TERISI',
            'jarak': 3.1,
            'ldr': 860,
            'plat': 'W 4568 QF',
            'kode_unik': 'PK-77BB70',
            'waktu_parkir': nowStr,
          },
          'slot_c': {
            'status': 'KOSONG',
            'jarak': 14.2,
            'ldr': 3480,
            'plat': '-',
            'kode_unik': '-',
            'waktu_parkir': '-',
          },
        },
      },
    }, isSimulated: true);
    _safeNotify();
  }

  Future<String> login({
    required String email,
    required String password,
  }) async {
    _authBusy = true;
    _safeNotify();
    try {
      for (final candidate in _candidateBaseUrls()) {
        try {
          final result = await _api.login(
            baseUrl: candidate,
            email: email,
            password: password,
          );
          _lastWorkingBaseUrl = candidate;
          _apiToken = result.token;
          _currentUser = result.user;
          await _persistAuth();
          return result.message;
        } on ApiException catch (e) {
          if (!e.isNetworkError) rethrow;
        }
      }

      // Seamless Cloud Sync fallback via Firebase Realtime Database mirror
      return await _loginViaCloudMirror(email, password);
    } finally {
      _authBusy = false;
      _safeNotify();
    }
  }

  Future<String> _loginViaCloudMirror(String email, String password) async {
    final normalizedEmail = email.trim().toLowerCase();
    final accountKey = sha256Hex(normalizedEmail);
    final expectedHash = computeCloudCredentialHash(normalizedEmail, password);

    try {
      final res = await http
          .get(
            Uri.parse(
              '$firebaseRestRoot/smartpark/mobile_accounts/$accountKey.json',
            ),
          )
          .timeout(const Duration(seconds: 6));

      if (res.statusCode >= 200 && res.statusCode < 300) {
        final decoded = jsonDecode(res.body);
        if (decoded is Map) {
          final accountMap = Map<String, dynamic>.from(decoded);
          final storedHash = '${accountMap['credential_hash'] ?? ''}';
          if (storedHash.isNotEmpty && storedHash == expectedHash) {
            accountMap['is_cloud_fallback'] = true;
            _apiToken = null;
            _currentUser = SparkUser.fromMap(accountMap);
            await _persistAuth();
            return 'Berhasil masuk ke akun ${_currentUser!.name}.';
          }
          if (storedHash.isNotEmpty && storedHash != expectedHash) {
            throw const ApiException('Email atau kata sandi tidak sesuai.');
          }
        }
      }
    } on ApiException {
      rethrow;
    } catch (_) {}

    throw const ApiException(
      'Akun belum ditemukan atau kata sandi salah. Jika baru mendaftar di Web lokal, jalankan: php artisan serve --host=0.0.0.0',
    );
  }

  Future<String> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
    String? vehiclePlate,
  }) async {
    _authBusy = true;
    _safeNotify();
    try {
      for (final candidate in _candidateBaseUrls()) {
        try {
          final result = await _api.register(
            baseUrl: candidate,
            name: name,
            email: email,
            password: password,
            passwordConfirmation: passwordConfirmation,
            vehiclePlate: vehiclePlate,
          );
          _lastWorkingBaseUrl = candidate;
          _apiToken = result.token;
          _currentUser = result.user;
          await _persistAuth();
          return result.message;
        } on ApiException catch (e) {
          if (!e.isNetworkError) rethrow;
        }
      }

      return await _registerViaCloudMirror(
        name: name,
        email: email,
        password: password,
        vehiclePlate: vehiclePlate,
      );
    } finally {
      _authBusy = false;
      _safeNotify();
    }
  }

  Future<String> _registerViaCloudMirror({
    required String name,
    required String email,
    required String password,
    String? vehiclePlate,
  }) async {
    final normalizedEmail = email.trim().toLowerCase();
    if (normalizedEmail == 'admin@ith.ac.id') {
      throw const ApiException('Email admin sudah terdaftar.');
    }

    final accountKey = sha256Hex(normalizedEmail);
    final credHash = computeCloudCredentialHash(normalizedEmail, password);
    final cleanedPlate =
        (vehiclePlate != null && vehiclePlate.trim().isNotEmpty)
        ? vehiclePlate.trim().toUpperCase()
        : null;

    try {
      final existingRes = await http
          .get(
            Uri.parse(
              '$firebaseRestRoot/smartpark/mobile_accounts/$accountKey.json',
            ),
          )
          .timeout(const Duration(seconds: 5));
      if (existingRes.statusCode == 200) {
        final existing = jsonDecode(existingRes.body);
        if (existing is Map && existing.isNotEmpty) {
          throw const ApiException(
            'Email ini sudah terdaftar. Silakan gunakan menu Masuk.',
          );
        }
      }

      final newUser = SparkUser(
        id: DateTime.now().millisecondsSinceEpoch ~/ 1000,
        name: name.trim(),
        email: normalizedEmail,
        role: 'dosen_mahasiswa',
        isAdmin: false,
        vehiclePlate: cleanedPlate,
        isCloudFallback: true,
      );

      final payload = newUser.toJson()..['credential_hash'] = credHash;
      final putRes = await http
          .put(
            Uri.parse(
              '$firebaseRestRoot/smartpark/mobile_accounts/$accountKey.json',
            ),
            headers: {'Content-Type': 'application/json'},
            body: jsonEncode(payload),
          )
          .timeout(const Duration(seconds: 6));

      if (putRes.statusCode >= 200 && putRes.statusCode < 300) {
        _apiToken = null;
        _currentUser = newUser;
        await _persistAuth();
        return 'Akun SPARK ITH berhasil dibuat.';
      }
    } on ApiException {
      rethrow;
    } catch (_) {}

    throw const ApiException(
      'Gagal mendaftarkan akun. Periksa koneksi internet perangkat.',
    );
  }

  Future<void> _patchCloudAccount(SparkUser updatedUser) async {
    try {
      final accountKey = sha256Hex(updatedUser.email.trim().toLowerCase());
      await http
          .patch(
            Uri.parse(
              '$firebaseRestRoot/smartpark/mobile_accounts/$accountKey.json',
            ),
            headers: {'Content-Type': 'application/json'},
            body: jsonEncode(updatedUser.toJson()),
          )
          .timeout(const Duration(seconds: 5));
    } catch (_) {}
  }

  Future<void> refreshUserProfile() async {
    final token = _apiToken;
    if (token == null || token.isEmpty) return;
    try {
      final fresh = await _api.fetchMe(baseUrl: effectiveBaseUrl, token: token);
      _currentUser = fresh;
      await _persistAuth();
      _safeNotify();
    } on ApiException catch (e) {
      if (e.statusCode == 401) {
        await logout();
      }
    }
  }

  Future<String> updateProfile({
    required String name,
    required String email,
    String? vehiclePlate,
  }) async {
    final u = _currentUser;
    if (u == null) throw const ApiException('Silakan masuk terlebih dahulu.');

    if (_apiToken != null && _apiToken!.isNotEmpty && !u.isCloudFallback) {
      final updated = await _api.updateProfile(
        baseUrl: effectiveBaseUrl,
        token: _apiToken!,
        name: name,
        email: email,
        vehiclePlate: vehiclePlate,
      );
      _currentUser = updated;
      await _persistAuth();
      _safeNotify();
      return 'Profil & nomor plat berhasil disinkronkan.';
    }

    final cleanedPlate =
        (vehiclePlate != null && vehiclePlate.trim().isNotEmpty)
        ? vehiclePlate.trim().toUpperCase()
        : null;
    _currentUser = u.copyWith(
      name: name.trim(),
      email: email.trim(),
      vehiclePlate: cleanedPlate,
    );
    await _persistAuth();
    unawaited(_patchCloudAccount(_currentUser!));
    _safeNotify();
    return 'Profil & identitas kendaraan berhasil diperbarui.';
  }

  Future<String> saveParkingSlot(String slotLabel) async {
    final u = _currentUser;
    if (u == null) throw const ApiException('Silakan masuk terlebih dahulu.');

    if (_apiToken != null && _apiToken!.isNotEmpty && !u.isCloudFallback) {
      try {
        final updated = await _api.updateParking(
          baseUrl: effectiveBaseUrl,
          token: _apiToken!,
          action: 'save',
          slot: slotLabel,
        );
        _currentUser = updated;
        await _persistAuth();
        _pushNotification('Lokasi parkir disimpan di $slotLabel');
        _safeNotify();
        return 'Lokasi parkir di $slotLabel tersimpan & sinkron dengan Web.';
      } on ApiException catch (e) {
        if (!e.isNetworkError) rethrow;
      }
    }

    final now = DateTime.now();
    final item = ParkingHistoryItem(
      slot: slotLabel,
      action: 'Masuk',
      time: '${_formatDateTime(now)} WITA',
      timestampMs: now.millisecondsSinceEpoch,
    );
    _currentUser = u.copyWith(
      activeParkingSlot: slotLabel,
      activeParkingTime: '${_formatClock(now)} WITA',
      activeParkingTimestampMs: now.millisecondsSinceEpoch,
      parkingHistory: [item, ...u.parkingHistory].take(15).toList(),
    );
    await _persistAuth();
    unawaited(_patchCloudAccount(_currentUser!));
    _pushNotification('Lokasi parkir disimpan di $slotLabel');
    _safeNotify();
    return 'Lokasi parkir disimpan di $slotLabel.';
  }

  Future<String> clearParkingSlot() async {
    final u = _currentUser;
    if (u == null) return 'Selesai.';

    if (_apiToken != null && _apiToken!.isNotEmpty && !u.isCloudFallback) {
      try {
        final updated = await _api.updateParking(
          baseUrl: effectiveBaseUrl,
          token: _apiToken!,
          action: 'clear',
        );
        _currentUser = updated;
        await _persistAuth();
        _pushNotification('Sesi parkir ditandai selesai.');
        _safeNotify();
        return 'Sesi parkir ditandai selesai.';
      } on ApiException catch (e) {
        if (!e.isNetworkError) rethrow;
      }
    }

    final now = DateTime.now();
    final prevSlot = u.activeParkingSlot ?? 'SLOT';
    final item = ParkingHistoryItem(
      slot: prevSlot,
      action: 'Selesai',
      time: '${_formatDateTime(now)} WITA',
      timestampMs: now.millisecondsSinceEpoch,
    );
    _currentUser = u.copyWith(
      clearActiveSlot: true,
      parkingHistory: [item, ...u.parkingHistory].take(15).toList(),
    );
    await _persistAuth();
    unawaited(_patchCloudAccount(_currentUser!));
    _pushNotification('Sesi parkir ditandai selesai.');
    _safeNotify();
    return 'Sesi parkir selesai.';
  }

  Future<String> triggerGateCommand({
    required String status,
    bool override = true,
  }) async {
    if (!isAdmin) {
      throw const ApiException(
        'Akses ditolak! Hanya Admin yang dapat mengontrol gerbang.',
      );
    }

    _gateBusy = true;
    _safeNotify();
    try {
      if (_apiToken != null &&
          _apiToken!.isNotEmpty &&
          !(_currentUser?.isCloudFallback ?? true)) {
        try {
          final msg = await _api.sendGateCommand(
            baseUrl: effectiveBaseUrl,
            token: _apiToken!,
            status: status,
            override: override,
          );
          unawaited(refreshRealtimeViaRest());
          return msg;
        } on ApiException catch (e) {
          if (!e.isNetworkError) rethrow;
        }
      }

      final now = DateTime.now();
      final ts = now.millisecondsSinceEpoch;
      final actorName = _currentUser?.name ?? 'Admin Mobile';
      final formattedTime = '${_formatDateTime(now)} WITA';

      await http
          .patch(
            Uri.parse('$firebaseRestRoot/smartpark.json'),
            headers: {'Content-Type': 'application/json'},
            body: jsonEncode({
              'gate': status,
              'gate_updated_at': ts,
              'gate_override': override,
              'gate_last_actor': actorName,
              'gate_last_source': 'Mobile Admin',
            }),
          )
          .timeout(const Duration(seconds: 5));

      await http
          .post(
            Uri.parse('$firebaseRestRoot/smartpark/gate_logs.json'),
            headers: {'Content-Type': 'application/json'},
            body: jsonEncode({
              'status': status,
              'override': override,
              'actor': actorName,
              'source': 'Mobile Admin',
              'time': formattedTime,
              'timestamp_ms': ts,
            }),
          )
          .timeout(const Duration(seconds: 5));

      unawaited(refreshRealtimeViaRest());

      return status == 'OPEN'
          ? 'Sinyal BUKA GERBANG terkirim ke ESP32 (palang membuka 4 detik).'
          : 'Sinyal Firebase direset ke CLOSE.';
    } finally {
      _gateBusy = false;
      _safeNotify();
    }
  }

  Future<String> manageOcrQueue({
    required String action,
    String? queueKey,
  }) async {
    if (!isAdmin) {
      throw const ApiException(
        'Akses ditolak! Fitur ini khusus Admin SPARK ITH.',
      );
    }

    if (_apiToken != null &&
        _apiToken!.isNotEmpty &&
        !(_currentUser?.isCloudFallback ?? true)) {
      try {
        final msg = await _api.manageOcrQueue(
          baseUrl: effectiveBaseUrl,
          token: _apiToken!,
          action: action,
          queueKey: queueKey,
        );
        unawaited(refreshRealtimeViaRest());
        return msg;
      } on ApiException catch (e) {
        if (!e.isNetworkError) rethrow;
      }
    }

    if (action == 'skip' && queueKey != null) {
      await http
          .patch(
            Uri.parse('$firebaseRestRoot/antrean_plat/$queueKey.json'),
            headers: {'Content-Type': 'application/json'},
            body: jsonEncode({'status': 'dilewati', 'slot': '-'}),
          )
          .timeout(const Duration(seconds: 5));
      unawaited(refreshRealtimeViaRest());
      return 'Antrean $queueKey ditandai dilewati.';
    }

    final updates = <String, dynamic>{};
    for (final item in snapshot.waitingQueue) {
      updates['${item.key}/status'] = 'dilewati';
      updates['${item.key}/slot'] = '-';
    }

    if (updates.isNotEmpty) {
      await http
          .patch(
            Uri.parse('$firebaseRestRoot/antrean_plat.json'),
            headers: {'Content-Type': 'application/json'},
            body: jsonEncode(updates),
          )
          .timeout(const Duration(seconds: 5));
      unawaited(refreshRealtimeViaRest());
      return 'Semua antrean menunggu berhasil dibersihkan.';
    }

    return 'Tidak ada antrean menunggu yang perlu dibersihkan.';
  }

  Future<VehicleSearchResult> searchVehicle(String rawQuery) async {
    final cleaned = rawQuery.trim().toUpperCase();
    final normQuery = normalizeAlphaNum(cleaned);
    if (normQuery.isEmpty) {
      return const VehicleSearchResult(
        found: false,
        title: 'Masukkan nomor plat atau kode unik',
        detail: 'Contoh: DB 3630 EN atau PK-5C3B56',
      );
    }

    String? derivedCode;
    if (!normQuery.startsWith('PK') &&
        _apiToken != null &&
        _apiToken!.isNotEmpty) {
      derivedCode = await _api.lookupParkingCode(
        baseUrl: effectiveBaseUrl,
        token: _apiToken!,
        platNomor: cleaned,
      );
    }
    final normDerived = normalizeAlphaNum(derivedCode);

    for (final s in snapshot.slots) {
      if (!s.isOccupied) continue;
      final sPlate = normalizeAlphaNum(s.plat);
      final sCode = normalizeAlphaNum(s.kodeUnik);
      if (sPlate == normQuery ||
          sCode == normQuery ||
          (normDerived.isNotEmpty && sCode == normDerived)) {
        return VehicleSearchResult(
          found: true,
          inActiveSlot: true,
          slotLabel: s.label,
          plate: s.plat,
          uniqueCode: s.hasUniqueCode ? s.kodeUnik : derivedCode,
          title: 'Ditemukan aktif di ${s.label}',
          detail:
              'Plat: ${s.plat} • Kode: ${s.hasUniqueCode ? s.kodeUnik : (derivedCode ?? '-')} • Durasi: ${s.durationLabel()} (Jarak ${s.jarakLabel})',
        );
      }
    }

    for (final q in snapshot.queueEntries) {
      final qPlate = normalizeAlphaNum(q.plat);
      final qCode = normalizeAlphaNum(q.kodeUnik);
      if (qPlate == normQuery ||
          qCode == normQuery ||
          (normDerived.isNotEmpty && qCode == normDerived)) {
        if (q.isWaiting) {
          return VehicleSearchResult(
            found: true,
            waitingInQueue: true,
            plate: q.plat,
            uniqueCode: q.kodeUnik,
            title: 'Berada di Antrean Gerbang (#${q.number})',
            detail:
                'Plat ${q.plat} (${q.kodeUnik}) tercatat di kamera pukul ${q.waktuGerbang}, menunggu masuk ke slot.',
          );
        }
        return VehicleSearchResult(
          found: true,
          plate: q.plat,
          uniqueCode: q.kodeUnik,
          slotLabel: q.assignedSlotLabel,
          title: 'Tercatat di Riwayat Antrean #${q.number}',
          detail:
              'Plat ${q.plat} (${q.kodeUnik}) sempat masuk ke ${q.assignedSlotLabel} (${q.waktuGerbang}), namun saat ini sudah keluar.',
        );
      }
    }

    return VehicleSearchResult(
      found: false,
      title: 'Kendaraan "$cleaned" tidak ditemukan',
      detail:
          'Tidak terdeteksi pada 3 slot aktif maupun riwayat antrean kamera OCR.',
    );
  }

  Future<void> logout() async {
    final token = _apiToken;
    if (token != null && token.isNotEmpty) {
      unawaited(_api.logout(baseUrl: effectiveBaseUrl, token: token));
    }
    _apiToken = null;
    _currentUser = null;
    await _store.set('api_token', null);
    await _store.set('user', null);
    _safeNotify();
  }

  Future<void> _persistAuth() async {
    await _store.set('api_token', _apiToken);
    await _store.set('user', _currentUser?.toJson());
  }

  String _formatClock(DateTime dt) =>
      '${dt.hour.toString().padLeft(2, '0')}:${dt.minute.toString().padLeft(2, '0')}';

  String _formatDateTime(DateTime dt) =>
      '${dt.year}-${dt.month.toString().padLeft(2, '0')}-${dt.day.toString().padLeft(2, '0')} ${_formatClock(dt)}:${dt.second.toString().padLeft(2, '0')}';

  void _safeNotify() {
    if (!_disposed) notifyListeners();
  }

  @override
  void dispose() {
    _disposed = true;
    _rtdbSubscription?.cancel();
    _restPollTimer?.cancel();
    _uiCountdownTimer?.cancel();
    super.dispose();
  }
}
