Map<String, dynamic> asMap(dynamic value) =>
    value is Map ? Map<String, dynamic>.from(value) : <String, dynamic>{};

int asInt(dynamic value) =>
    value is num ? value.toInt() : int.tryParse('$value') ?? 0;

double asDouble(dynamic value) =>
    value is num ? value.toDouble() : double.tryParse('$value') ?? 0.0;

String cleanText(dynamic value, {String fallback = '-'}) {
  if (value == null) return fallback;
  final text = '$value'.trim();
  if (text.isEmpty || text == 'null') return fallback;
  return text;
}

String normalizeAlphaNum(String? value) {
  if (value == null) return '';
  return value.toUpperCase().replaceAll(RegExp(r'[^A-Z0-9]'), '');
}

class SparkHardwareSpec {
  static const int totalSlots = 3;
  static const double ultrasonicMinCm = 0.5;
  static const double ultrasonicMaxCm = 4.0;
  static const int confirmEnterMs = 1500;
  static const int confirmExitMs = 1000;
  static const double gateOpenSeconds = 4.0;
  static const double buttonCooldownSeconds = 3.0;
  static const int ldrAdcMax = 4095;
}

class ParkingSlotData {
  final String key; // 'a', 'b', 'c'
  final String status; // 'KOSONG' | 'TERISI'
  final double? jarak;
  final int? ldr;
  final String plat;
  final String kodeUnik;
  final String waktuParkir;

  const ParkingSlotData({
    required this.key,
    required this.status,
    required this.jarak,
    required this.ldr,
    required this.plat,
    required this.kodeUnik,
    required this.waktuParkir,
  });

  String get upperKey => key.toUpperCase();
  String get label => 'SLOT $upperKey';
  String get firebaseKey => 'slot_$key';
  bool get isOccupied => status.toUpperCase() == 'TERISI';
  bool get ledOn => isOccupied;

  bool get isWithinUltrasonicZone {
    final d = jarak;
    if (d == null) return false;
    return d >= SparkHardwareSpec.ultrasonicMinCm &&
        d <= SparkHardwareSpec.ultrasonicMaxCm;
  }

  double get ldrRatio {
    final v = ldr;
    if (v == null) return 0;
    return (v / SparkHardwareSpec.ldrAdcMax).clamp(0.0, 1.0);
  }

  bool get hasPlate => plat != '-' && plat.isNotEmpty;
  bool get hasUniqueCode => kodeUnik != '-' && kodeUnik.isNotEmpty;

  /// Proximity 0..1 untuk visual bar HC-SR04 (20 cm dianggap jarak jauh).
  double get hcProximityRatio {
    final d = jarak;
    if (d == null) return 0;
    return (1.0 - (d / 20.0)).clamp(0.05, 1.0);
  }

  String get hcStatusLabel {
    if (jarak == null) return 'BELUM ADA DATA';
    return isWithinUltrasonicZone ? 'TERDETEKSI' : 'AMAN';
  }

  String get jarakLabel =>
      jarak != null ? '${jarak!.toStringAsFixed(1)} cm' : '- cm';

  String get ldrLabel =>
      ldr != null ? '$ldr / ${SparkHardwareSpec.ldrAdcMax}' : '-';

  DateTime? get parsedWaktuParkir {
    if (waktuParkir == '-' || waktuParkir.isEmpty) return null;
    final isoCandidate = waktuParkir.replaceFirst(' ', 'T');
    return DateTime.tryParse(isoCandidate);
  }

  String durationLabel([DateTime? now]) {
    if (!isOccupied) return '-';
    final parsed = parsedWaktuParkir;
    if (parsed == null) return 'Aktif';
    final current = now ?? DateTime.now();
    final diff = current.difference(parsed);
    if (diff.isNegative || diff.inMinutes < 1) return '< 1 mnt';
    if (diff.inMinutes < 60) return '${diff.inMinutes} mnt';
    final hours = diff.inHours;
    final mins = diff.inMinutes % 60;
    if (hours < 24) return '${hours}j ${mins}m';
    final days = diff.inDays;
    return '${days}h ${hours % 24}j';
  }

  factory ParkingSlotData.fromMap(String key, Map<String, dynamic> map) {
    final rawPlat = [
      map['plat'],
      map['plat_nomor'],
      map['nomor_plat'],
      map['plate'],
    ].map((e) => cleanText(e)).firstWhere((e) => e != '-', orElse: () => '-');

    return ParkingSlotData(
      key: key,
      status: cleanText(map['status'], fallback: 'KOSONG').toUpperCase(),
      jarak: map['jarak'] != null ? asDouble(map['jarak']) : null,
      ldr: map['ldr'] != null ? asInt(map['ldr']) : null,
      plat: rawPlat.toUpperCase(),
      kodeUnik: cleanText(map['kode_unik']).toUpperCase(),
      waktuParkir: cleanText(map['waktu_parkir']),
    );
  }
}

