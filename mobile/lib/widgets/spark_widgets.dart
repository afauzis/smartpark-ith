import 'dart:math' as math;
import 'package:flutter/material.dart';
import '../models/spark_models.dart';
import '../theme/spark_theme.dart';

class BrandLogo extends StatelessWidget {
  final double size;
  const BrandLogo({super.key, this.size = 36});

  @override
  Widget build(BuildContext context) {
    return Container(
      width: size,
      height: size,
      padding: EdgeInsets.all(size * 0.14),
      decoration: BoxDecoration(
        color: SparkColors.orangeSoft,
        borderRadius: BorderRadius.circular(size * 0.32),
        border: Border.all(color: SparkColors.orangeBorder),
      ),
      child: Image.asset(
        'assets/images/logo_spark.png',
        fit: BoxFit.contain,
        errorBuilder: (_, _, _) => Icon(
          Icons.local_parking_rounded,
          size: size * 0.56,
          color: SparkColors.orange,
        ),
      ),
    );
  }
}

class StatusPill extends StatelessWidget {
  final String label;
  final Color foreground;
  final Color background;
  final Color? border;
  final bool pulse;
  final IconData? icon;

  const StatusPill({
    super.key,
    required this.label,
    required this.foreground,
    required this.background,
    this.border,
    this.pulse = false,
    this.icon,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
      decoration: BoxDecoration(
        color: background,
        borderRadius: BorderRadius.circular(999),
        border: border != null ? Border.all(color: border!) : null,
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          if (icon != null) ...[
            Icon(icon, size: 13, color: foreground),
            const SizedBox(width: 5),
          ] else if (pulse) ...[
            Container(
              width: 7,
              height: 7,
              decoration: BoxDecoration(
                color: foreground,
                shape: BoxShape.circle,
              ),
            ),
            const SizedBox(width: 6),
          ],
          Text(
            label,
            style: TextStyle(
              color: foreground,
              fontSize: 11,
              fontWeight: FontWeight.w900,
              letterSpacing: 0.4,
            ),
          ),
        ],
      ),
    );
  }
}

class SectionHeader extends StatelessWidget {
  final String eyebrow;
  final String title;
  final Widget? trailing;

  const SectionHeader({
    super.key,
    required this.eyebrow,
    required this.title,
    this.trailing,
  });

  @override
  Widget build(BuildContext context) {
    final isDark = Theme.of(context).brightness == Brightness.dark;
    return Row(
      crossAxisAlignment: CrossAxisAlignment.end,
      children: [
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                eyebrow.toUpperCase(),
                style: const TextStyle(
                  color: SparkColors.orange,
                  fontSize: 10.5,
                  fontWeight: FontWeight.w900,
                  letterSpacing: 1.4,
                ),
              ),
              const SizedBox(height: 3),
              Text(
                title,
                style: TextStyle(
                  fontSize: 18,
                  fontWeight: FontWeight.w900,
                  color: isDark ? Colors.white : SparkColors.slate900,
                  letterSpacing: -0.3,
                ),
              ),
            ],
          ),
        ),
        ?trailing,
      ],
    );
  }
}

class AvailabilityHeroCard extends StatelessWidget {
  final SparkLiveSnapshot snapshot;
  final String roleBadge;
  final bool showTechnicalDetails;

  const AvailabilityHeroCard({
    super.key,
    required this.snapshot,
    required this.roleBadge,
    this.showTechnicalDetails = false,
  });

