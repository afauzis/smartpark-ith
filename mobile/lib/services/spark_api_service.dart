import 'dart:async';
import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import '../models/spark_models.dart';

class ApiException implements Exception {
  final String message;
  final int? statusCode;
  final bool isNetworkError;

  const ApiException(
    this.message, {
    this.statusCode,
    this.isNetworkError = false,
  });

  @override
  String toString() => message;
}

class AuthResponse {
  final String token;
  final SparkUser user;
  final String message;

  const AuthResponse({
    required this.token,
    required this.user,
    required this.message,
  });
}

class SparkApiService {
  static String defaultBaseUrl() {
    if (kIsWeb) return 'http://localhost:8000';
    if (defaultTargetPlatform == TargetPlatform.android) {
      return 'http://10.0.2.2:8000';
    }
    return 'http://localhost:8000';
  }

  static String normalizeBaseUrl(String url) {
    var trimmed = url.trim();
    if (trimmed.isEmpty) return defaultBaseUrl();
    if (!trimmed.startsWith('http://') && !trimmed.startsWith('https://')) {
      trimmed = 'https://$trimmed';
    }
    while (trimmed.endsWith('/')) {
      trimmed = trimmed.substring(0, trimmed.length - 1);
    }
    if (trimmed.endsWith('/api/mobile')) {
      trimmed = trimmed.substring(0, trimmed.length - '/api/mobile'.length);
    } else if (trimmed.endsWith('/api')) {
      trimmed = trimmed.substring(0, trimmed.length - '/api'.length);
    }
    return trimmed;
  }

  Uri _endpoint(String baseUrl, String path) =>
      Uri.parse('${normalizeBaseUrl(baseUrl)}/api/mobile$path');

  Map<String, String> _headers({String? token}) => {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    if (token != null && token.isNotEmpty) 'Authorization': 'Bearer $token',
  };

  Map<String, dynamic> _decodeBody(http.Response response) {
    try {
      final decoded = jsonDecode(response.body);
      if (decoded is Map) return Map<String, dynamic>.from(decoded);
    } catch (_) {}
    return <String, dynamic>{};
  }

  String _extractError(Map<String, dynamic> body, String fallback) {
    final errors = body['errors'];
    if (errors is Map && errors.isNotEmpty) {
      final firstVal = errors.values.first;
      if (firstVal is List && firstVal.isNotEmpty) {
        return '${firstVal.first}';
      }
    }
    final msg = body['message'];
    if (msg is String && msg.trim().isNotEmpty) return msg.trim();
    return fallback;
  }

  Future<Map<String, dynamic>> pingInfo(String baseUrl) async {
    try {
      final res = await http
          .get(_endpoint(baseUrl, '/info'), headers: _headers())
          .timeout(const Duration(seconds: 5));
      final body = _decodeBody(res);
      if (res.statusCode >= 200 && res.statusCode < 300) {
        return body;
      }
      throw ApiException(
        _extractError(body, 'Server merespons status ${res.statusCode}.'),
        statusCode: res.statusCode,
      );
    } on ApiException {
      rethrow;
    } catch (_) {
      throw const ApiException(
        'Server Laravel belum terjangkau. Periksa URL VPS atau IP server.',
        isNetworkError: true,
      );
    }
  }

  Future<AuthResponse> login({
    required String baseUrl,
    required String email,
    required String password,
  }) async {
    try {
      final res = await http
          .post(
            _endpoint(baseUrl, '/login'),
            headers: _headers(),
            body: jsonEncode({'email': email.trim(), 'password': password}),
          )
          .timeout(const Duration(seconds: 7));
      final body = _decodeBody(res);
      if (res.statusCode >= 200 && res.statusCode < 300) {
        return AuthResponse(
          token: '${body['token'] ?? ''}',
          user: SparkUser.fromMap(asMap(body['user'])),
          message: cleanText(body['message'], fallback: 'Berhasil masuk.'),
        );
      }
      throw ApiException(
        _extractError(body, 'Email atau password salah.'),
        statusCode: res.statusCode,
      );
    } on ApiException {
      rethrow;
    } catch (_) {
      throw const ApiException(
        'Tidak dapat terhubung ke server MySQL Laravel.',
        isNetworkError: true,
      );
    }
  }

  Future<AuthResponse> register({
    required String baseUrl,
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
    String? vehiclePlate,
  }) async {
    try {
      final res = await http
          .post(
            _endpoint(baseUrl, '/register'),
            headers: _headers(),
            body: jsonEncode({
              'name': name.trim(),
              'email': email.trim(),
              'password': password,
              'password_confirmation': passwordConfirmation,
              if (vehiclePlate != null && vehiclePlate.trim().isNotEmpty)
                'vehicle_plate': vehiclePlate.trim().toUpperCase(),
            }),
          )
          .timeout(const Duration(seconds: 7));
      final body = _decodeBody(res);
      if (res.statusCode >= 200 && res.statusCode < 300) {
        return AuthResponse(
          token: '${body['token'] ?? ''}',
          user: SparkUser.fromMap(asMap(body['user'])),
          message: cleanText(body['message'], fallback: 'Registrasi berhasil.'),
        );
      }
      throw ApiException(
        _extractError(body, 'Pendaftaran gagal.'),
        statusCode: res.statusCode,
      );
    } on ApiException {
      rethrow;
    } catch (_) {
      throw const ApiException(
        'Tidak dapat terhubung ke server MySQL Laravel.',
        isNetworkError: true,
      );
    }
  }

