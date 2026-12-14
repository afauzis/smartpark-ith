import 'package:flutter/material.dart';
import '../models/spark_models.dart';
import '../services/spark_controller.dart';
import '../theme/spark_theme.dart';
import '../widgets/spark_widgets.dart';
import 'auth_and_server_sheets.dart';

BoxDecoration _elevatedCardDecoration(BuildContext context, {Color? color}) {
  final isDark = Theme.of(context).brightness == Brightness.dark;
  return BoxDecoration(
    color: color ?? (isDark ? const Color(0xFF131A29) : Colors.white),
    borderRadius: BorderRadius.circular(20),
    border: isDark ? Border.all(color: SparkColors.slate800) : null,
    boxShadow: isDark
        ? null
        : [
            BoxShadow(
              color: SparkColors.slate900.withValues(alpha: 0.05),
              blurRadius: 18,
              offset: const Offset(0, 6),
            ),
          ],
  );
}

/// Compact 1-Screen Public Welcome View matching `welcome.blade.php`
/// without any per-slot sensor distances (cm) or LDR values.
class PublicWelcomeTab extends StatelessWidget {
  final SparkController controller;

  const PublicWelcomeTab({super.key, required this.controller});

  @override
  Widget build(BuildContext context) {
    final snap = controller.snapshot;
    final available = snap.availableCount;
    final isDark = Theme.of(context).brightness == Brightness.dark;

    final (statusText, statusFg, statusBg) = available == 0
        ? ('Parkir penuh', SparkColors.rose, SparkColors.roseSoft)
        : available == 1
        ? ('Hampir penuh', SparkColors.amber, SparkColors.amberSoft)
        : ('Masih tersedia', SparkColors.emerald, SparkColors.emeraldSoft);

    const features = [
      (
        '01',
        'Pengingat Lokasi',
        'Simpan posisi parkir dalam 1 klik agar mudah ditemukan.',
        Icons.bookmark_added_outlined,
        SparkColors.orange,
        SparkColors.orangeSoft,
      ),
      (
        '02',
        'Deteksi Plat AI',
        'Terhubung otomatis dengan kamera OCR gerbang kampus.',
        Icons.directions_car_outlined,
        SparkColors.emerald,
        SparkColors.emeraldSoft,
      ),
      (
        '03',
        'Akses Sesuai Peran',
        'Portal personal mahasiswa & kontrol sistem untuk Admin.',
        Icons.verified_user_outlined,
        SparkColors.slate700,
        SparkColors.slate100,
      ),
    ];

    return RefreshIndicator(
      onRefresh: controller.refreshRealtimeViaRest,
      child: ListView(
        padding: const EdgeInsets.fromLTRB(16, 14, 16, 24),
        children: [
          if (controller.isSimulationMode) ...[
            _SimulationBanner(onDisable: controller.toggleSimulationPreview),
            const SizedBox(height: 12),
          ],

          // Sleek Compact Hero Card
          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                colors: [SparkColors.slate950, Color(0xFF162033)],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              borderRadius: BorderRadius.circular(24),
              boxShadow: [
                BoxShadow(
                  color: SparkColors.slate950.withValues(alpha: 0.16),
                  blurRadius: 20,
                  offset: const Offset(0, 8),
                ),
              ],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 10,
                        vertical: 4,
                      ),
                      decoration: BoxDecoration(
                        color: SparkColors.orange.withValues(alpha: 0.18),
                        borderRadius: BorderRadius.circular(999),
                      ),
                      child: const Text(
                        'SMART PARKING ITH',
                        style: TextStyle(
                          color: Color(0xFFFED7AA),
                          fontSize: 10,
                          fontWeight: FontWeight.w800,
                          letterSpacing: 1.0,
                        ),
                      ),
                    ),
                    const Spacer(),
                    StatusPill(
                      label: statusText,
                      foreground: statusFg,
                      background: statusBg,
                      pulse: true,
                    ),
                  ],
                ),
                const SizedBox(height: 14),
                const Text(
                  'Parkir lebih tertata,\naktivitas kampus lancar.',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 22,
                    height: 1.2,
                    fontWeight: FontWeight.w900,
                    letterSpacing: -0.4,
                  ),
                ),
                const SizedBox(height: 6),
                const Text(
                  'Pantau ketersediaan area parkir Kampus ITH secara real-time.',
                  style: TextStyle(color: SparkColors.slate400, fontSize: 12.5),
                ),
                const SizedBox(height: 16),
                Row(
                  children: [
                    Expanded(
                      child: FilledButton(
                        onPressed: () => showAuthModalSheet(
                          context,
                          controller: controller,
                          startWithRegister: true,
                        ),
                        child: const Text('Mulai Gunakan'),
                      ),
                    ),
                    const SizedBox(width: 10),
                    OutlinedButton(
                      style: OutlinedButton.styleFrom(
                        foregroundColor: Colors.white,
                        side: const BorderSide(color: SparkColors.slate700),
                      ),
                      onPressed: () => showAuthModalSheet(
                        context,
                        controller: controller,
                      ),
                      child: const Text('Masuk'),
                    ),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(height: 14),

          // Public General Availability Card (Compact 1-Row Metrics)
          Container(
            padding: const EdgeInsets.all(18),
            decoration: _elevatedCardDecoration(context),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Ketersediaan area parkir',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.w900),
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 14,
                          vertical: 12,
                        ),
                        decoration: BoxDecoration(
                          color: isDark
                              ? SparkColors.emerald.withValues(alpha: 0.14)
                              : SparkColors.emeraldSoft,
                          borderRadius: BorderRadius.circular(14),
                        ),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text(
                              'TERSEDIA',
                              style: TextStyle(
                                color: isDark
                                    ? SparkColors.emeraldBright
                                    : SparkColors.emerald,
                                fontSize: 11,
                                fontWeight: FontWeight.w800,
                              ),
                            ),
                            Text(
                              '$available',
                              style: TextStyle(
                                color: isDark
                                    ? Colors.white
                                    : const Color(0xFF065F46),
                                fontSize: 26,
                                fontWeight: FontWeight.w900,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                    const SizedBox(width: 10),
                    Expanded(
                      child: Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 14,
                          vertical: 12,
                        ),
                        decoration: BoxDecoration(
                          color: isDark
                              ? SparkColors.slate950
                              : SparkColors.slate50,
                          borderRadius: BorderRadius.circular(14),
                        ),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            const Text(
                              'TOTAL SLOT',
                              style: TextStyle(
                                color: SparkColors.slate500,
                                fontSize: 11,
                                fontWeight: FontWeight.w800,
                              ),
                            ),
                            Text(
                              '${SparkHardwareSpec.totalSlots}',
                              style: TextStyle(
                                color: isDark
                                    ? Colors.white
                                    : SparkColors.slate900,
                                fontSize: 26,
                                fontWeight: FontWeight.w900,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(height: 16),

          // Horizontal Swipeable Feature Cards (Zero Vertical Bloat!)
          const Padding(
            padding: EdgeInsets.symmetric(horizontal: 2),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'Fitur Utama Kampus',
                  style: TextStyle(fontSize: 15, fontWeight: FontWeight.w900),
                ),
                Text(
                  'Geser →',
                  style: TextStyle(
                    fontSize: 11.5,
                    fontWeight: FontWeight.w700,
                    color: SparkColors.orange,
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 10),
          SizedBox(
            height: 122,
            child: ListView.separated(
              scrollDirection: Axis.horizontal,
              itemCount: features.length,
              separatorBuilder: (_, _) => const SizedBox(width: 10),
              itemBuilder: (context, idx) {
                final f = features[idx];
                return Container(
                  width: 225,
                  padding: const EdgeInsets.all(15),
                  decoration: _elevatedCardDecoration(context),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        children: [
                          Container(
                            width: 30,
                            height: 30,
                            decoration: BoxDecoration(
                              color: f.$6,
                              borderRadius: BorderRadius.circular(9),
                            ),
                            child: Icon(f.$4, color: f.$5, size: 17),
                          ),
                          const SizedBox(width: 8),
                          Expanded(
                            child: Text(
                              f.$2,
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                              style: const TextStyle(
                                fontWeight: FontWeight.w900,
                                fontSize: 13.5,
                              ),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 8),
                      Text(
                        f.$3,
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                        style: const TextStyle(
                          color: SparkColors.slate500,
                          fontSize: 11.5,
                          height: 1.35,
                        ),
                      ),
                    ],
                  ),
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}

class HomeOverviewTab extends StatelessWidget {
  final SparkController controller;
  final VoidCallback? onOpenAdminGateTab;
  final VoidCallback? onOpenSlotsTab;

  const HomeOverviewTab({
    super.key,
    required this.controller,
    this.onOpenAdminGateTab,
    this.onOpenSlotsTab,
  });

  @override
  Widget build(BuildContext context) {
    final snap = controller.snapshot;
    final user = controller.user;
    final isAdmin = controller.isAdmin;
    final autoSlot = controller.autoDetectedUserSlot;
    final autoQueue = controller.autoDetectedUserInQueue;
    final highlightedSlot = autoSlot?.label ?? user?.activeParkingSlot;

    return RefreshIndicator(
      onRefresh: () async {
        await controller.refreshRealtimeViaRest();
        if (controller.isLoggedIn) {
          await controller.refreshUserProfile();
        }
      },
      child: ListView(
        padding: const EdgeInsets.fromLTRB(16, 14, 16, 24),
        children: [
          if (controller.isSimulationMode) ...[
            _SimulationBanner(onDisable: controller.toggleSimulationPreview),
            const SizedBox(height: 12),
          ],

          // Compact Status Header Strip (Fits cleanly at top)
          _CompactStatusStrip(snapshot: snap, isAdmin: isAdmin),
          const SizedBox(height: 12),

          // Auto-detected vehicle banner (only when matched)
          if (autoSlot != null) ...[
            _AutoDetectedVehicleCard(
              title:
                  'Kendaraanmu (${user?.vehiclePlate ?? autoSlot.plat}) di ${autoSlot.label}',
              subtitle:
                  'Kode: ${autoSlot.hasUniqueCode ? autoSlot.kodeUnik : (user?.parkingCode ?? '-')} • ${autoSlot.durationLabel()}',
              icon: Icons.verified_rounded,
              isQueue: false,
            ),
            const SizedBox(height: 12),
          ] else if (autoQueue != null) ...[
            _AutoDetectedVehicleCard(
              title:
                  'Plat ${autoQueue.plat} terbaca di Gerbang (#${autoQueue.number})',
              subtitle:
                  'Kode ${autoQueue.kodeUnik} • Silakan masuk ke slot kosong.',
              icon: Icons.videocam_rounded,
              isQueue: true,
            ),
            const SizedBox(height: 12),
          ],

          // Visual Slot Map (Core centerpiece)
          InteractiveMaketMap(
            snapshot: snap,
            highlightedSlotLabel: highlightedSlot,
            showSensorDetails: isAdmin,
            onSlotTap: (slot) => showSlotInspectionSheet(
              context,
              slot: slot,
              isAdmin: isAdmin,
              isLoggedIn: controller.isLoggedIn,
              fallbackLdrValue: snap.ambientLdrValue,
              isBookmarked: user?.activeParkingSlot == slot.label,
              onSaveSlot: () async {
                final msg = await controller.saveParkingSlot(slot.label);
                if (context.mounted) {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(
                      content: Text(msg),
                      behavior: SnackBarBehavior.floating,
                    ),
                  );
                }
              },
            ),
          ),
          const SizedBox(height: 12),

          // User 1-Click Compact Bookmark Bar
          if (!isAdmin) _CompactUserBookmarkBar(controller: controller),

          // Admin Compact 2x2 Health Grid + Quick Action
          if (isAdmin) ...[
            _AdminHealthGrid(
              controller: controller,
              snapshot: snap,
              onOpenSlotsTab: onOpenSlotsTab,
            ),
            const SizedBox(height: 12),
            Row(
              children: [
                Expanded(
                  child: FilledButton.icon(
                    onPressed: onOpenAdminGateTab,
                    icon: const Icon(Icons.tune_rounded, size: 18),
                    label: const Text('Kontrol Gerbang'),
                  ),
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: OutlinedButton.icon(
                    onPressed: onOpenSlotsTab,
                    icon: const Icon(Icons.sensors_rounded, size: 18),
                    label: const Text('Detail Sensor'),
                  ),
                ),
              ],
            ),
          ],
        ],
      ),
    );
  }
}

class _CompactStatusStrip extends StatelessWidget {
  final SparkLiveSnapshot snapshot;
  final bool isAdmin;

  const _CompactStatusStrip({
    required this.snapshot,
    required this.isAdmin,
  });

  @override
  Widget build(BuildContext context) {
    final available = snapshot.availableCount;
    final occupied = snapshot.occupiedCount;
    final isFull = available == 0;
    final pillFg = isFull ? SparkColors.rose : SparkColors.emerald;
    final pillBg = isFull ? SparkColors.roseSoft : SparkColors.emeraldSoft;

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
      decoration: _elevatedCardDecoration(context),
      child: Row(
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  isAdmin ? 'COMMAND CENTER ADMIN' : 'PARKIR KAMPUS ITH',
                  style: const TextStyle(
                    color: SparkColors.orange,
                    fontSize: 10,
                    fontWeight: FontWeight.w900,
                    letterSpacing: 1.1,
                  ),
                ),
                const SizedBox(height: 3),
                Text(
                  isFull
                      ? 'Parkir Penuh (3/3)'
                      : '$available Tersedia • $occupied Terisi',
                  style: const TextStyle(
                    fontSize: 17,
                    fontWeight: FontWeight.w900,
                    letterSpacing: -0.3,
                  ),
                ),
              ],
            ),
          ),
          StatusPill(
            label: isFull ? 'PENUH' : 'TERSEDIA',
            foreground: pillFg,
            background: pillBg,
            pulse: true,
          ),
        ],
      ),
    );
  }
}

class _CompactUserBookmarkBar extends StatelessWidget {
  final SparkController controller;
  const _CompactUserBookmarkBar({required this.controller});

  @override
  Widget build(BuildContext context) {
    final u = controller.user;
    final activeSlot = u?.activeParkingSlot;

    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: SparkColors.slate950,
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            color: SparkColors.slate950.withValues(alpha: 0.14),
            blurRadius: 14,
            offset: const Offset(0, 6),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              const Icon(
                Icons.bookmark_outline_rounded,
                color: SparkColors.orangeBright,
                size: 18,
              ),
              const SizedBox(width: 8),
              Expanded(
                child: Text(
                  activeSlot != null
                      ? 'Tersimpan: $activeSlot (${u?.activeParkingTime ?? '-'})'
                      : 'Simpan Lokasi Parkir (1 Klik)',
                  style: const TextStyle(
                    color: Colors.white,
                    fontWeight: FontWeight.w800,
                    fontSize: 13.5,
                  ),
                ),
              ),
              if (activeSlot != null)
                InkWell(
                  onTap: () async {
                    final msg = await controller.clearParkingSlot();
                    if (context.mounted) {
                      ScaffoldMessenger.of(context).showSnackBar(
                        SnackBar(
                          content: Text(msg),
                          behavior: SnackBarBehavior.floating,
                        ),
                      );
                    }
                  },
                  child: Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 10,
                      vertical: 5,
                    ),
                    decoration: BoxDecoration(
                      color: SparkColors.rose,
                      borderRadius: BorderRadius.circular(999),
                    ),
                    child: const Text(
                      'Selesai',
                      style: TextStyle(
                        color: Colors.white,
                        fontSize: 11,
                        fontWeight: FontWeight.w800,
                      ),
                    ),
                  ),
                ),
            ],
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              for (final s in ['A', 'B', 'C']) ...[
                if (s != 'A') const SizedBox(width: 8),
                Expanded(
                  child: InkWell(
                    onTap: () async {
                      final msg = await controller.saveParkingSlot('SLOT $s');
                      if (context.mounted) {
                        ScaffoldMessenger.of(context).showSnackBar(
                          SnackBar(
                            content: Text(msg),
                            behavior: SnackBarBehavior.floating,
                          ),
                        );
                      }
                    },
                    borderRadius: BorderRadius.circular(12),
                    child: AnimatedContainer(
                      duration: const Duration(milliseconds: 180),
                      padding: const EdgeInsets.symmetric(vertical: 10),
                      alignment: Alignment.center,
                      decoration: BoxDecoration(
                        color: activeSlot == 'SLOT $s'
                            ? SparkColors.orange
                            : SparkColors.slate800,
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Text(
                        'Slot $s',
                        style: const TextStyle(
                          color: Colors.white,
                          fontWeight: FontWeight.w800,
                          fontSize: 13,
                        ),
                      ),
                    ),
                  ),
                ),
              ],
            ],
          ),
        ],
      ),
    );
  }
}

