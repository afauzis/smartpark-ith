import 'dart:convert';
import 'package:web/web.dart' as web;

const _storageKey = 'spark_ith_mobile_store';

Future<Map<String, dynamic>> readPersistedStore() async {
  try {
    final raw = web.window.localStorage.getItem(_storageKey);
    if (raw == null || raw.isEmpty) return <String, dynamic>{};
    final decoded = jsonDecode(raw);
    if (decoded is Map) {
      return Map<String, dynamic>.from(decoded);
    }
  } catch (_) {}
  return <String, dynamic>{};
}

Future<void> writePersistedStore(Map<String, dynamic> data) async {
  try {
    web.window.localStorage.setItem(_storageKey, jsonEncode(data));
  } catch (_) {}
}
