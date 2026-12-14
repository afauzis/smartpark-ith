import 'package:flutter/material.dart';
import '../services/spark_api_service.dart';
import '../services/spark_controller.dart';
import '../theme/spark_theme.dart';
import '../widgets/spark_widgets.dart';

Future<void> showAuthModalSheet(
  BuildContext context, {
  required SparkController controller,
  bool startWithRegister = false,
}) async {
  await showModalBottomSheet<void>(
    context: context,
    isScrollControlled: true,
    showDragHandle: true,
    builder: (_) => _AuthSheetContent(
      controller: controller,
      startWithRegister: startWithRegister,
    ),
  );
}

class _AuthSheetContent extends StatefulWidget {
  final SparkController controller;
  final bool startWithRegister;

  const _AuthSheetContent({
    required this.controller,
    required this.startWithRegister,
  });

  @override
  State<_AuthSheetContent> createState() => _AuthSheetContentState();
}

class _AuthSheetContentState extends State<_AuthSheetContent> {
  late bool isRegister = widget.startWithRegister;
  final nameCtrl = TextEditingController();
  final emailCtrl = TextEditingController();
  final plateCtrl = TextEditingController();
  final passCtrl = TextEditingController();
  final confirmCtrl = TextEditingController();
  bool obscure = true;
  String? errorText;