class _AdminHealthGrid extends StatelessWidget {
  final SparkController controller;
  final SparkLiveSnapshot snapshot;
  final VoidCallback? onOpenSlotsTab;

  const _AdminHealthGrid({
    required this.controller,
    required this.snapshot,
    this.onOpenSlotsTab,
  });

  @override
  Widget build(BuildContext context) {
    final espOnline = controller.isEspOnline;
    final gateOpening = snapshot.isGateActivelyOpening();
    final waiting = snapshot.waitingQueue;
    final ldrActiveCount = snapshot.slots
        .where((s) => snapshot.ldrValueForSlot(s) != null)
        .length;

    return Column(
      children: [
        Row(
          children: [
            Expanded(
              child: _HealthTile(
                title: 'KONEKSI ESP32',
                value: controller.espStatusLabel,
                detail: controller.espDetailLabel,
                active: espOnline,
                activeColor: SparkColors.emerald,
                inactiveColor: SparkColors.rose,
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: _HealthTile(
                title: 'GERBANG',
                value: gateOpening ? 'TERBUKA' : 'TERTUTUP',
                detail: gateOpening
                    ? 'Membuka 4 detik'
                    : (snapshot.gateLastSource != '-'
                          ? snapshot.gateLastSource
                          : 'Standby (90°)'),
                active: gateOpening,
                activeColor: SparkColors.emerald,
                inactiveColor: SparkColors.slate700,
              ),
            ),
          ],
        ),
        const SizedBox(height: 10),
        Row(
          children: [
            Expanded(
              child: _HealthTile(
                title: 'ANTREAN OCR',
                value: waiting.isNotEmpty
                    ? '${waiting.length} MENUNGGU'
                    : '0 ANTRE',
                detail: waiting.isNotEmpty
                    ? 'Terdepan: ${waiting.first.plat}'
                    : '${snapshot.queueEntries.length} histori OCR',
                active: waiting.isNotEmpty,
                activeColor: SparkColors.orange,
                inactiveColor: SparkColors.slate700,
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: _HealthTile(
                title: '3 SENSOR LDR',
                value: ldrActiveCount > 0
                    ? '$ldrActiveCount AKTIF'
                    : 'MENUNGGU',
                detail: snapshot.slots
                    .map(
                      (s) =>
                          '${s.upperKey}:${snapshot.ldrValueForSlot(s) ?? "-"}',
                    )
                    .join(' · '),
                active: ldrActiveCount > 0,
                activeColor: SparkColors.emerald,
                inactiveColor: SparkColors.slate500,
              ),
            ),
          ],
        ),
        const SizedBox(height: 10),
        _HcSensorMonitorCard(snapshot: snapshot, onTap: onOpenSlotsTab),
      ],
    );
  }
}

class _HcSensorMonitorCard extends StatelessWidget {
  final SparkLiveSnapshot snapshot;
  final VoidCallback? onTap;

  const _HcSensorMonitorCard({required this.snapshot, this.onTap});

  @override
  Widget build(BuildContext context) {
    final isDark = Theme.of(context).brightness == Brightness.dark;
    final detected = snapshot.hasHcDetection;
    final hasReadings = snapshot.hasHcReadings;

    final (pillLabel, pillFg, pillBg) = !hasReadings
        ? ('MENUNGGU', SparkColors.slate500, SparkColors.slate100)
        : detected
        ? ('TERDETEKSI', SparkColors.rose, SparkColors.roseSoft)
        : ('AMAN', SparkColors.emerald, SparkColors.emeraldSoft);

    final headerAccent = detected ? SparkColors.rose : SparkColors.orange;

    return Container(
      padding: const EdgeInsets.all(14),
      decoration: _elevatedCardDecoration(context),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                width: 34,
                height: 34,
                alignment: Alignment.center,
                decoration: BoxDecoration(
                  color: headerAccent.withValues(alpha: isDark ? 0.2 : 0.12),
                  borderRadius: BorderRadius.circular(10),
                ),
                child: Icon(
                  Icons.sensors_rounded,
                  size: 18,
                  color: detected
                      ? SparkColors.roseBright
                      : SparkColors.orange,
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'MONITORING SENSOR HC-SR04',
                      style: TextStyle(
                        fontSize: 9.5,
                        fontWeight: FontWeight.w900,
                        color: SparkColors.slate500,
                        letterSpacing: 0.7,
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      hasReadings
                          ? '${snapshot.hcReadingCount}/3 sensor aktif • batas ≤ 4.0 cm'
                          : 'Menunggu pembacaan jarak ultrasonik',
                      style: const TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.w800,
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(width: 8),
              StatusPill(
                label: pillLabel,
                foreground: pillFg,
                background: pillBg,
                pulse: detected,
              ),
            ],
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              for (int i = 0; i < snapshot.slots.length; i++) ...[
                if (i > 0) const SizedBox(width: 8),
                Expanded(child: _HcSlotGauge(slot: snapshot.slots[i])),
              ],
            ],
          ),
          if (onTap != null) ...[
            const SizedBox(height: 8),
            Align(
              alignment: Alignment.centerRight,
              child: InkWell(
                onTap: onTap,
                borderRadius: BorderRadius.circular(8),
                child: const Padding(
                  padding: EdgeInsets.symmetric(horizontal: 4, vertical: 3),
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Text(
                        'Lihat Detail Sensor',
                        style: TextStyle(
                          color: SparkColors.orange,
                          fontSize: 11.5,
                          fontWeight: FontWeight.w900,
                        ),
                      ),
                      SizedBox(width: 2),
                      Icon(
                        Icons.chevron_right_rounded,
                        size: 16,
                        color: SparkColors.orange,
                      ),
                    ],
                  ),
                ),
              ),
            ),
          ],
        ],
      ),
    );
  }
}

