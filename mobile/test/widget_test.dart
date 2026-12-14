import 'package:flutter_test/flutter_test.dart';
import 'package:smartpark_mobile/main.dart';
import 'package:smartpark_mobile/models/spark_models.dart';
import 'package:smartpark_mobile/services/spark_controller.dart';
import 'package:smartpark_mobile/utils/sha256.dart';

void main() {
  test('SHA-256 matches PHP cloud credential hash byte-for-byte', () {
    expect(
      computeCloudCredentialHash('admin@ith.ac.id', 'password123'),
      '7b12eac582d5ab2fba6c18d638bad497f9d0986d023800c9b60c6311de27d247',
    );
  });

  test('Firebase root JSON parses slots, 3 LDR sensors, and FIFO OCR queue', () {
    expect(asMap(null), isEmpty);
    expect(asInt('123'), 123);

    final snapshot = SparkLiveSnapshot.fromRootMap({
      'antrean_plat': {
        'antrean_8': {
          'kode_unik': 'PK-685988',
          'plat': 'W4568QE',
          'slot': 'slot_a',
          'status': 'terpakai',
          'waktu_gerbang': '2026-12-11 10:58:46',
        },
        'antrean_10': {
          'kode_unik': 'PK-99AA11',
          'plat': 'DD1234AB',
          'slot': '-',
          'status': 'menunggu_slot',
          'waktu_gerbang': '2026-12-11 11:02:00',
        },
      },
      'smartpark': {
        'gate': 'CLOSE',
        'gate_override': true,
        'gate_updated_at': 0,
        'slots': {
          'slot_a': {
            'jarak': 2.8,
            'kode_unik': 'PK-685988',
            'ldr': 950,
            'plat': 'W4568QE',
            'status': 'TERISI',
            'waktu_parkir': '2026-12-11 10:58:46',
          },
          'slot_b': {
            'jarak': 13.8,
            'kode_unik': '-',
            'ldr': 3292,
            'plat': '-',
            'status': 'KOSONG',
            'waktu_parkir': '-',
          },
          'slot_c': {
            'jarak': 12.9,
            'kode_unik': '-',
            'ldr': 3128,
            'plat': '-',
            'status': 'KOSONG',
            'waktu_parkir': '-',
          },
        },
      },
    });

    expect(snapshot.occupiedCount, 1);
    expect(snapshot.availableCount, 2);
    expect(snapshot.slotByKey('a').isWithinUltrasonicZone, isTrue);
    expect(snapshot.slotByKey('a').ldr, 950);
    expect(snapshot.waitingQueue.length, 1);
    expect(snapshot.waitingQueue.first.plat, 'DD1234AB');
  });

  test('HC-SR04 monitoring summary and global LDR fallback are parsed', () {
    final snapshot = SparkLiveSnapshot.fromRootMap({
      'smartpark': {
        'slots': {
          'slot_a': {'jarak': 3.2, 'ldr': 950, 'status': 'KOSONG'},
          'slot_b': {'jarak': 13.8, 'status': 'KOSONG'},
          'slot_c': {'status': 'KOSONG'},
        },
        'sensors': {
          'ldr': {'value': 1180, 'dark': true},
        },
      },
    });

    expect(snapshot.hcReadingCount, 2);
    expect(snapshot.hasHcReadings, isTrue);
    expect(snapshot.hasHcDetection, isTrue);
    expect(snapshot.hcSummaryLabel, 'A:3.2 · B:13.8 · C:-');
    expect(snapshot.ambientLdrValue, 1180);
    expect(snapshot.ambientLdrDark, isTrue);
    expect(snapshot.hasAnyLdrReading, isTrue);
    expect(snapshot.ldrValueForSlot(snapshot.slotByKey('a')), 950);
    expect(snapshot.ldrValueForSlot(snapshot.slotByKey('b')), 1180);

    final slotA = snapshot.slotByKey('a');
    final slotB = snapshot.slotByKey('b');
    final slotC = snapshot.slotByKey('c');
    expect(slotA.hcStatusLabel, 'TERDETEKSI');
    expect(slotB.hcStatusLabel, 'AMAN');
    expect(slotC.hcStatusLabel, 'BELUM ADA DATA');
    expect(slotA.hcProximityRatio, greaterThan(0.8));
    expect(slotC.hcProximityRatio, 0);
  });

  testWidgets('Public view shows general availability only without slot sensors', (
    WidgetTester tester,
  ) async {
    final controller = SparkController();
    await controller.initialize(enableFirebase: false, loadStorage: false);
    addTearDown(controller.dispose);

    await tester.pumpWidget(SmartParkApp(controller: controller));
    await tester.pump();

    expect(find.text('Ketersediaan area parkir'), findsOneWidget);
    expect(find.text('TERSEDIA'), findsOneWidget);
    expect(find.text('TOTAL SLOT'), findsOneWidget);
    expect(find.text('SLOT A'), findsNothing);
    expect(find.textContaining('LDR'), findsNothing);
  });
}
