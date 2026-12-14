import 'local_storage_stub.dart'
    if (dart.library.io) 'local_storage_io.dart'
    if (dart.library.js_interop) 'local_storage_web.dart';

class SparkLocalStore {
  Map<String, dynamic> _cache = <String, dynamic>{};

  Future<void> load() async {
    _cache = await readPersistedStore();
  }

  T? get<T>(String key) {
    final val = _cache[key];
    return val is T ? val : null;
  }

  Map<String, dynamic>? getMap(String key) {
    final val = _cache[key];
    if (val is Map) return Map<String, dynamic>.from(val);
    return null;
  }

  Future<void> set(String key, dynamic value) async {
    if (value == null) {
      _cache.remove(key);
    } else {
      _cache[key] = value;
    }
    await writePersistedStore(_cache);
  }
}