class _HcSlotGauge extends StatelessWidget {
  final ParkingSlotData slot;

  const _HcSlotGauge({required this.slot});

  @override
  Widget build(BuildContext context) {
    final isDark = Theme.of(context).brightness == Brightness.dark;
    final hasReading = slot.jarak != null;
    final detected = slot.isWithinUltrasonicZone;
    final accent = !hasReading
        ? SparkColors.slate400
        : detected
        ? SparkColors.rose
        : SparkColors.emerald;
    final softBg = !hasReading
        ? (isDark ? SparkColors.slate950 : SparkColors.slate50)
        : detected
        ? (isDark
              ? SparkColors.rose.withValues(alpha: 0.14)
              : SparkColors.roseSoft)
        : (isDark
              ? SparkColors.emerald.withValues(alpha: 0.14)
              : SparkColors.emeraldSoft);

    return Container(
      padding: const EdgeInsets.fromLTRB(10, 9, 10, 9),
      decoration: BoxDecoration(
        color: softBg,
        borderRadius: BorderRadius.circular(13),
        border: Border.all(
          color: accent.withValues(alpha: detected ? 0.6 : 0.22),
        ),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                slot.upperKey,
                style: const TextStyle(
                  fontSize: 10,
                  fontWeight: FontWeight.w900,
                  color: SparkColors.slate500,
                  letterSpacing: 0.5,
                ),
              ),
              Container(
                width: 6,
                height: 6,
                decoration: BoxDecoration(shape: BoxShape.circle, color: accent),
              ),
            ],
          ),
          const SizedBox(height: 5),
          Text(
            slot.jarakLabel,
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
            style: TextStyle(
              fontFamily: 'monospace',
              fontSize: 14,
              fontWeight: FontWeight.w900,
              color: hasReading
                  ? (isDark ? Colors.white : SparkColors.slate900)
                  : SparkColors.slate400,
            ),
          ),
          const SizedBox(height: 6),
          ClipRRect(
            borderRadius: BorderRadius.circular(4),
            child: LinearProgressIndicator(
              value: slot.hcProximityRatio,
              minHeight: 4,
              backgroundColor: isDark
                  ? SparkColors.slate800
                  : SparkColors.slate200,
              valueColor: AlwaysStoppedAnimation<Color>(accent),
            ),
          ),
          const SizedBox(height: 5),
          Text(
            hasReading ? (detected ? 'TERDETEKSI' : 'AMAN') : 'N/A',
            style: TextStyle(
              fontSize: 8.5,
              fontWeight: FontWeight.w900,
              color: accent,
            ),
          ),
        ],
      ),
    );
  }
}