class OcrQueueEntry {
  final String key;
  final int number;
  final String plat;
  final String kodeUnik;
  final String slot;
  final String status;
  final String waktuGerbang;

  const OcrQueueEntry({
    required this.key,
    required this.number,
    required this.plat,
    required this.kodeUnik,
    required this.slot,
    required this.status,
    required this.waktuGerbang,
  });

  bool get isWaiting {
    final s = status.toLowerCase();
    return s == 'menunggu_slot' || s == 'menunggu';
  }

  String get assignedSlotLabel {
    if (slot == '-' || slot.isEmpty) return 'Menunggu Slot';
    return slot.replaceFirst('slot_', 'SLOT ').toUpperCase();
  }

  factory OcrQueueEntry.fromMap(String key, Map<String, dynamic> map) {
    final parts = key.split('_');
    final parsedNum = parts.length > 1 ? (int.tryParse(parts[1]) ?? 0) : 0;

    return OcrQueueEntry(
      key: key,
      number: parsedNum,
      plat: cleanText(map['plat']).toUpperCase(),
      kodeUnik: cleanText(map['kode_unik']).toUpperCase(),
      slot: cleanText(map['slot']),
      status: cleanText(map['status'], fallback: 'menunggu_slot'),
      waktuGerbang: cleanText(map['waktu_gerbang']),
    );
  }
}

class GateLogEntry {
  final String status;
  final bool override;
  final String actor;
  final String source;
  final String time;
  final int timestampMs;

  const GateLogEntry({
    required this.status,
    required this.override,
    required this.actor,
    required this.source,
    required this.time,
    required this.timestampMs,
  });

  bool get isOpen => status.toUpperCase() == 'OPEN';

  factory GateLogEntry.fromMap(Map<String, dynamic> map) {
    return GateLogEntry(
      status: cleanText(map['status'], fallback: 'CLOSE').toUpperCase(),
      override: map['override'] == true,
      actor: cleanText(map['actor'], fallback: 'Admin'),
      source: cleanText(map['source'], fallback: 'Admin'),
      time: cleanText(map['time']),
      timestampMs: asInt(map['timestamp_ms']),
    );
  }
}

class SparkLiveSnapshot {
  final List<ParkingSlotData> slots;
  final String gateStatus;
  final bool gateOverride;
  final int gateUpdatedAtMs;
  final String gateLastActor;
  final String gateLastSource;
  final List<OcrQueueEntry> queueEntries;
  final List<GateLogEntry> gateLogs;
  final String? remoteApiUrl;
  final DateTime? lastSyncedAt;
  final bool isConnected;
  final bool isSimulated;
  final int? ambientLdrValue;
  final bool ambientLdrDark;

  const SparkLiveSnapshot({
    required this.slots,
    required this.gateStatus,
    required this.gateOverride,
    required this.gateUpdatedAtMs,
    required this.gateLastActor,
    required this.gateLastSource,
    required this.queueEntries,
    required this.gateLogs,
    this.remoteApiUrl,
    this.lastSyncedAt,
    this.isConnected = false,
    this.isSimulated = false,
    this.ambientLdrValue,
    this.ambientLdrDark = false,
  });

  int get occupiedCount => slots.where((s) => s.isOccupied).length;
  int get availableCount => SparkHardwareSpec.totalSlots - occupiedCount;
  bool get isFull => availableCount <= 0;

  /// Jumlah slot yang sudah mengirim pembacaan jarak HC-SR04.
  int get hcReadingCount => slots.where((s) => s.jarak != null).length;
  bool get hasHcReadings => hcReadingCount > 0;

  /// True bila ada objek di zona deteksi ultrasonik (0.5 - 4.0 cm).
  bool get hasHcDetection => slots.any((s) => s.isWithinUltrasonicZone);

  /// Ringkasan jarak HC-SR04 per slot, contoh: `A:8.0 · B:13.8 · C:14.4`.
  String get hcSummaryLabel => slots
      .map(
        (s) =>
            '${s.upperKey}:${s.jarak != null ? s.jarak!.toStringAsFixed(1) : '-'}',
      )
      .join(' · ');

  bool get hasAnyLdrReading =>
      slots.any((s) => s.ldr != null) || ambientLdrValue != null;

  /// Nilai LDR efektif: prioritas data per-slot, fallback ke sensor global.
  int? ldrValueForSlot(ParkingSlotData slot) => slot.ldr ?? ambientLdrValue;

  List<OcrQueueEntry> get waitingQueue {
    final waiting = queueEntries.where((e) => e.isWaiting).toList();
    waiting.sort((a, b) => a.number.compareTo(b.number)); // FIFO order
    return waiting;
  }

