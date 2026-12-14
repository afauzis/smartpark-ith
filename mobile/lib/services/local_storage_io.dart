import 'dart:convert';
import 'dart:io';

File _resolveStorageFile() {
  const androidPaths = [
    '/data/user/0/id.ac.ith.smartpark_mobile/files',
    '/data/data/id.ac.ith.smartpark_mobile/files',
  ];

  for (final p in androidPaths) {
    final dir = Directory(p);
    if (dir.existsSync()) {
      return File('${dir.path}/spark_ith_store.json');
    }
  }

  return File('${Directory.systemTemp.path}/spark_ith_store.json');
}

Future<Map<String, dynamic>> readPersistedStore() async {
  try {
    final file = _resolveStorageFile();
    if (!await file.exists()) return <String, dynamic>{};
    final content = await file.readAsString();
    final decoded = jsonDecode(content);
    if (decoded is Map) {
      return Map<String, dynamic>.from(decoded);
    }
  } catch (_) {
    // Ignore storage read errors in restricted environments
  }
  return <String, dynamic>{};
}

Future<void> writePersistedStore(Map<String, dynamic> data) async {
  try {
    final file = _resolveStorageFile();
    await file.writeAsString(jsonEncode(data), flush: true);
  } catch (_) {
    // Ignore storage write errors in restricted environments
  }
}