class _HealthTile extends StatelessWidget {
  final String title;
  final String value;
  final String detail;
  final bool active;
  final Color activeColor;
  final Color inactiveColor;

  const _HealthTile({
    required this.title,
    required this.value,
    required this.detail,
    required this.active,
    required this.activeColor,
    required this.inactiveColor,
  });

  @override
  Widget build(BuildContext context) {
    final color = active ? activeColor : inactiveColor;
    return Container(
      padding: const EdgeInsets.all(13),
      decoration: _elevatedCardDecoration(context),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                title,
                style: const TextStyle(
                  fontSize: 9.5,
                  fontWeight: FontWeight.w900,
                  color: SparkColors.slate500,
                  letterSpacing: 0.7,
                ),
              ),
              Container(
                width: 7,
                height: 7,
                decoration: BoxDecoration(color: color, shape: BoxShape.circle),
              ),
            ],
          ),
          const SizedBox(height: 6),
          Text(
            value,
            style: TextStyle(
              fontSize: 15.5,
              fontWeight: FontWeight.w900,
              color: color,
            ),
          ),
          const SizedBox(height: 2),
          Text(
            detail,
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
            style: const TextStyle(fontSize: 10.5, color: SparkColors.slate500),
          ),
        ],
      ),
    );
  }
}