  bool isGateActivelyOpening([DateTime? now]) {
    if (gateStatus.toUpperCase() == 'OPEN') return true;
    if (gateUpdatedAtMs <= 0) return false;
    final currentMs = (now ?? DateTime.now()).millisecondsSinceEpoch;
    return (currentMs - gateUpdatedAtMs) >= 0 &&
        (currentMs - gateUpdatedAtMs) <= 4500;
  }

  double remainingGateOpenSeconds([DateTime? now]) {
    if (gateStatus.toUpperCase() == 'OPEN' && gateUpdatedAtMs <= 0) {
      return SparkHardwareSpec.gateOpenSeconds;
    }
    if (gateUpdatedAtMs <= 0) return 0;
    final elapsedSec =
        ((now ?? DateTime.now()).millisecondsSinceEpoch - gateUpdatedAtMs) /
        1000.0;
    final rem = SparkHardwareSpec.gateOpenSeconds - elapsedSec;
    return rem > 0 ? rem.clamp(0.0, SparkHardwareSpec.gateOpenSeconds) : 0;
  }

  ParkingSlotData slotByKey(String key) {
    final lower = key.toLowerCase().replaceAll('slot_', '').replaceAll('slot ', '').trim();
    return slots.firstWhere(
      (s) => s.key == lower,
      orElse: () => ParkingSlotData.fromMap(lower, const {}),
    );
  }

  factory SparkLiveSnapshot.empty() {
    return SparkLiveSnapshot(
      slots: [
        for (final k in ['a', 'b', 'c'])
          ParkingSlotData.fromMap(k, const {'status': 'KOSONG'}),
      ],
      gateStatus: 'CLOSE',
      gateOverride: false,
      gateUpdatedAtMs: 0,
      gateLastActor: '-',
      gateLastSource: '-',
      queueEntries: const [],
      gateLogs: const [],
      isConnected: false,
    );
  }

  factory SparkLiveSnapshot.fromRootMap(
    Map<String, dynamic> root, {
    DateTime? syncedAt,
    bool isSimulated = false,
  }) {
    final smartpark = root.containsKey('smartpark')
        ? asMap(root['smartpark'])
        : root;
    final slotsMap = asMap(smartpark['slots']);
    final configMap = asMap(smartpark['config']);
    final queueMap = asMap(root['antrean_plat']);
    final gateLogsMap = asMap(smartpark['gate_logs']);
    final sensorsMap = asMap(smartpark['sensors']);
    final ldrSensorMap = asMap(sensorsMap['ldr']);
    final ambientLdr = ldrSensorMap['value'] != null
        ? asInt(ldrSensorMap['value'])
        : null;

    final parsedSlots = [
      for (final k in ['a', 'b', 'c'])
        ParkingSlotData.fromMap(k, asMap(slotsMap['slot_$k'])),
    ];

    final parsedQueue = <OcrQueueEntry>[];
    for (final entry in queueMap.entries) {
      final itemMap = asMap(entry.value);
      if (itemMap.isNotEmpty) {
        parsedQueue.add(OcrQueueEntry.fromMap(entry.key, itemMap));
      }
    }
    parsedQueue.sort((a, b) => b.number.compareTo(a.number));

    final parsedGateLogs = <GateLogEntry>[];
    for (final entry in gateLogsMap.entries) {
      final itemMap = asMap(entry.value);
      if (itemMap.isNotEmpty) {
        parsedGateLogs.add(GateLogEntry.fromMap(itemMap));
      }
    }
    parsedGateLogs.sort((a, b) => b.timestampMs.compareTo(a.timestampMs));

    final rawGate = smartpark['gate'];
    final gateStatus = rawGate is Map
        ? cleanText(rawGate['status'], fallback: 'CLOSE').toUpperCase()
        : cleanText(rawGate, fallback: 'CLOSE').toUpperCase();

    final rawApiUrl = cleanText(configMap['api_url'], fallback: '');

    return SparkLiveSnapshot(
      slots: parsedSlots,
      gateStatus: gateStatus,
      gateOverride: smartpark['gate_override'] == true,
      gateUpdatedAtMs: asInt(smartpark['gate_updated_at']),
      gateLastActor: cleanText(smartpark['gate_last_actor']),
      gateLastSource: cleanText(smartpark['gate_last_source']),
      queueEntries: parsedQueue,
      gateLogs: parsedGateLogs,
      remoteApiUrl: rawApiUrl.isNotEmpty ? rawApiUrl : null,
      lastSyncedAt: syncedAt ?? DateTime.now(),
      isConnected: slotsMap.isNotEmpty,
      isSimulated: isSimulated,
      ambientLdrValue: ambientLdr,
      ambientLdrDark: ldrSensorMap['dark'] == true,
    );
  }
}

