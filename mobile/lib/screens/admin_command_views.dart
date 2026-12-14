import 'package:flutter/material.dart';
import '../models/spark_models.dart';
import '../services/spark_api_service.dart';
import '../services/spark_controller.dart';
import '../theme/spark_theme.dart';
import '../widgets/spark_widgets.dart';

class AdminTelemetryAndSearchTab extends StatefulWidget {
  final SparkController controller;
  const AdminTelemetryAndSearchTab({super.key, required this.controller});

  @override
  State<AdminTelemetryAndSearchTab> createState() =>
      _AdminTelemetryAndSearchTabState();
}

class _AdminTelemetryAndSearchTabState
    extends State<AdminTelemetryAndSearchTab> {
  final searchCtrl = TextEditingController();
  VehicleSearchResult? searchResult;
  bool searching = false;
  int selectedSlotIdx = 0;

  @override
  void dispose() {
    searchCtrl.dispose();
    super.dispose();
  }

  Future<void> _runSearch() async {
    setState(() => searching = true);
    final res = await widget.controller.searchVehicle(searchCtrl.text);
    if (mounted) {
      setState(() {
        searchResult = res;
        searching = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final snap = widget.controller.snapshot;
    final snapshotLdrActiveCount = snap.slots
        .where((s) => snap.ldrValueForSlot(s) != null)
        .length;

    return RefreshIndicator(
      onRefresh: widget.controller.refreshRealtimeViaRest,
      child: ListView(
        padding: const EdgeInsets.fromLTRB(18, 20, 18, 32),
        children: [
          const SectionHeader(
            eyebrow: 'Inspeksi Kendaraan & Sensor',
            title: 'Pencarian Plat & Telemetri Slot',
          ),
          const SizedBox(height: 14),

          // Vehicle Search Card
          Card(
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'Cari berdasarkan Plat Nomor atau Kode Unik (PK-...)',
                    style: TextStyle(fontWeight: FontWeight.w800, fontSize: 13),
                  ),
                  const SizedBox(height: 10),
                  Row(
                    children: [
                      Expanded(
                        child: TextField(
                          controller: searchCtrl,
                          textCapitalization: TextCapitalization.characters,
                          onSubmitted: (_) => _runSearch(),
                          decoration: const InputDecoration(
                            hintText: 'DB 3630 EN atau PK-5C3B56',
                            prefixIcon: Icon(Icons.search_rounded),
                          ),
                        ),
                      ),
                      const SizedBox(width: 10),
                      FilledButton(
                        onPressed: searching ? null : _runSearch,
                        child: Text(searching ? '...' : 'Cari'),
                      ),
                    ],
                  ),
                  if (searchResult != null) ...[
                    const SizedBox(height: 12),
                    Container(
                      width: double.infinity,
                      padding: const EdgeInsets.all(13),
                      decoration: BoxDecoration(
                        color: searchResult!.found
                            ? (searchResult!.inActiveSlot
                                  ? SparkColors.emeraldSoft
                                  : SparkColors.amberSoft)
                            : SparkColors.roseSoft,
                        borderRadius: BorderRadius.circular(14),
                        border: Border.all(
                          color: searchResult!.found
                              ? (searchResult!.inActiveSlot
                                    ? SparkColors.emeraldBorder
                                    : SparkColors.amberBorder)
                              : SparkColors.roseBorder,
                        ),
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            searchResult!.title,
                            style: TextStyle(
                              fontWeight: FontWeight.w900,
                              fontSize: 13.5,
                              color: searchResult!.found
                                  ? (searchResult!.inActiveSlot
                                        ? SparkColors.emerald
                                        : SparkColors.amber)
                                  : SparkColors.rose,
                            ),
                          ),
                          const SizedBox(height: 3),
                          Text(
                            searchResult!.detail,
                            style: const TextStyle(
                              color: SparkColors.slate800,
                              fontSize: 12,
                              height: 1.35,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ],
              ),
            ),
          ),
          const SizedBox(height: 20),

          // System Health Summary Grid
          const SectionHeader(
            eyebrow: 'Kesehatan Hardware ESP32',
            title: 'Status Koneksi & Sensor Slot',
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              Expanded(
                child: _HealthMiniCard(
                  label: 'ESP32',
                  value: widget.controller.espStatusLabel,
                  detail: widget.controller.espDetailLabel,
                  icon: Icons.memory_rounded,
                  active: widget.controller.isEspOnline,
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: _HealthMiniCard(
                  label: 'SENSOR HC-SR04',
                  value: snap.hasHcReadings
                      ? '${snap.hcReadingCount}/3 AKTIF'
                      : 'MENUNGGU',
                  detail: snap.hasHcReadings
                      ? snap.hcSummaryLabel
                      : 'Belum ada data jarak',
                  icon: Icons.sensors_rounded,
                  active: snap.hasHcReadings,
                ),
              ),
            ],
          ),
          const SizedBox(height: 10),
          Row(
            children: [
              Expanded(
                child: _HealthMiniCard(
                  label: '3 SENSOR LDR',
                  value: snapshotLdrActiveCount > 0
                      ? '$snapshotLdrActiveCount AKTIF'
                      : 'MENUNGGU',
                  detail: snap.slots
                      .map(
                        (s) =>
                            '${s.upperKey}:${snap.ldrValueForSlot(s) ?? "-"}',
                      )
                      .join(' · '),
                  icon: Icons.wb_iridescent_outlined,
                  active: snapshotLdrActiveCount > 0,
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: _HealthMiniCard(
                  label: 'ANTREAN OCR',
                  value: snap.waitingQueue.isNotEmpty
                      ? '${snap.waitingQueue.length} MENUNGGU'
                      : '0 ANTRE',
                  detail: snap.waitingQueue.isNotEmpty
                      ? 'Terdepan: ${snap.waitingQueue.first.plat}'
                      : '${snap.queueEntries.length} histori OCR',
                  icon: Icons.document_scanner_outlined,
                  active: snap.waitingQueue.isNotEmpty,
                ),
              ),
            ],
          ),
          // Segmented Slot Selector (No long vertical scroll!)
          const SizedBox(height: 16),
          Container(
            padding: const EdgeInsets.all(4),
            decoration: BoxDecoration(
              color: Theme.of(context).brightness == Brightness.dark
                  ? SparkColors.slate900
                  : SparkColors.slate200.withValues(alpha: 0.6),
              borderRadius: BorderRadius.circular(14),
            ),
            child: Row(
              children: [
                for (int i = 0; i < snap.slots.length; i++)
                  Expanded(
                    child: GestureDetector(
                      onTap: () => setState(() => selectedSlotIdx = i),
                      child: AnimatedContainer(
                        duration: const Duration(milliseconds: 180),
                        padding: const EdgeInsets.symmetric(vertical: 10),
                        decoration: BoxDecoration(
                          color: selectedSlotIdx == i
                              ? SparkColors.slate950
                              : Colors.transparent,
                          borderRadius: BorderRadius.circular(11),
                        ),
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Row(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Container(
                                  width: 7,
                                  height: 7,
                                  decoration: BoxDecoration(
                                    shape: BoxShape.circle,
                                    color: snap.slots[i].isOccupied
                                        ? SparkColors.roseBright
                                        : SparkColors.emeraldBright,
                                  ),
                                ),
                                const SizedBox(width: 6),
                                Text(
                                  snap.slots[i].label,
                                  style: TextStyle(
                                    fontSize: 12.5,
                                    fontWeight: FontWeight.w900,
                                    color: selectedSlotIdx == i
                                        ? Colors.white
                                        : SparkColors.slate500,
                                  ),
                                ),
                              ],
                            ),
                            const SizedBox(height: 2),
                            Text(
                              snap.slots[i].jarakLabel,
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                              style: TextStyle(
                                fontFamily: 'monospace',
                                fontSize: 9.5,
                                fontWeight:
                                    snap.slots[i].isWithinUltrasonicZone
                                    ? FontWeight.w900
                                    : FontWeight.w600,
                                color: snap.slots[i].isWithinUltrasonicZone
                                    ? SparkColors.roseBright
                                    : (selectedSlotIdx == i
                                          ? Colors.white70
                                          : SparkColors.slate500),
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                  ),
              ],
            ),
          ),
          const SizedBox(height: 12),
          SlotTelemetryCard(
            slot: snap.slots[selectedSlotIdx.clamp(0, snap.slots.length - 1)],
            showAdminSensors: true,
            fallbackLdrValue: snap.ambientLdrValue,
          ),
        ],
      ),
    );
  }
}

class _HealthMiniCard extends StatelessWidget {
  final String label;
  final String value;
  final String detail;
  final IconData icon;
  final bool active;

  const _HealthMiniCard({
    required this.label,
    required this.value,
    required this.detail,
    required this.icon,
    required this.active,
  });

  @override
  Widget build(BuildContext context) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(14),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Icon(
                  icon,
                  size: 18,
                  color: active ? SparkColors.emerald : SparkColors.slate400,
                ),
                const SizedBox(width: 6),
                Text(
                  label,
                  style: const TextStyle(
                    fontSize: 10,
                    fontWeight: FontWeight.w900,
                    color: SparkColors.slate500,
                    letterSpacing: 0.7,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 8),
            Text(
              value,
              style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w900),
            ),
            const SizedBox(height: 3),
            Text(
              detail,
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(fontSize: 11, color: SparkColors.slate500),
            ),
          ],
        ),
      ),
    );
  }
}

class AdminGateAndQueueTab extends StatefulWidget {
  final SparkController controller;
  const AdminGateAndQueueTab({super.key, required this.controller});

  @override
  State<AdminGateAndQueueTab> createState() => _AdminGateAndQueueTabState();
}

class _AdminGateAndQueueTabState extends State<AdminGateAndQueueTab> {
  int subTab = 0; // 0 = Antrean OCR, 1 = Log Audit

  Future<void> _manageQueue(
    BuildContext context,
    String action, {
    String? queueKey,
  }) async {
    try {
      final msg = await widget.controller.manageOcrQueue(
        action: action,
        queueKey: queueKey,
      );
      if (context.mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(msg), behavior: SnackBarBehavior.floating),
        );
      }
    } on ApiException catch (e) {
      if (context.mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(e.message),
            backgroundColor: SparkColors.rose,
            behavior: SnackBarBehavior.floating,
          ),
        );
      }
    }
  }

  Future<void> _sendGate(
    BuildContext context,
    String status, {
    bool override = true,
  }) async {
    try {
      final msg = await widget.controller.triggerGateCommand(
        status: status,
        override: override,
      );
      if (context.mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(msg), behavior: SnackBarBehavior.floating),
        );
      }
    } on ApiException catch (e) {
      if (context.mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(e.message),
            backgroundColor: SparkColors.rose,
            behavior: SnackBarBehavior.floating,
          ),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final controller = widget.controller;
    final snap = controller.snapshot;
    final gateOpening = snap.isGateActivelyOpening();
    final remSec = snap.remainingGateOpenSeconds();
    final waiting = snap.waitingQueue;
    final allQueue = snap.queueEntries;

    return RefreshIndicator(
      onRefresh: controller.refreshRealtimeViaRest,
      child: ListView(
        padding: const EdgeInsets.fromLTRB(18, 20, 18, 32),
        children: [
          const SectionHeader(
            eyebrow: 'Manual Override & Operations',
            title: 'Kontrol Palang Gerbang Servo',
          ),
          const SizedBox(height: 14),

          // Servo Gate Control Card
          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: SparkColors.slate950,
              borderRadius: BorderRadius.circular(24),
              border: Border.all(
                color: gateOpening
                    ? SparkColors.emeraldBright
                    : SparkColors.slate800,
                width: gateOpening ? 1.8 : 1,
              ),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.all(10),
                      decoration: BoxDecoration(
                        color: gateOpening
                            ? SparkColors.emerald.withValues(alpha: 0.22)
                            : SparkColors.orange.withValues(alpha: 0.18),
                        borderRadius: BorderRadius.circular(14),
                      ),
                      child: Icon(
                        gateOpening
                            ? Icons.lock_open_rounded
                            : Icons.lock_outline_rounded,
                        color: gateOpening
                            ? SparkColors.emeraldBright
                            : SparkColors.orangeBright,
                        size: 24,
                      ),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            gateOpening
                                ? 'PALANG MEMBUKA (15°)'
                                : 'PALANG TERTUTUP (90°)',
                            style: TextStyle(
                              color: gateOpening
                                  ? SparkColors.emeraldBright
                                  : Colors.white,
                              fontWeight: FontWeight.w900,
                              fontSize: 17,
                            ),
                          ),
                          Text(
                            gateOpening
                                ? 'Menutup otomatis dalam ${remSec.toStringAsFixed(1)} detik'
                                : (snap.gateLastSource != '-'
                                      ? 'Terakhir: ${snap.gateLastSource} (${snap.gateLastActor})'
                                      : 'Servo Pin 15 siap menerima perintah'),
                            style: const TextStyle(
                              color: SparkColors.slate400,
                              fontSize: 12,
                            ),
                          ),
                        ],
                      ),
                    ),
                    const StatusPill(
                      label: 'OVERRIDE',
                      foreground: Color(0xFFFDBA74),
                      background: Color(0x33EA580C),
                    ),
                  ],
                ),
                if (gateOpening) ...[
                  const SizedBox(height: 14),
                  ClipRRect(
                    borderRadius: BorderRadius.circular(8),
                    child: LinearProgressIndicator(
                      value: (remSec / SparkHardwareSpec.gateOpenSeconds).clamp(
                        0.0,
                        1.0,
                      ),
                      minHeight: 7,
                      backgroundColor: SparkColors.slate800,
                      valueColor: const AlwaysStoppedAnimation<Color>(
                        SparkColors.emeraldBright,
                      ),
                    ),
                  ),
                ],
                if (snap.isFull) ...[
                  const SizedBox(height: 14),
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: SparkColors.amber.withValues(alpha: 0.16),
                      borderRadius: BorderRadius.circular(13),
                      border: Border.all(
                        color: SparkColors.amber.withValues(alpha: 0.4),
                      ),
                    ),
                    child: const Row(
                      children: [
                        Icon(
                          Icons.warning_amber_rounded,
                          color: Color(0xFFFBBF24),
                          size: 18,
                        ),
                        SizedBox(width: 8),
                        Expanded(
                          child: Text(
                            'Slot 3/3 Penuh: Push-button fisik dikunci ESP32. Tombol Buka di bawah tetap aktif sebagai Override Admin.',
                            style: TextStyle(
                              color: Color(0xFFFDE68A),
                              fontSize: 11.5,
                              fontWeight: FontWeight.w700,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
                const SizedBox(height: 18),
                Row(
                  children: [
                    Expanded(
                      child: FilledButton.icon(
                        style: FilledButton.styleFrom(
                          backgroundColor: SparkColors.emerald,
                          minimumSize: const Size(0, 54),
                        ),
                        onPressed: controller.gateBusy
                            ? null
                            : () => _sendGate(context, 'OPEN', override: true),
                        icon: const Icon(Icons.arrow_upward_rounded),
                        label: Text(
                          controller.gateBusy
                              ? 'Mengirim...'
                              : 'BUKA (4 DETIK)',
                        ),
                      ),
                    ),
                    const SizedBox(width: 10),
                    Expanded(
                      child: FilledButton.icon(
                        style: FilledButton.styleFrom(
                          backgroundColor: SparkColors.slate800,
                          minimumSize: const Size(0, 54),
                        ),
                        onPressed: controller.gateBusy
                            ? null
                            : () =>
                                  _sendGate(context, 'CLOSE', override: false),
                        icon: const Icon(Icons.refresh_rounded),
                        label: const Text('RESET SINYAL'),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(height: 18),

          // Segmented Sub-Tab: Antrean OCR | Log Audit
          Container(
            padding: const EdgeInsets.all(4),
            decoration: BoxDecoration(
              color: Theme.of(context).brightness == Brightness.dark
                  ? SparkColors.slate900
                  : SparkColors.slate200.withValues(alpha: 0.6),
              borderRadius: BorderRadius.circular(14),
            ),
            child: Row(
              children: [
                Expanded(
                  child: GestureDetector(
                    onTap: () => setState(() => subTab = 0),
                    child: AnimatedContainer(
                      duration: const Duration(milliseconds: 180),
                      padding: const EdgeInsets.symmetric(vertical: 10),
                      decoration: BoxDecoration(
                        color: subTab == 0
                            ? SparkColors.slate950
                            : Colors.transparent,
                        borderRadius: BorderRadius.circular(11),
                      ),
                      child: Text(
                        'Antrean OCR (${waiting.length})',
                        textAlign: TextAlign.center,
                        style: TextStyle(
                          fontSize: 12.5,
                          fontWeight: FontWeight.w900,
                          color: subTab == 0
                              ? Colors.white
                              : SparkColors.slate500,
                        ),
                      ),
                    ),
                  ),
                ),
                Expanded(
                  child: GestureDetector(
                    onTap: () => setState(() => subTab = 1),
                    child: AnimatedContainer(
                      duration: const Duration(milliseconds: 180),
                      padding: const EdgeInsets.symmetric(vertical: 10),
                      decoration: BoxDecoration(
                        color: subTab == 1
                            ? SparkColors.slate950
                            : Colors.transparent,
                        borderRadius: BorderRadius.circular(11),
                      ),
                      child: Text(
                        'Log Audit (${snap.gateLogs.length})',
                        textAlign: TextAlign.center,
                        style: TextStyle(
                          fontSize: 12.5,
                          fontWeight: FontWeight.w900,
                          color: subTab == 1
                              ? Colors.white
                              : SparkColors.slate500,
                        ),
                      ),
                    ),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 12),

          if (subTab == 0) ...[
            if (waiting.isNotEmpty) ...[
              Align(
                alignment: Alignment.centerRight,
                child: OutlinedButton.icon(
                  style: OutlinedButton.styleFrom(
                    foregroundColor: SparkColors.rose,
                    side: const BorderSide(color: SparkColors.roseBorder),
                    minimumSize: const Size(0, 36),
                  ),
                  onPressed: () => _manageQueue(context, 'clear_waiting'),
                  icon: const Icon(Icons.cleaning_services_outlined, size: 15),
                  label: const Text(
                    'Bersihkan Antrean Menunggu',
                    style: TextStyle(fontSize: 12),
                  ),
                ),
              ),
              const SizedBox(height: 10),
            ],
            if (allQueue.isEmpty)
              const Card(
                child: Padding(
                  padding: EdgeInsets.all(18),
                  child: Text(
                    'Belum ada data di node antrean_plat Firebase.',
                    style: TextStyle(color: SparkColors.slate500, fontSize: 13),
                  ),
                ),
              )
            else
              for (final item in allQueue.take(10)) ...[
                _QueueItemCard(
                  entry: item,
                  onSkip: item.isWaiting
                      ? () => _manageQueue(context, 'skip', queueKey: item.key)
                      : null,
                ),
                const SizedBox(height: 8),
              ],
          ] else ...[
            if (snap.gateLogs.isEmpty)
              const Card(
                child: Padding(
                  padding: EdgeInsets.all(18),
                  child: Text(
                    'Belum ada perintah manual gerbang yang tercatat di Firebase.',
                    style: TextStyle(color: SparkColors.slate500, fontSize: 13),
                  ),
                ),
              )
            else
              for (final log in snap.gateLogs.take(10)) ...[
                Card(
                  child: ListTile(
                    leading: CircleAvatar(
                      backgroundColor: log.isOpen
                          ? SparkColors.emeraldSoft
                          : SparkColors.roseSoft,
                      child: Icon(
                        log.isOpen
                            ? Icons.lock_open_rounded
                            : Icons.lock_outline_rounded,
                        color: log.isOpen
                            ? SparkColors.emerald
                            : SparkColors.rose,
                        size: 19,
                      ),
                    ),
                    title: Text(
                      '${log.status}${log.override ? ' (Override)' : ''} • ${log.actor}',
                      style: const TextStyle(
                        fontWeight: FontWeight.w800,
                        fontSize: 13.5,
                      ),
                    ),
                    subtitle: Text(
                      '${log.source} • ${log.time}',
                      style: const TextStyle(
                        fontSize: 11.5,
                        color: SparkColors.slate500,
                      ),
                    ),
                  ),
                ),
                const SizedBox(height: 8),
              ],
          ],
        ],
      ),
    );
  }
}

class _QueueItemCard extends StatelessWidget {
  final OcrQueueEntry entry;
  final VoidCallback? onSkip;

  const _QueueItemCard({required this.entry, this.onSkip});

  @override
  Widget build(BuildContext context) {
    final waiting = entry.isWaiting;
    final isDark = Theme.of(context).brightness == Brightness.dark;

    return Card(
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(18),
        side: BorderSide(
          color: waiting
              ? SparkColors.orange
              : (isDark ? SparkColors.slate800 : SparkColors.slate200),
          width: waiting ? 1.6 : 1,
        ),
      ),
      child: Padding(
        padding: const EdgeInsets.all(15),
        child: Row(
          children: [
            Container(
              width: 42,
              height: 42,
              alignment: Alignment.center,
              decoration: BoxDecoration(
                color: waiting
                    ? SparkColors.orangeSoft
                    : SparkColors.slate100,
                borderRadius: BorderRadius.circular(12),
              ),
              child: Text(
                '#${entry.number}',
                style: TextStyle(
                  fontWeight: FontWeight.w900,
                  fontSize: 13,
                  color: waiting ? SparkColors.orange : SparkColors.slate700,
                ),
              ),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Text(
                        entry.plat,
                        style: const TextStyle(
                          fontFamily: 'monospace',
                          fontWeight: FontWeight.w900,
                          fontSize: 15,
                        ),
                      ),
                      const SizedBox(width: 8),
                      Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 7,
                          vertical: 2,
                        ),
                        decoration: BoxDecoration(
                          color: SparkColors.orangeSoft,
                          borderRadius: BorderRadius.circular(6),
                          border: Border.all(color: SparkColors.orangeBorder),
                        ),
                        child: Text(
                          entry.kodeUnik,
                          style: const TextStyle(
                            color: SparkColors.orange,
                            fontFamily: 'monospace',
                            fontWeight: FontWeight.w900,
                            fontSize: 10.5,
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 4),
                  Text(
                    'Gerbang: ${entry.waktuGerbang}',
                    style: const TextStyle(
                      color: SparkColors.slate500,
                      fontSize: 11.5,
                    ),
                  ),
                ],
              ),
            ),
            Column(
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                StatusPill(
                  label: waiting ? 'ANTRE FIFO' : entry.assignedSlotLabel,
                  foreground: waiting ? Colors.white : SparkColors.emerald,
                  background: waiting
                      ? SparkColors.orange
                      : SparkColors.emeraldSoft,
                  pulse: waiting,
                ),
                if (onSkip != null) ...[
                  const SizedBox(height: 6),
                  InkWell(
                    onTap: onSkip,
                    borderRadius: BorderRadius.circular(8),
                    child: Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 8,
                        vertical: 4,
                      ),
                      decoration: BoxDecoration(
                        border: Border.all(color: SparkColors.slate200),
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: const Text(
                        'Lewati',
                        style: TextStyle(
                          fontSize: 10.5,
                          fontWeight: FontWeight.w800,
                          color: SparkColors.slate700,
                        ),
                      ),
                    ),
                  ),
                ],
              ],
            ),
          ],
        ),
      ),
    );
  }
}