  Future<SparkUser> fetchMe({
    required String baseUrl,
    required String token,
  }) async {
    try {
      final res = await http
          .get(_endpoint(baseUrl, '/me'), headers: _headers(token: token))
          .timeout(const Duration(seconds: 6));
      final body = _decodeBody(res);
      if (res.statusCode >= 200 && res.statusCode < 300) {
        return SparkUser.fromMap(asMap(body['user']));
      }
      throw ApiException(
        _extractError(body, 'Sesi tidak valid.'),
        statusCode: res.statusCode,
      );
    } on ApiException {
      rethrow;
    } catch (_) {
      throw const ApiException(
        'Server tidak terjangkau.',
        isNetworkError: true,
      );
    }
  }

  Future<SparkUser> updateProfile({
    required String baseUrl,
    required String token,
    required String name,
    required String email,
    String? vehiclePlate,
  }) async {
    try {
      final res = await http
          .patch(
            _endpoint(baseUrl, '/profile'),
            headers: _headers(token: token),
            body: jsonEncode({
              'name': name.trim(),
              'email': email.trim(),
              'vehicle_plate': vehiclePlate?.trim().toUpperCase(),
            }),
          )
          .timeout(const Duration(seconds: 6));
      final body = _decodeBody(res);
      if (res.statusCode >= 200 && res.statusCode < 300) {
        return SparkUser.fromMap(asMap(body['user']));
      }
      throw ApiException(
        _extractError(body, 'Gagal memperbarui profil.'),
        statusCode: res.statusCode,
      );
    } on ApiException {
      rethrow;
    } catch (_) {
      throw const ApiException(
        'Server tidak terjangkau.',
        isNetworkError: true,
      );
    }
  }

  Future<SparkUser> updateParking({
    required String baseUrl,
    required String token,
    required String action,
    String? slot,
  }) async {
    try {
      final res = await http
          .post(
            _endpoint(baseUrl, '/parking'),
            headers: _headers(token: token),
            body: jsonEncode({
              'action': action,
              'slot': ?slot,
            }),
          )
          .timeout(const Duration(seconds: 6));
      final body = _decodeBody(res);
      if (res.statusCode >= 200 && res.statusCode < 300) {
        return SparkUser.fromMap(asMap(body['user']));
      }
      throw ApiException(
        _extractError(body, 'Gagal menyimpan lokasi parkir.'),
        statusCode: res.statusCode,
      );
    } on ApiException {
      rethrow;
    } catch (_) {
      throw const ApiException(
        'Server tidak terjangkau.',
        isNetworkError: true,
      );
    }
  }

  Future<void> logout({
    required String baseUrl,
    required String token,
  }) async {
    try {
      await http
          .post(_endpoint(baseUrl, '/logout'), headers: _headers(token: token))
          .timeout(const Duration(seconds: 4));
    } catch (_) {}
  }

  Future<String> sendGateCommand({
    required String baseUrl,
    required String token,
    required String status,
    bool override = true,
  }) async {
    try {
      final res = await http
          .post(
            _endpoint(baseUrl, '/admin/gate'),
            headers: _headers(token: token),
            body: jsonEncode({'status': status, 'override': override}),
          )
          .timeout(const Duration(seconds: 6));
      final body = _decodeBody(res);
      if (res.statusCode >= 200 && res.statusCode < 300) {
        return cleanText(
          body['message'],
          fallback: 'Perintah gerbang berhasil dikirim.',
        );
      }
      throw ApiException(
        _extractError(body, 'Perintah gerbang ditolak.'),
        statusCode: res.statusCode,
      );
    } on ApiException {
      rethrow;
    } catch (_) {
      throw const ApiException(
        'Server Laravel tidak terjangkau.',
        isNetworkError: true,
      );
    }
  }

  Future<String?> lookupParkingCode({
    required String baseUrl,
    required String token,
    required String platNomor,
  }) async {
    try {
      final res = await http
          .post(
            _endpoint(baseUrl, '/admin/parking-code'),
            headers: _headers(token: token),
            body: jsonEncode({'plat_nomor': platNomor}),
          )
          .timeout(const Duration(seconds: 5));
      if (res.statusCode >= 200 && res.statusCode < 300) {
        final body = _decodeBody(res);
        final code = cleanText(body['kode_unik'], fallback: '');
        return code.isNotEmpty ? code : null;
      }
    } catch (_) {}
    return null;
  }

  Future<String> manageOcrQueue({
    required String baseUrl,
    required String token,
    required String action,
    String? queueKey,
  }) async {
    try {
      final res = await http
          .post(
            _endpoint(baseUrl, '/admin/ocr-queue'),
            headers: _headers(token: token),
            body: jsonEncode({
              'action': action,
              'queue_key': ?queueKey,
            }),
          )
          .timeout(const Duration(seconds: 6));
      final body = _decodeBody(res);
      if (res.statusCode >= 200 && res.statusCode < 300) {
        return cleanText(
          body['message'],
          fallback: 'Antrean OCR berhasil diperbarui.',
        );
      }
      throw ApiException(
        _extractError(body, 'Gagal memperbarui antrean OCR.'),
        statusCode: res.statusCode,
      );
    } on ApiException {
      rethrow;
    } catch (_) {
      throw const ApiException(
        'Server Laravel tidak terjangkau.',
        isNetworkError: true,
      );
    }
  }
}