  @override
  void dispose() {
    nameCtrl.dispose();
    emailCtrl.dispose();
    plateCtrl.dispose();
    passCtrl.dispose();
    confirmCtrl.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    setState(() => errorText = null);
    if (emailCtrl.text.trim().isEmpty || passCtrl.text.isEmpty) {
      setState(() => errorText = 'Email dan password wajib diisi.');
      return;
    }
    if (isRegister) {
      if (nameCtrl.text.trim().isEmpty) {
        setState(() => errorText = 'Nama lengkap wajib diisi.');
        return;
      }
      if (passCtrl.text != confirmCtrl.text) {
        setState(() => errorText = 'Konfirmasi password belum sama.');
        return;
      }
    }

    try {
      final msg = isRegister
          ? await widget.controller.register(
              name: nameCtrl.text,
              email: emailCtrl.text,
              password: passCtrl.text,
              passwordConfirmation: confirmCtrl.text,
              vehiclePlate: plateCtrl.text,
            )
          : await widget.controller.login(
              email: emailCtrl.text,
              password: passCtrl.text,
            );

      if (mounted) {
        Navigator.pop(context);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(msg), behavior: SnackBarBehavior.floating),
        );
      }
    } on ApiException catch (e) {
      if (mounted) {
        setState(() => errorText = e.message);
      }
    } catch (e) {
      if (mounted) {
        setState(() => errorText = '$e');
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return ListenableBuilder(
      listenable: widget.controller,
      builder: (context, _) {
        final busy = widget.controller.authBusy;
        return Padding(
          padding: EdgeInsets.fromLTRB(
            20,
            4,
            20,
            MediaQuery.of(context).viewInsets.bottom + 24,
          ),
          child: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    const BrandLogo(size: 42),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            isRegister
                                ? 'Buat Akun SPARK ITH'
                                : 'Masuk ke SPARK ITH',
                            style: const TextStyle(
                              fontSize: 20,
                              fontWeight: FontWeight.w900,
                            ),
                          ),
                          const Text(
                            'Terintegrasi dengan akun Website (MySQL)',
                            style: TextStyle(
                              fontSize: 12,
                              color: SparkColors.slate500,
                            ),
                          ),
                        ],
                      ),
                    ),
                    IconButton(
                      tooltip: 'Pengaturan URL Server VPS',
                      onPressed: () => showServerConfigSheet(
                        context,
                        controller: widget.controller,
                      ),
                      icon: const Icon(Icons.dns_outlined),
                    ),
                  ],
                ),
                const SizedBox(height: 16),

                // Mode Switcher
                Container(
                  padding: const EdgeInsets.all(4),
                  decoration: BoxDecoration(
                    color: Theme.of(context).brightness == Brightness.dark
                        ? SparkColors.slate950
                        : SparkColors.slate100,
                    borderRadius: BorderRadius.circular(14),
                  ),
                  child: Row(
                    children: [
                      Expanded(
                        child: _modeTab(
                          label: 'Masuk',
                          selected: !isRegister,
                          onTap: () => setState(() {
                            isRegister = false;
                            errorText = null;
                          }),
                        ),
                      ),
                      Expanded(
                        child: _modeTab(
                          label: 'Daftar Akun',
                          selected: isRegister,
                          onTap: () => setState(() {
                            isRegister = true;
                            errorText = null;
                          }),
                        ),
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 16),

                if (errorText != null) ...[
                  Container(
                    width: double.infinity,
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: SparkColors.roseSoft,
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(color: SparkColors.roseBorder),
                    ),
                    child: Text(
                      errorText!,
                      style: const TextStyle(
                        color: SparkColors.rose,
                        fontSize: 12.5,
                        fontWeight: FontWeight.w700,
                      ),
                    ),
                  ),
                  const SizedBox(height: 14),
                ],

                if (isRegister) ...[
                  TextField(
                    controller: nameCtrl,
                    textInputAction: TextInputAction.next,
                    decoration: const InputDecoration(
                      labelText: 'Nama Lengkap',
                      prefixIcon: Icon(Icons.badge_outlined),
                    ),
                  ),
                  const SizedBox(height: 12),
                ],

                TextField(
                  controller: emailCtrl,
                  keyboardType: TextInputType.emailAddress,
                  textInputAction: TextInputAction.next,
                  decoration: const InputDecoration(
                    labelText: 'Email Kampus / Pribadi',
                    hintText: 'mahasiswa@ith.ac.id',
                    prefixIcon: Icon(Icons.alternate_email_rounded),
                  ),
                ),
                const SizedBox(height: 12),

                if (isRegister) ...[
                  TextField(
                    controller: plateCtrl,
                    textCapitalization: TextCapitalization.characters,
                    textInputAction: TextInputAction.next,
                    decoration: const InputDecoration(
                      labelText: 'Nomor Plat Kendaraan (Opsional)',
                      hintText: 'Contoh: DB 3630 EN',
                      prefixIcon: Icon(Icons.directions_car_outlined),
                    ),
                  ),
                  const SizedBox(height: 12),
                ],

                TextField(
                  controller: passCtrl,
                  obscureText: obscure,
                  textInputAction: isRegister
                      ? TextInputAction.next
                      : TextInputAction.done,
                  onSubmitted: (_) {
                    if (!isRegister && !busy) _submit();
                  },
                  decoration: InputDecoration(
                    labelText: 'Kata Sandi',
                    prefixIcon: const Icon(Icons.lock_outline_rounded),
                    suffixIcon: IconButton(
                      onPressed: () => setState(() => obscure = !obscure),
                      icon: Icon(
                        obscure
                            ? Icons.visibility_outlined
                            : Icons.visibility_off_outlined,
                      ),
                    ),
                  ),
                ),

                if (isRegister) ...[
                  const SizedBox(height: 12),
                  TextField(
                    controller: confirmCtrl,
                    obscureText: obscure,
                    onSubmitted: (_) {
                      if (!busy) _submit();
                    },
                    decoration: const InputDecoration(
                      labelText: 'Konfirmasi Kata Sandi',
                      prefixIcon: Icon(Icons.verified_user_outlined),
                    ),
                  ),
                ],

                const SizedBox(height: 18),
                SizedBox(
                  width: double.infinity,
                  child: FilledButton.icon(
                    onPressed: busy ? null : _submit,
                    icon: busy
                        ? const SizedBox(
                            width: 18,
                            height: 18,
                            child: CircularProgressIndicator(
                              strokeWidth: 2.2,
                              color: Colors.white,
                            ),
                          )
                        : Icon(
                            isRegister
                                ? Icons.person_add_alt_1_rounded
                                : Icons.login_rounded,
                          ),
                    label: Text(
                      busy
                          ? 'Memproses...'
                          : (isRegister ? 'Daftar & Masuk' : 'Masuk ke Akun'),
                    ),
                  ),
                ),
                const SizedBox(height: 10),
                Center(
                  child: Text(
                    'Server aktif: ${widget.controller.effectiveBaseUrl}',
                    style: const TextStyle(
                      fontSize: 11,
                      color: SparkColors.slate400,
                    ),
                  ),
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  Widget _modeTab({
    required String label,
    required bool selected,
    required VoidCallback onTap,
  }) {
    return GestureDetector(
      onTap: onTap,
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 180),
        padding: const EdgeInsets.symmetric(vertical: 10),
        decoration: BoxDecoration(
          color: selected ? SparkColors.slate900 : Colors.transparent,
          borderRadius: BorderRadius.circular(11),
        ),
        child: Text(
          label,
          textAlign: TextAlign.center,
          style: TextStyle(
            fontWeight: FontWeight.w800,
            fontSize: 13,
            color: selected ? Colors.white : SparkColors.slate500,
          ),
        ),
      ),
    );
  }
}