class _SimulationBanner extends StatelessWidget {
  final VoidCallback onDisable;
  const _SimulationBanner({required this.onDisable});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
      decoration: BoxDecoration(
        color: SparkColors.amberSoft,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Row(
        children: [
          const Icon(
            Icons.science_outlined,
            color: SparkColors.amber,
            size: 18,
          ),
          const SizedBox(width: 8),
          const Expanded(
            child: Text(
              'Mode Simulasi Aktif',
              style: TextStyle(
                color: Color(0xFF92400E),
                fontSize: 12,
                fontWeight: FontWeight.w800,
              ),
            ),
          ),
          TextButton(
            onPressed: onDisable,
            child: const Text(
              'Kembali Live',
              style: TextStyle(fontWeight: FontWeight.w900, fontSize: 12),
            ),
          ),
        ],
      ),
    );
  }
}

class _AutoDetectedVehicleCard extends StatelessWidget {
  final String title;
  final String subtitle;
  final IconData icon;
  final bool isQueue;

  const _AutoDetectedVehicleCard({
    required this.title,
    required this.subtitle,
    required this.icon,
    required this.isQueue,
  });

  @override
  Widget build(BuildContext context) {
    final bg = isQueue ? SparkColors.orangeSoft : SparkColors.emeraldSoft;
    final fg = isQueue ? SparkColors.orange : SparkColors.emerald;

    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: bg,
        borderRadius: BorderRadius.circular(16),
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: fg,
              borderRadius: BorderRadius.circular(10),
            ),
            child: Icon(icon, color: Colors.white, size: 18),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: const TextStyle(
                    color: SparkColors.slate900,
                    fontSize: 13,
                    fontWeight: FontWeight.w900,
                  ),
                ),
                Text(
                  subtitle,
                  style: const TextStyle(
                    color: SparkColors.slate700,
                    fontSize: 11.5,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class SlotsListTab extends StatelessWidget {
  final SparkController controller;
  const SlotsListTab({super.key, required this.controller});

  @override
  Widget build(BuildContext context) {
    final snap = controller.snapshot;
    final user = controller.user;

    return RefreshIndicator(
      onRefresh: controller.refreshRealtimeViaRest,
      child: ListView(
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 24),
        children: [
          const SectionHeader(
            eyebrow: 'Area Parkir Kampus',
            title: 'Status 3 Slot Parkir',
          ),
          const SizedBox(height: 12),
          for (final slot in snap.slots) ...[
            _CompactUserSlotTile(
              slot: slot,
              isBookmarked: user?.activeParkingSlot == slot.label,
              onBookmark: (controller.isLoggedIn && !controller.isAdmin)
                  ? () async {
                      final msg = await controller.saveParkingSlot(slot.label);
                      if (context.mounted) {
                        ScaffoldMessenger.of(context).showSnackBar(
                          SnackBar(
                            content: Text(msg),
                            behavior: SnackBarBehavior.floating,
                          ),
                        );
                      }
                    }
                  : null,
            ),
            const SizedBox(height: 10),
          ],
        ],
      ),
    );
  }
}

class _CompactUserSlotTile extends StatelessWidget {
  final ParkingSlotData slot;
  final bool isBookmarked;
  final VoidCallback? onBookmark;

  const _CompactUserSlotTile({
    required this.slot,
    required this.isBookmarked,
    this.onBookmark,
  });

  @override
  Widget build(BuildContext context) {
    final occupied = slot.isOccupied;
    final bgColor = occupied ? SparkColors.rose : SparkColors.emerald;

    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: bgColor,
        borderRadius: BorderRadius.circular(20),
        border: isBookmarked
            ? Border.all(color: SparkColors.orangeBright, width: 2.5)
            : null,
        boxShadow: [
          BoxShadow(
            color: bgColor.withValues(alpha: 0.22),
            blurRadius: 14,
            offset: const Offset(0, 6),
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            width: 48,
            height: 48,
            decoration: BoxDecoration(
              color: Colors.white.withValues(alpha: 0.18),
              borderRadius: BorderRadius.circular(14),
            ),
            child: Icon(
              Icons.directions_car_filled_rounded,
              color: Colors.white.withValues(alpha: occupied ? 1 : 0.45),
              size: 26,
            ),
          ),
          const SizedBox(width: 14),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Text(
                      slot.label,
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 17,
                        fontWeight: FontWeight.w900,
                      ),
                    ),
                    if (isBookmarked) ...[
                      const SizedBox(width: 8),
                      Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 7,
                          vertical: 2,
                        ),
                        decoration: BoxDecoration(
                          color: SparkColors.orange,
                          borderRadius: BorderRadius.circular(999),
                        ),
                        child: const Text(
                          'LOKASIKU',
                          style: TextStyle(
                            color: Colors.white,
                            fontSize: 9,
                            fontWeight: FontWeight.w900,
                          ),
                        ),
                      ),
                    ],
                  ],
                ),
                const SizedBox(height: 2),
                Text(
                  occupied
                      ? (slot.hasUniqueCode
                            ? 'Terisi • Kode ${slot.kodeUnik}'
                            : 'Sedang terisi')
                      : 'Kosong • Siap digunakan',
                  style: TextStyle(
                    color: Colors.white.withValues(alpha: 0.9),
                    fontSize: 12,
                    fontWeight: FontWeight.w600,
                  ),
                ),
              ],
            ),
          ),
          if (onBookmark != null)
            IconButton(
              tooltip: 'Simpan lokasi di ${slot.label}',
              onPressed: onBookmark,
              style: IconButton.styleFrom(
                backgroundColor: Colors.white,
                foregroundColor: SparkColors.slate900,
              ),
              icon: Icon(
                isBookmarked
                    ? Icons.bookmark_added_rounded
                    : Icons.bookmark_add_outlined,
                size: 20,
              ),
            ),
        ],
      ),
    );
  }
}