  @override
  Widget build(BuildContext context) {
    final available = snapshot.availableCount;
    final occupied = snapshot.occupiedCount;
    final isFull = snapshot.isFull;
    final gateOpening = snapshot.isGateActivelyOpening();
    final remSec = snapshot.remainingGateOpenSeconds();

    final statusColor = isFull
        ? SparkColors.roseBright
        : (available == 1 ? const Color(0xFFFBBF24) : SparkColors.emeraldBright);

    final statusLabel = isFull
        ? 'PARKIR PENUH'
        : (available == 1 ? 'HAMPIR PENUH' : 'TERSEDIA');

    return Container(
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [SparkColors.slate950, Color(0xFF131C31), SparkColors.slate800],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(26),
        boxShadow: [
          BoxShadow(
            color: SparkColors.slate950.withValues(alpha: 0.18),
            blurRadius: 24,
            offset: const Offset(0, 12),
          ),
        ],
      ),
      child: Stack(
        children: [
          Positioned(
            right: -30,
            top: -30,
            child: Container(
              width: 140,
              height: 140,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: SparkColors.orange.withValues(alpha: 0.16),
              ),
            ),
          ),
          Padding(
            padding: const EdgeInsets.all(22),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 10,
                        vertical: 5,
                      ),
                      decoration: BoxDecoration(
                        color: SparkColors.orange.withValues(alpha: 0.18),
                        borderRadius: BorderRadius.circular(999),
                        border: Border.all(
                          color: SparkColors.orangeBright.withValues(alpha: 0.35),
                        ),
                      ),
                      child: Text(
                        roleBadge.toUpperCase(),
                        style: const TextStyle(
                          color: Color(0xFFFED7AA),
                          fontSize: 10,
                          fontWeight: FontWeight.w900,
                          letterSpacing: 1.1,
                        ),
                      ),
                    ),
                    const Spacer(),
                    Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 10,
                        vertical: 5,
                      ),
                      decoration: BoxDecoration(
                        color: statusColor.withValues(alpha: 0.16),
                        borderRadius: BorderRadius.circular(999),
                        border: Border.all(
                          color: statusColor.withValues(alpha: 0.4),
                        ),
                      ),
                      child: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          Container(
                            width: 7,
                            height: 7,
                            decoration: BoxDecoration(
                              color: statusColor,
                              shape: BoxShape.circle,
                            ),
                          ),
                          const SizedBox(width: 6),
                          Text(
                            statusLabel,
                            style: TextStyle(
                              color: statusColor,
                              fontSize: 10.5,
                              fontWeight: FontWeight.w900,
                              letterSpacing: 0.6,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 18),
                Row(
                  crossAxisAlignment: CrossAxisAlignment.center,
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text(
                            'Ketersediaan Slot Real-Time',
                            style: TextStyle(
                              color: SparkColors.slate400,
                              fontSize: 12.5,
                              fontWeight: FontWeight.w600,
                            ),
                          ),
                          const SizedBox(height: 6),
                          Row(
                            crossAxisAlignment: CrossAxisAlignment.baseline,
                            textBaseline: TextBaseline.alphabetic,
                            children: [
                              Text(
                                '$available',
                                style: const TextStyle(
                                  color: Colors.white,
                                  fontSize: 46,
                                  height: 1.0,
                                  fontWeight: FontWeight.w900,
                                ),
                              ),
                              const SizedBox(width: 8),
                              const Text(
                                '/ 3 slot kosong',
                                style: TextStyle(
                                  color: Color(0xFFCBD5E1),
                                  fontSize: 16,
                                  fontWeight: FontWeight.w700,
                                ),
                              ),
                            ],
                          ),
                          const SizedBox(height: 8),
                          Text(
                            isFull
                                ? (showTechnicalDetails
                                      ? 'Push-button fisik gerbang dikunci otomatis oleh ESP32.'
                                      : ' Seluruh slot sedang digunakan saat ini.')
                                : '$occupied slot terisi • Area parkir Kampus ITH siap digunakan.',
                            style: const TextStyle(
                              color: SparkColors.slate400,
                              fontSize: 12,
                              height: 1.4,
                            ),
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(width: 14),
                    SizedBox(
                      width: 74,
                      height: 74,
                      child: Stack(
                        alignment: Alignment.center,
                        children: [
                          SizedBox(
                            width: 74,
                            height: 74,
                            child: CircularProgressIndicator(
                              value: available / SparkHardwareSpec.totalSlots,
                              strokeWidth: 7,
                              backgroundColor: Colors.white.withValues(alpha: 0.1),
                              valueColor: AlwaysStoppedAnimation<Color>(
                                statusColor,
                              ),
                              strokeCap: StrokeCap.round,
                            ),
                          ),
                          Icon(
                            isFull
                                ? Icons.lock_outline_rounded
                                : Icons.directions_car_filled_rounded,
                            color: statusColor,
                            size: 28,
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
                if (showTechnicalDetails) ...[
                  const SizedBox(height: 18),
                  Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 14,
                      vertical: 11,
                    ),
                    decoration: BoxDecoration(
                      color: Colors.white.withValues(alpha: 0.06),
                      borderRadius: BorderRadius.circular(16),
                      border: Border.all(
                        color: Colors.white.withValues(alpha: 0.09),
                      ),
                    ),
                    child: Row(
                      children: [
                        Icon(
                          gateOpening
                              ? Icons.lock_open_rounded
                              : Icons.verified_user_outlined,
                          color: gateOpening
                              ? SparkColors.emeraldBright
                              : const Color(0xFFFDBA74),
                          size: 18,
                        ),
                        const SizedBox(width: 10),
                        Expanded(
                          child: Text(
                            gateOpening
                                ? 'Palang Servo Terbuka (15°)${remSec > 0 ? ' • Menutup dlm ${remSec.toStringAsFixed(1)} dtk' : ''}'
                                : 'Palang Gerbang Tertutup Aman (90°) • ${snapshot.waitingQueue.isEmpty ? 'Antrean OCR Kosong' : '${snapshot.waitingQueue.length} Mobil Antre Masuk'}',
                            style: const TextStyle(
                              color: Colors.white,
                              fontSize: 12,
                              fontWeight: FontWeight.w700,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class InteractiveMaketMap extends StatelessWidget {
  final SparkLiveSnapshot snapshot;
  final String? highlightedSlotLabel; // e.g. 'SLOT A'
  final bool showSensorDetails;
  final ValueChanged<ParkingSlotData>? onSlotTap;

  const InteractiveMaketMap({
    super.key,
    required this.snapshot,
    this.highlightedSlotLabel,
    this.showSensorDetails = false,
    this.onSlotTap,
  });

  @override
  Widget build(BuildContext context) {
    final gateOpen = snapshot.isGateActivelyOpening();
    final waitingFirst = snapshot.waitingQueue.isNotEmpty
        ? snapshot.waitingQueue.first
        : null;

    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: SparkColors.slate900,
        borderRadius: BorderRadius.circular(24),
        border: Border.all(color: SparkColors.slate800),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Header Maket
          Row(
            children: [
              Container(
                padding: const EdgeInsets.all(8),
                decoration: BoxDecoration(
                  color: SparkColors.orange.withValues(alpha: 0.16),
                  borderRadius: BorderRadius.circular(11),
                ),
                child: const Icon(
                  Icons.map_outlined,
                  color: SparkColors.orangeBright,
                  size: 18,
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Denah Visual Slot Parkir',
                      style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w900,
                        fontSize: 15,
                      ),
                    ),
                    Text(
                      showSensorDetails
                          ? 'Ketuk petak slot untuk inspeksi sensor & detail kendaraan'
                          : 'Ketuk petak slot untuk menandai lokasi parkir kendaraanmu',
                      style: const TextStyle(
                        color: SparkColors.slate400,
                        fontSize: 11,
                      ),
                    ),
                  ],
                ),
              ),
              StatusPill(
                label: snapshot.isSimulated
                    ? 'SIMULASI'
                    : (snapshot.isConnected ? 'LIVE' : 'SYNC'),
                foreground: snapshot.isSimulated
                    ? const Color(0xFFFBBF24)
                    : SparkColors.emeraldBright,
                background: Colors.white.withValues(alpha: 0.08),
                pulse: true,
              ),
            ],
          ),
          const SizedBox(height: 16),

          if (showSensorDetails) ...[
            // Entrance Gate & Camera OCR Zone (Admin only)
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 11),
              decoration: BoxDecoration(
                color: SparkColors.slate950,
                borderRadius: BorderRadius.circular(16),
                border: Border.all(
                  color: gateOpen
                      ? SparkColors.emeraldBright.withValues(alpha: 0.6)
                      : SparkColors.slate800,
                ),
              ),
              child: Row(
                children: [
                  Icon(
                    Icons.videocam_outlined,
                    size: 18,
                    color: waitingFirst != null
                        ? SparkColors.orangeBright
                        : SparkColors.slate400,
                  ),
                  const SizedBox(width: 8),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          waitingFirst != null
                              ? 'Antrean Kamera AI: ${waitingFirst.plat} (${waitingFirst.kodeUnik})'
                              : 'Gerbang Masuk • Kamera OCR & Push-Button',
                          style: const TextStyle(
                            color: Colors.white,
                            fontSize: 11.5,
                            fontWeight: FontWeight.w800,
                          ),
                        ),
                        Text(
                          snapshot.isFull && !gateOpen
                              ? 'Tombol fisik dikunci (3/3 penuh) • Menunggu slot kosong'
                              : (gateOpen
                                    ? 'Servo membuka 15° -> Silakan masuk ke slot'
                                    : 'Servo tertutup 90° • Siap memindai plat masuk'),
                          style: const TextStyle(
                            color: SparkColors.slate400,
                            fontSize: 10.5,
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 8),
                  SizedBox(
                    width: 48,
                    height: 28,
                    child: Stack(
                      alignment: Alignment.bottomLeft,
                      children: [
                        Container(
                          width: 9,
                          height: 16,
                          decoration: BoxDecoration(
                            color: SparkColors.orange,
                            borderRadius: BorderRadius.circular(3),
                          ),
                        ),
                        TweenAnimationBuilder<double>(
                          tween: Tween<double>(
                            begin: 0,
                            end: gateOpen ? -math.pi / 2.4 : 0,
                          ),
                          duration: const Duration(milliseconds: 450),
                          curve: Curves.easeOutBack,
                          builder: (context, angle, child) {
                            return Transform.rotate(
                              angle: angle,
                              alignment: Alignment.centerLeft,
                              child: child,
                            );
                          },
                          child: Container(
                            margin: const EdgeInsets.only(left: 5, bottom: 9),
                            width: 40,
                            height: 5,
                            decoration: BoxDecoration(
                              gradient: LinearGradient(
                                colors: gateOpen
                                    ? [SparkColors.emeraldBright, Colors.white]
                                    : [SparkColors.roseBright, Colors.white],
                              ),
                              borderRadius: BorderRadius.circular(4),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 12),
          ],

          // 3 Interactive Parking Bays (Slot A, Slot B, Slot C)
          Row(
            children: [
              for (int i = 0; i < snapshot.slots.length; i++) ...[
                if (i > 0) const SizedBox(width: 10),
                Expanded(
                  child: _MaketBayTile(
                    slot: snapshot.slots[i],
                    showSensorDetails: showSensorDetails,
                    isMySlot:
                        highlightedSlotLabel != null &&
                        highlightedSlotLabel!.toUpperCase() ==
                            snapshot.slots[i].label,
                    onTap: onSlotTap != null
                        ? () => onSlotTap!(snapshot.slots[i])
                        : null,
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

class _MaketBayTile extends StatelessWidget {
  final ParkingSlotData slot;
  final bool isMySlot;
  final bool showSensorDetails;
  final VoidCallback? onTap;

  const _MaketBayTile({
    required this.slot,
    required this.isMySlot,
    required this.showSensorDetails,
    this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final occupied = slot.isOccupied;
    final accent = isMySlot
        ? SparkColors.orangeBright
        : (occupied ? SparkColors.roseBright : SparkColors.emeraldBright);

    return Material(
      color: Colors.transparent,
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(18),
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 280),
          padding: const EdgeInsets.fromLTRB(10, 11, 10, 11),
          decoration: BoxDecoration(
            color: occupied
                ? const Color(0xFF23121B)
                : const Color(0xFF0D231E),
            borderRadius: BorderRadius.circular(18),
            border: Border.all(
              color: isMySlot
                  ? SparkColors.orangeBright
                  : accent.withValues(alpha: 0.55),
              width: isMySlot ? 2.2 : 1.3,
            ),
          ),
          child: Column(
            children: [
              // Physical LED Indicator + Slot Label
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    slot.label,
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 12,
                      fontWeight: FontWeight.w900,
                    ),
                  ),
                  Container(
                    width: 10,
                    height: 10,
                    decoration: BoxDecoration(
                      shape: BoxShape.circle,
                      color: slot.ledOn
                          ? SparkColors.roseBright
                          : SparkColors.slate700,
                      boxShadow: slot.ledOn
                          ? [
                              BoxShadow(
                                color: SparkColors.roseBright.withValues(
                                  alpha: 0.7,
                                ),
                                blurRadius: 8,
                                spreadRadius: 1,
                              ),
                            ]
                          : null,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),

              // Vehicle / Empty Parking Spot Visual
              SizedBox(
                height: 64,
                child: AnimatedSwitcher(
                  duration: const Duration(milliseconds: 300),
                  child: occupied
                      ? Container(
                          key: ValueKey('car_${slot.key}'),
                          width: 48,
                          height: 62,
                          decoration: BoxDecoration(
                            gradient: LinearGradient(
                              colors: isMySlot
                                  ? [SparkColors.orangeBright, SparkColors.orange]
                                  : [SparkColors.roseBright, SparkColors.rose],
                              begin: Alignment.topCenter,
                              end: Alignment.bottomCenter,
                            ),
                            borderRadius: BorderRadius.circular(14),
                            boxShadow: [
                              BoxShadow(
                                color: accent.withValues(alpha: 0.35),
                                blurRadius: 10,
                                offset: const Offset(0, 4),
                              ),
                            ],
                          ),
                          child: const Icon(
                            Icons.directions_car_filled_rounded,
                            color: Colors.white,
                            size: 28,
                          ),
                        )
                      : Container(
                          key: ValueKey('empty_${slot.key}'),
                          width: 48,
                          height: 62,
                          alignment: Alignment.center,
                          decoration: BoxDecoration(
                            borderRadius: BorderRadius.circular(14),
                            border: Border.all(
                              color: SparkColors.emeraldBright.withValues(
                                alpha: 0.35,
                              ),
                            ),
                          ),
                          child: Text(
                            'P',
                            style: TextStyle(
                              color: SparkColors.emeraldBright.withValues(
                                alpha: 0.7,
                              ),
                              fontSize: 22,
                              fontWeight: FontWeight.w900,
                            ),
                          ),
                        ),
                ),
              ),
              const SizedBox(height: 10),

              if (isMySlot)
                Container(
                  margin: const EdgeInsets.only(bottom: 4),
                  padding: const EdgeInsets.symmetric(
                    horizontal: 6,
                    vertical: 2,
                  ),
                  decoration: BoxDecoration(
                    color: SparkColors.orangeBright,
                    borderRadius: BorderRadius.circular(6),
                  ),
                  child: const Text(
                    'PARKIRKU',
                    style: TextStyle(
                      color: Colors.white,
                      fontSize: 8.5,
                      fontWeight: FontWeight.w900,
                    ),
                  ),
                ),

              Text(
                occupied
                    ? (showSensorDetails && slot.hasPlate
                          ? slot.plat
                          : (slot.hasUniqueCode ? slot.kodeUnik : 'TERISI'))
                    : 'KOSONG',
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                style: TextStyle(
                  color: occupied ? Colors.white : SparkColors.emeraldBright,
                  fontSize: 10.5,
                  fontWeight: FontWeight.w900,
                ),
              ),
              const SizedBox(height: 2),
              Text(
                showSensorDetails
                    ? (slot.jarak != null
                          ? 'HC ${slot.jarakLabel}'
                          : 'HC - cm')
                    : (occupied ? 'Slot Terisi' : 'Siap digunakan'),
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                style: TextStyle(
                  color: showSensorDetails && slot.isWithinUltrasonicZone
                      ? SparkColors.roseBright
                      : SparkColors.slate400,
                  fontSize: 9.5,
                  fontWeight: showSensorDetails && slot.isWithinUltrasonicZone
                      ? FontWeight.w900
                      : FontWeight.w600,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class SlotTelemetryCard extends StatelessWidget {
  final ParkingSlotData slot;
  final bool showAdminSensors;
  final bool isBookmarked;
  final int? fallbackLdrValue;
  final VoidCallback? onBookmark;

  const SlotTelemetryCard({
    super.key,
    required this.slot,
    this.showAdminSensors = false,
    this.isBookmarked = false,
    this.fallbackLdrValue,
    this.onBookmark,
  });

  @override
  Widget build(BuildContext context) {
    final occupied = slot.isOccupied;
    final isDark = Theme.of(context).brightness == Brightness.dark;
    final accent = occupied ? SparkColors.rose : SparkColors.emerald;
    final softBg = occupied ? SparkColors.roseSoft : SparkColors.emeraldSoft;

    final distanceProgress = slot.hcProximityRatio;
    final effectiveLdr = slot.ldr ?? fallbackLdrValue;
    final effectiveLdrLabel = effectiveLdr != null
        ? '$effectiveLdr / ${SparkHardwareSpec.ldrAdcMax}'
        : '-';
    final effectiveLdrRatio = effectiveLdr == null
        ? 0.0
        : (effectiveLdr / SparkHardwareSpec.ldrAdcMax).clamp(0.0, 1.0);

    return Card(
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(22),
        side: BorderSide(
          color: isBookmarked
              ? SparkColors.orange
              : (isDark ? SparkColors.slate800 : SparkColors.slate200),
          width: isBookmarked ? 2 : 1,
        ),
      ),
      child: Padding(
        padding: const EdgeInsets.all(18),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  width: 44,
                  height: 44,
                  alignment: Alignment.center,
                  decoration: BoxDecoration(
                    color: isDark ? accent.withValues(alpha: 0.18) : softBg,
                    borderRadius: BorderRadius.circular(14),
                  ),
                  child: Text(
                    slot.upperKey,
                    style: TextStyle(
                      fontSize: 19,
                      fontWeight: FontWeight.w900,
                      color: occupied
                          ? (isDark ? SparkColors.roseBright : SparkColors.rose)
                          : (isDark
                                ? SparkColors.emeraldBright
                                : SparkColors.emerald),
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
                            slot.label,
                            style: const TextStyle(
                              fontWeight: FontWeight.w900,
                              fontSize: 16,
                            ),
                          ),
                          if (isBookmarked) ...[
                            const SizedBox(width: 8),
                            const StatusPill(
                              label: 'LOKASIKU',
                              foreground: SparkColors.orange,
                              background: SparkColors.orangeSoft,
                            ),
                          ],
                        ],
                      ),
                      const SizedBox(height: 2),
                      Text(
                        occupied
                            ? 'Durasi parkir: ${slot.durationLabel()}'
                            : 'Petak siap digunakan',
                        style: const TextStyle(
                          color: SparkColors.slate500,
                          fontSize: 12,
                          fontWeight: FontWeight.w600,
                        ),
                      ),
                    ],
                  ),
                ),
                StatusPill(
                  label: occupied ? 'TERISI' : 'KOSONG',
                  foreground: occupied
                      ? (isDark ? SparkColors.roseBright : SparkColors.rose)
                      : (isDark
                            ? SparkColors.emeraldBright
                            : SparkColors.emerald),
                  background: isDark
                      ? accent.withValues(alpha: 0.16)
                      : softBg,
                  pulse: true,
                ),
              ],
            ),
            const SizedBox(height: 14),
            Container(
              padding: const EdgeInsets.all(13),
              decoration: BoxDecoration(
                color: isDark ? SparkColors.slate950 : SparkColors.slate50,
                borderRadius: BorderRadius.circular(15),
                border: Border.all(
                  color: isDark ? SparkColors.slate800 : SparkColors.slate200,
                ),
              ),
              child: Column(
                children: [
                  _kvRow(
                    'Identitas Plat',
                    occupied
                        ? (slot.hasPlate ? slot.plat : 'Menunggu sinkron OCR')
                        : '-',
                    mono: true,
                  ),
                  const SizedBox(height: 7),
                  _kvRow(
                    'Kode Unik OCR',
                    occupied && slot.hasUniqueCode ? slot.kodeUnik : '-',
                    mono: true,
                    highlight: occupied && slot.hasUniqueCode,
                  ),
                  if (occupied && slot.waktuParkir != '-') ...[
                    const SizedBox(height: 7),
                    _kvRow('Waktu Masuk', slot.waktuParkir),
                  ],
                  if (showAdminSensors) ...[
                    const Padding(
                      padding: EdgeInsets.symmetric(vertical: 9),
                      child: Divider(height: 1),
                    ),
                    _kvRow(
                      'HC-SR04 (Batas ≤ 4.0 cm)',
                      slot.jarakLabel,
                      mono: true,
                      highlight: slot.isWithinUltrasonicZone,
                    ),
                    const SizedBox(height: 6),
                    ClipRRect(
                      borderRadius: BorderRadius.circular(6),
                      child: LinearProgressIndicator(
                        value: distanceProgress,
                        minHeight: 6,
                        backgroundColor: isDark
                            ? SparkColors.slate800
                            : SparkColors.slate200,
                        valueColor: AlwaysStoppedAnimation<Color>(
                          slot.isWithinUltrasonicZone
                              ? SparkColors.roseBright
                              : SparkColors.emerald,
                        ),
                      ),
                    ),
                    const SizedBox(height: 10),
                    _kvRow('Sensor LDR (12-bit ADC)', effectiveLdrLabel, mono: true),
                    const SizedBox(height: 6),
                    ClipRRect(
                      borderRadius: BorderRadius.circular(6),
                      child: LinearProgressIndicator(
                        value: effectiveLdrRatio,
                        minHeight: 6,
                        backgroundColor: isDark
                            ? SparkColors.slate800
                            : SparkColors.slate200,
                        valueColor: const AlwaysStoppedAnimation<Color>(
                          SparkColors.orangeBright,
                        ),
                      ),
                    ),
                    const SizedBox(height: 9),
                    _kvRow(
                      'LED Indikator Fisik',
                      slot.ledOn ? 'MENYALA (HIGH)' : 'MATI (LOW)',
                      highlight: slot.ledOn,
                    ),
                  ],
                ],
              ),
            ),
            if (onBookmark != null) ...[
              const SizedBox(height: 12),
              SizedBox(
                width: double.infinity,
                child: isBookmarked
                    ? OutlinedButton.icon(
                        onPressed: onBookmark,
                        icon: const Icon(Icons.check_circle, size: 18),
                        label: const Text('Ditandai sebagai Lokasi Parkirmu'),
                      )
                    : FilledButton.tonalIcon(
                        onPressed: onBookmark,
                        icon: const Icon(Icons.bookmark_add_outlined, size: 18),
                        label: Text('Simpan Lokasi di ${slot.label}'),
                      ),
              ),
            ],
          ],
        ),
      ),
    );
  }

  Widget _kvRow(
    String label,
    String value, {
    bool mono = false,
    bool highlight = false,
  }) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: const TextStyle(
            color: SparkColors.slate500,
            fontSize: 12,
            fontWeight: FontWeight.w600,
          ),
        ),
        const SizedBox(width: 8),
        Flexible(
          child: Text(
            value,
            textAlign: TextAlign.right,
            style: TextStyle(
              fontWeight: FontWeight.w800,
              fontSize: 12.5,
              fontFamily: mono ? 'monospace' : null,
              color: highlight ? SparkColors.orange : null,
            ),
          ),
        ),
      ],
    );
  }
}

Future<void> showSlotInspectionSheet(
  BuildContext context, {
  required ParkingSlotData slot,
  required bool isAdmin,
  required bool isLoggedIn,
  required bool isBookmarked,
  int? fallbackLdrValue,
  VoidCallback? onSaveSlot,
}) async {
  await showModalBottomSheet<void>(
    context: context,
    isScrollControlled: true,
    showDragHandle: true,
    builder: (ctx) => SafeArea(
      child: Padding(
        padding: const EdgeInsets.fromLTRB(20, 4, 20, 24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            SlotTelemetryCard(
              slot: slot,
              showAdminSensors: isAdmin,
              isBookmarked: isBookmarked,
              fallbackLdrValue: fallbackLdrValue,
              onBookmark: (isLoggedIn && !isAdmin && onSaveSlot != null)
                  ? () {
                      Navigator.pop(ctx);
                      onSaveSlot();
                    }
                  : null,
            ),
          ],
        ),
      ),
    ),
  );
}