Future<void> showServerConfigSheet(
  BuildContext context, {
  required SparkController controller,
}) async {
  final urlCtrl = TextEditingController(
    text: controller.customBaseUrl ?? controller.effectiveBaseUrl,
  );
  String? statusMsg;
  bool isOk = false;
  bool testing = false;

  await showModalBottomSheet<void>(
    context: context,
    isScrollControlled: true,
    showDragHandle: true,
    builder: (ctx) => StatefulBuilder(
      builder: (ctx, setSheetState) {
        return Padding(
          padding: EdgeInsets.fromLTRB(
            20,
            6,
            20,
            MediaQuery.of(ctx).viewInsets.bottom + 24,
          ),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Koneksi Server VPS / Laravel',
                style: TextStyle(fontSize: 19, fontWeight: FontWeight.w900),
              ),
              const SizedBox(height: 6),
              const Text(
                'Arahkan ke domain VPS Kampus ITH atau IP laptop lokal agar akun MySQL tersinkron penuh antara Web & Mobile.',
                style: TextStyle(
                  fontSize: 12.5,
                  color: SparkColors.slate500,
                  height: 1.4,
                ),
              ),
              const SizedBox(height: 16),
              TextField(
                controller: urlCtrl,
                keyboardType: TextInputType.url,
                decoration: const InputDecoration(
                  labelText: 'Alamat URL Server Web',
                  hintText: 'https://spark.ith.ac.id atau http://192.168.1.10:8000',
                  prefixIcon: Icon(Icons.language_rounded),
                ),
              ),
              if (statusMsg != null) ...[
                const SizedBox(height: 12),
                Container(
                  width: double.infinity,
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: isOk
                        ? SparkColors.emeraldSoft
                        : SparkColors.roseSoft,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Text(
                    statusMsg!,
                    style: TextStyle(
                      color: isOk ? SparkColors.emerald : SparkColors.rose,
                      fontWeight: FontWeight.w700,
                      fontSize: 12,
                    ),
                  ),
                ),
              ],
              const SizedBox(height: 16),
              Row(
                children: [
                  Expanded(
                    child: OutlinedButton.icon(
                      onPressed: testing
                          ? null
                          : () async {
                              setSheetState(() {
                                testing = true;
                                statusMsg = null;
                              });
                              try {
                                final info = await controller
                                    .testServerConnection(urlCtrl.text);
                                setSheetState(() {
                                  isOk = true;
                                  statusMsg =
                                      'Terhubung ke ${info['app'] ?? 'SPARK ITH'} (${info['version'] ?? 'OK'})';
                                });
                              } catch (e) {
                                setSheetState(() {
                                  isOk = false;
                                  statusMsg = '$e';
                                });
                              } finally {
                                setSheetState(() => testing = false);
                              }
                            },
                      icon: const Icon(Icons.wifi_tethering_rounded, size: 18),
                      label: Text(testing ? 'Mengecek...' : 'Tes Koneksi'),
                    ),
                  ),
                  const SizedBox(width: 10),
                  Expanded(
                    child: FilledButton.icon(
                      onPressed: () async {
                        await controller.setCustomServerUrl(urlCtrl.text);
                        if (ctx.mounted) {
                          Navigator.pop(ctx);
                          ScaffoldMessenger.of(ctx).showSnackBar(
                            SnackBar(
                              content: Text(
                                'Alamat server disimpan: ${controller.effectiveBaseUrl}',
                              ),
                              behavior: SnackBarBehavior.floating,
                            ),
                          );
                        }
                      },
                      icon: const Icon(Icons.save_outlined, size: 18),
                      label: const Text('Simpan URL'),
                    ),
                  ),
                ],
              ),
            ],
          ),
        );
      },
    ),
  );
}