class ParkingHistoryItem {
  final String slot;
  final String action;
  final String time;
  final int timestampMs;

  const ParkingHistoryItem({
    required this.slot,
    required this.action,
    required this.time,
    required this.timestampMs,
  });

  factory ParkingHistoryItem.fromMap(Map<String, dynamic> map) {
    return ParkingHistoryItem(
      slot: cleanText(map['slot'], fallback: 'SLOT -'),
      action: cleanText(map['action'], fallback: 'Aktivitas'),
      time: cleanText(map['time']),
      timestampMs: asInt(map['timestamp_ms']),
    );
  }

  Map<String, dynamic> toJson() => {
    'slot': slot,
    'action': action,
    'time': time,
    'timestamp_ms': timestampMs,
  };
}

class SparkUser {
  final int id;
  final String name;
  final String email;
  final String role;
  final bool isAdmin;
  final String? vehiclePlate;
  final String? parkingCode;
  final String? activeParkingSlot;
  final String? activeParkingTime;
  final int? activeParkingTimestampMs;
  final List<ParkingHistoryItem> parkingHistory;
  final bool isCloudFallback;

  const SparkUser({
    required this.id,
    required this.name,
    required this.email,
    required this.role,
    required this.isAdmin,
    this.vehiclePlate,
    this.parkingCode,
    this.activeParkingSlot,
    this.activeParkingTime,
    this.activeParkingTimestampMs,
    this.parkingHistory = const [],
    this.isCloudFallback = false,
  });

  SparkUser copyWith({
    String? name,
    String? email,
    String? vehiclePlate,
    String? parkingCode,
    String? activeParkingSlot,
    bool clearActiveSlot = false,
    String? activeParkingTime,
    int? activeParkingTimestampMs,
    List<ParkingHistoryItem>? parkingHistory,
  }) {
    return SparkUser(
      id: id,
      name: name ?? this.name,
      email: email ?? this.email,
      role: role,
      isAdmin: isAdmin,
      vehiclePlate: vehiclePlate ?? this.vehiclePlate,
      parkingCode: parkingCode ?? this.parkingCode,
      activeParkingSlot: clearActiveSlot
          ? null
          : (activeParkingSlot ?? this.activeParkingSlot),
      activeParkingTime: clearActiveSlot
          ? null
          : (activeParkingTime ?? this.activeParkingTime),
      activeParkingTimestampMs: clearActiveSlot
          ? null
          : (activeParkingTimestampMs ?? this.activeParkingTimestampMs),
      parkingHistory: parkingHistory ?? this.parkingHistory,
      isCloudFallback: isCloudFallback,
    );
  }

  factory SparkUser.fromMap(Map<String, dynamic> map) {
    final role = cleanText(map['role'], fallback: 'dosen_mahasiswa');
    final isAdmin = map['is_admin'] == true || role == 'admin';
    final rawHistory = map['parking_history'];
    final history = rawHistory is List
        ? rawHistory.map((e) => ParkingHistoryItem.fromMap(asMap(e))).toList()
        : <ParkingHistoryItem>[];

    final rawPlate = cleanText(map['vehicle_plate'], fallback: '');
    final rawCode = cleanText(map['parking_code'], fallback: '');
    final rawActiveSlot = cleanText(map['active_parking_slot'], fallback: '');
    final rawActiveTime = cleanText(map['active_parking_time'], fallback: '');

    return SparkUser(
      id: asInt(map['id']),
      name: cleanText(map['name'], fallback: 'Pengguna SPARK'),
      email: cleanText(map['email'], fallback: ''),
      role: role,
      isAdmin: isAdmin,
      vehiclePlate: rawPlate.isNotEmpty ? rawPlate : null,
      parkingCode: rawCode.isNotEmpty ? rawCode : null,
      activeParkingSlot: rawActiveSlot.isNotEmpty ? rawActiveSlot : null,
      activeParkingTime: rawActiveTime.isNotEmpty ? rawActiveTime : null,
      activeParkingTimestampMs: map['active_parking_timestamp_ms'] != null
          ? asInt(map['active_parking_timestamp_ms'])
          : null,
      parkingHistory: history,
      isCloudFallback: map['is_cloud_fallback'] == true,
    );
  }

  Map<String, dynamic> toJson() => {
    'id': id,
    'name': name,
    'email': email,
    'role': role,
    'is_admin': isAdmin,
    'vehicle_plate': vehiclePlate,
    'parking_code': parkingCode,
    'active_parking_slot': activeParkingSlot,
    'active_parking_time': activeParkingTime,
    'active_parking_timestamp_ms': activeParkingTimestampMs,
    'parking_history': parkingHistory.map((e) => e.toJson()).toList(),
    'is_cloud_fallback': isCloudFallback,
  };
}