class UserHistoryTab extends StatelessWidget {
  final SparkController controller;
  const UserHistoryTab({super.key, required this.controller});

  @override
  Widget build(BuildContext context) {
    final u = controller.user;
    final history = u?.parkingHistory ?? const <ParkingHistoryItem>[];
    final liveNotes = controller.liveNotifications;

    return DefaultTabController(
      length: 2,
      child: Column(
        children: [
          if (u != null)
            Padding(
              padding: const EdgeInsets.fromLTRB(16, 14, 16, 10),
              child: Container(
                padding: const EdgeInsets.all(14),
                decoration: BoxDecoration(
                  gradient: const LinearGradient(
                    colors: [SparkColors.slate900, SparkColors.slate800],
                  ),
                  borderRadius: BorderRadius.circular(18),
                ),
                child: Row(
                  children: [
                    const Icon(
                      Icons.confirmation_number_outlined,
                      color: SparkColors.orangeBright,
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            u.vehiclePlate ?? 'Plat belum diatur',
                            style: const TextStyle(
                              color: Colors.white,
                              fontSize: 15,
                              fontFamily: 'monospace',
                              fontWeight: FontWeight.w900,
                            ),
                          ),
                          if (u.parkingCode != null)
                            Text(
                              'Kode Unik: ${u.parkingCode}',
                              style: const TextStyle(
                                color: Color(0xFFFDBA74),
                                fontSize: 11.5,
                                fontFamily: 'monospace',
                              ),
                            ),
                        ],
                      ),
                    ),
                    TextButton(
                      onPressed: () =>
                          showEditProfileSheet(context, controller: controller),
                      child: const Text(
                        'Ubah',
                        style: TextStyle(color: Color(0xFFFDBA74)),
                      ),
                    ),
                  ],
                ),
              ),
            ),
          const TabBar(
            labelColor: SparkColors.orange,
            indicatorColor: SparkColors.orange,
            tabs: [
              Tab(text: 'Riwayat Parkir'),
              Tab(text: 'Notifikasi Live'),
            ],
          ),
          Expanded(
            child: TabBarView(
              children: [
                ListView(
                  padding: const EdgeInsets.all(16),
                  children: history.isEmpty
                      ? [
                          const Padding(
                            padding: EdgeInsets.all(20),
                            child: Center(
                              child: Text(
                                'Belum ada riwayat parkir.',
                                style: TextStyle(color: SparkColors.slate500),
                              ),
                            ),
                          ),
                        ]
                      : [
                          for (final item in history) ...[
                            Container(
                              margin: const EdgeInsets.only(bottom: 8),
                              decoration: _elevatedCardDecoration(context),
                              child: ListTile(
                                leading: CircleAvatar(
                                  backgroundColor: item.action == 'Masuk'
                                      ? SparkColors.orangeSoft
                                      : SparkColors.emeraldSoft,
                                  child: Icon(
                                    item.action == 'Masuk'
                                        ? Icons.local_parking_rounded
                                        : Icons.check_rounded,
                                    color: item.action == 'Masuk'
                                        ? SparkColors.orange
                                        : SparkColors.emerald,
                                    size: 19,
                                  ),
                                ),
                                title: Text(
                                  '${item.action} • ${item.slot}',
                                  style: const TextStyle(
                                    fontWeight: FontWeight.w800,
                                    fontSize: 13.5,
                                  ),
                                ),
                                subtitle: Text(
                                  item.time,
                                  style: const TextStyle(
                                    fontSize: 11.5,
                                    color: SparkColors.slate500,
                                  ),
                                ),
                              ),
                            ),
                          ],
                        ],
                ),
                ListView(
                  padding: const EdgeInsets.all(16),
                  children: liveNotes.isEmpty
                      ? [
                          const Padding(
                            padding: EdgeInsets.all(20),
                            child: Center(
                              child: Text(
                                'Belum ada notifikasi aktivitas parkir.',
                                style: TextStyle(color: SparkColors.slate500),
                              ),
                            ),
                          ),
                        ]
                      : [
                          for (final note in liveNotes)
                            Container(
                              margin: const EdgeInsets.only(bottom: 8),
                              decoration: _elevatedCardDecoration(context),
                              child: ListTile(
                                leading: const Icon(
                                  Icons.notifications_active_outlined,
                                  color: SparkColors.emerald,
                                ),
                                title: Text(
                                  note,
                                  style: const TextStyle(
                                    fontSize: 13,
                                    fontWeight: FontWeight.w700,
                                  ),
                                ),
                              ),
                            ),
                        ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class ProfileAndSettingsTab extends StatelessWidget {
  final SparkController controller;
  const ProfileAndSettingsTab({super.key, required this.controller});

  @override
  Widget build(BuildContext context) {
    final u = controller.user;

    return ListView(
      padding: const EdgeInsets.fromLTRB(16, 16, 16, 28),
      children: [
        Container(
          padding: const EdgeInsets.all(18),
          decoration: _elevatedCardDecoration(context),
          child: Column(
            children: [
              Row(
                children: [
                  const BrandLogo(size: 50),
                  const SizedBox(width: 14),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          children: [
                            Flexible(
                              child: Text(
                                u?.name ?? 'Pengunjung Publik',
                                style: const TextStyle(
                                  fontWeight: FontWeight.w900,
                                  fontSize: 16.5,
                                ),
                              ),
                            ),
                            const SizedBox(width: 8),
                            StatusPill(
                              label: u == null
                                  ? 'PUBLIK'
                                  : (u.isAdmin ? 'ADMIN' : 'USER'),
                              foreground: u?.isAdmin == true
                                  ? SparkColors.orange
                                  : SparkColors.emerald,
                              background: u?.isAdmin == true
                                  ? SparkColors.orangeSoft
                                  : SparkColors.emeraldSoft,
                            ),
                          ],
                        ),
                        const SizedBox(height: 3),
                        Text(
                          u?.email ?? 'Masuk untuk fitur personal atau Admin.',
                          style: const TextStyle(
                            color: SparkColors.slate500,
                            fontSize: 12,
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 14),
              if (u == null)
                Row(
                  children: [
                    Expanded(
                      child: FilledButton(
                        onPressed: () =>
                            showAuthModalSheet(context, controller: controller),
                        child: const Text('Masuk Akun'),
                      ),
                    ),
                    const SizedBox(width: 10),
                    Expanded(
                      child: OutlinedButton(
                        onPressed: () => showAuthModalSheet(
                          context,
                          controller: controller,
                          startWithRegister: true,
                        ),
                        child: const Text('Daftar'),
                      ),
                    ),
                  ],
                )
              else
                Row(
                  children: [
                    Expanded(
                      child: OutlinedButton.icon(
                        onPressed: () => showEditProfileSheet(
                          context,
                          controller: controller,
                        ),
                        icon: const Icon(Icons.edit_outlined, size: 17),
                        label: const Text('Edit Profil'),
                      ),
                    ),
                    const SizedBox(width: 10),
                    Expanded(
                      child: OutlinedButton.icon(
                        style: OutlinedButton.styleFrom(
                          foregroundColor: SparkColors.rose,
                          side: const BorderSide(color: SparkColors.roseBorder),
                        ),
                        onPressed: () async {
                          await controller.logout();
                          if (context.mounted) {
                            ScaffoldMessenger.of(context).showSnackBar(
                              const SnackBar(
                                content: Text('Berhasil keluar dari akun.'),
                                behavior: SnackBarBehavior.floating,
                              ),
                            );
                          }
                        },
                        icon: const Icon(Icons.logout_rounded, size: 17),
                        label: const Text('Keluar'),
                      ),
                    ),
                  ],
                ),
            ],
          ),
        ),
        const SizedBox(height: 14),
        Container(
          decoration: _elevatedCardDecoration(context),
          child: Material(
            type: MaterialType.transparency,
            child: Column(
              children: [
                SwitchListTile(
                secondary: Icon(
                  controller.darkMode
                      ? Icons.dark_mode_rounded
                      : Icons.light_mode_rounded,
                  color: SparkColors.orange,
                ),
                title: const Text(
                  'Tema Gelap',
                  style: TextStyle(fontWeight: FontWeight.w800, fontSize: 14),
                ),
                value: controller.darkMode,
                onChanged: (_) => controller.toggleDarkMode(),
              ),
              if (controller.isAdmin) ...[
                const Divider(height: 1),
                SwitchListTile(
                  secondary: const Icon(
                    Icons.science_outlined,
                    color: SparkColors.amber,
                  ),
                  title: const Text(
                    'Mode Preview Simulasi',
                    style: TextStyle(fontWeight: FontWeight.w800, fontSize: 14),
                  ),
                  value: controller.isSimulationMode,
                  onChanged: (_) => controller.toggleSimulationPreview(),
                ),
              ],
              const Divider(height: 1),
              ListTile(
                leading: const Icon(
                  Icons.dns_outlined,
                  color: SparkColors.emerald,
                ),
                title: const Text(
                  'Server VPS / Backend MySQL',
                  style: TextStyle(fontWeight: FontWeight.w800, fontSize: 14),
                ),
                subtitle: Text(
                  controller.effectiveBaseUrl,
                  style: const TextStyle(fontSize: 11.5, fontFamily: 'monospace'),
                ),
                trailing: const Icon(Icons.chevron_right_rounded),
                onTap: () =>
                    showServerConfigSheet(context, controller: controller),
              ),
            ],
          ),
        ),
        ),
      ],
    );
  }
}