Future<void> showEditProfileSheet(
  BuildContext context, {
  required SparkController controller,
}) async {
  final u = controller.user;
  if (u == null) return;

  final nameCtrl = TextEditingController(text: u.name);
  final emailCtrl = TextEditingController(text: u.email);
  final plateCtrl = TextEditingController(text: u.vehiclePlate ?? '');
  bool saving = false;
  String? err;

  await showModalBottomSheet<void>(
    context: context,
    isScrollControlled: true,
    showDragHandle: true,
    builder: (ctx) => StatefulBuilder(
      builder: (ctx, setSheetState) {
        return Padding(
          padding: EdgeInsets.fromLTRB(
            20,
            6,
            20,
            MediaQuery.of(ctx).viewInsets.bottom + 24,
          ),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Edit Profil & Identitas Kendaraan',
                style: TextStyle(fontSize: 19, fontWeight: FontWeight.w900),
              ),
              const SizedBox(height: 6),
              const Text(
                'Isi nomor plat kendaraanmu agar aplikasi otomatis mendeteksi slot parkirmu saat dipindai kamera OCR.',
                style: TextStyle(fontSize: 12.5, color: SparkColors.slate500),
              ),
              const SizedBox(height: 16),
              if (err != null) ...[
                Text(
                  err!,
                  style: const TextStyle(
                    color: SparkColors.rose,
                    fontWeight: FontWeight.w700,
                    fontSize: 12,
                  ),
                ),
                const SizedBox(height: 10),
              ],
              TextField(
                controller: nameCtrl,
                decoration: const InputDecoration(
                  labelText: 'Nama Lengkap',
                  prefixIcon: Icon(Icons.person_outline),
                ),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: emailCtrl,
                keyboardType: TextInputType.emailAddress,
                decoration: const InputDecoration(
                  labelText: 'Alamat Email',
                  prefixIcon: Icon(Icons.email_outlined),
                ),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: plateCtrl,
                textCapitalization: TextCapitalization.characters,
                decoration: const InputDecoration(
                  labelText: 'Nomor Plat Kendaraan',
                  hintText: 'Contoh: DB 3630 EN',
                  prefixIcon: Icon(Icons.directions_car_outlined),
                ),
              ),
              const SizedBox(height: 18),
              SizedBox(
                width: double.infinity,
                child: FilledButton(
                  onPressed: saving
                      ? null
                      : () async {
                          setSheetState(() {
                            saving = true;
                            err = null;
                          });
                          try {
                            final msg = await controller.updateProfile(
                              name: nameCtrl.text,
                              email: emailCtrl.text,
                              vehiclePlate: plateCtrl.text,
                            );
                            if (ctx.mounted) {
                              Navigator.pop(ctx);
                              ScaffoldMessenger.of(ctx).showSnackBar(
                                SnackBar(
                                  content: Text(msg),
                                  behavior: SnackBarBehavior.floating,
                                ),
                              );
                            }
                          } catch (e) {
                            setSheetState(() {
                              err = '$e';
                              saving = false;
                            });
                          }
                        },
                  child: Text(saving ? 'Menyimpan...' : 'Simpan Perubahan'),
                ),
              ),
            ],
          ),
        );
      },
    ),
  );
}
