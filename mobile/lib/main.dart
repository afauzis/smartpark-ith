import 'package:firebase_core/firebase_core.dart';
import 'package:flutter/material.dart';
import 'screens/admin_command_views.dart';
import 'screens/auth_and_server_sheets.dart';
import 'screens/public_and_user_views.dart';
import 'services/spark_controller.dart';
import 'theme/spark_theme.dart';
import 'widgets/spark_widgets.dart';

export 'models/spark_models.dart' show asMap, asInt, asDouble;

const firebaseOptions = FirebaseOptions(
  apiKey: 'AIzaSyAVhAhvBvqthnuA6Wxk2pbdHUPkcisRJXs',
  appId: '1:171661763721:web:b284dfba58231906581258',
  messagingSenderId: '171661763721',
  projectId: 'smartpark-ith',
  authDomain: 'smartpark-ith.firebaseapp.com',
  databaseURL: 'https://smartpark-ith-default-rtdb.firebaseio.com',
  storageBucket: 'smartpark-ith.firebasestorage.app',
);

Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();
  try {
    if (Firebase.apps.isEmpty) {
      await Firebase.initializeApp(options: firebaseOptions);
    }
  } catch (_) {}

  final controller = SparkController();
  await controller.initialize();
  runApp(SmartParkApp(controller: controller));
}

class SmartParkApp extends StatelessWidget {
  final SparkController controller;

  const SmartParkApp({super.key, required this.controller});

  @override
  Widget build(BuildContext context) {
    return ListenableBuilder(
      listenable: controller,
      builder: (context, _) {
        return MaterialApp(
          debugShowCheckedModeBanner: false,
          title: 'SPARK ITH',
          theme: SparkTheme.light(),
          darkTheme: SparkTheme.dark(),
          themeMode: controller.darkMode ? ThemeMode.dark : ThemeMode.light,
          home: SparkShellPage(controller: controller),
        );
      },
    );
  }
}

class SparkShellPage extends StatefulWidget {
  final SparkController controller;

  const SparkShellPage({super.key, required this.controller});

  @override
  State<SparkShellPage> createState() => _SparkShellPageState();
}

class _SparkShellPageState extends State<SparkShellPage> {
  int selectedIndex = 0;

  @override
  Widget build(BuildContext context) {
    return ListenableBuilder(
      listenable: widget.controller,
      builder: (context, _) {
        final ctrl = widget.controller;
        final isAdmin = ctrl.isAdmin;
        final isLoggedIn = ctrl.isLoggedIn;
        final isDark = Theme.of(context).brightness == Brightness.dark;

        final pages = isAdmin
            ? <Widget>[
                HomeOverviewTab(
                  controller: ctrl,
                  onOpenSlotsTab: () => setState(() => selectedIndex = 1),
                  onOpenAdminGateTab: () => setState(() => selectedIndex = 2),
                ),
                AdminTelemetryAndSearchTab(controller: ctrl),
                AdminGateAndQueueTab(controller: ctrl),
                ProfileAndSettingsTab(controller: ctrl),
              ]
            : isLoggedIn
            ? <Widget>[
                HomeOverviewTab(controller: ctrl),
                SlotsListTab(controller: ctrl),
                UserHistoryTab(controller: ctrl),
                ProfileAndSettingsTab(controller: ctrl),
              ]
            : <Widget>[
                PublicWelcomeTab(controller: ctrl),
                ProfileAndSettingsTab(controller: ctrl),
              ];

        final destinations = isAdmin
            ? const <NavigationDestination>[
                NavigationDestination(
                  icon: Icon(Icons.space_dashboard_outlined),
                  selectedIcon: Icon(Icons.space_dashboard_rounded),
                  label: 'Ringkasan',
                ),
                NavigationDestination(
                  icon: Icon(Icons.sensors_outlined),
                  selectedIcon: Icon(Icons.sensors_rounded),
                  label: 'Telemetri',
                ),
                NavigationDestination(
                  icon: Icon(Icons.tune_outlined),
                  selectedIcon: Icon(Icons.tune_rounded),
                  label: 'Gerbang & AI',
                ),
                NavigationDestination(
                  icon: Icon(Icons.admin_panel_settings_outlined),
                  selectedIcon: Icon(Icons.admin_panel_settings_rounded),
                  label: 'Akun',
                ),
              ]
            : isLoggedIn
            ? const <NavigationDestination>[
                NavigationDestination(
                  icon: Icon(Icons.space_dashboard_outlined),
                  selectedIcon: Icon(Icons.space_dashboard_rounded),
                  label: 'Beranda',
                ),
                NavigationDestination(
                  icon: Icon(Icons.local_parking_outlined),
                  selectedIcon: Icon(Icons.local_parking_rounded),
                  label: 'Slot Parkir',
                ),
                NavigationDestination(
                  icon: Icon(Icons.history_outlined),
                  selectedIcon: Icon(Icons.history_rounded),
                  label: 'Riwayat',
                ),
                NavigationDestination(
                  icon: Icon(Icons.person_outline_rounded),
                  selectedIcon: Icon(Icons.person_rounded),
                  label: 'Profil',
                ),
              ]
            : const <NavigationDestination>[
                NavigationDestination(
                  icon: Icon(Icons.home_outlined),
                  selectedIcon: Icon(Icons.home_rounded),
                  label: 'Beranda',
                ),
                NavigationDestination(
                  icon: Icon(Icons.person_outline_rounded),
                  selectedIcon: Icon(Icons.person_rounded),
                  label: 'Akun',
                ),
              ];

        final safeIndex = selectedIndex.clamp(0, pages.length - 1);

        return Scaffold(
          appBar: AppBar(
            titleSpacing: 16,
            bottom: PreferredSize(
              preferredSize: const Size.fromHeight(1),
              child: Divider(
                height: 1,
                color: isDark ? SparkColors.slate800 : SparkColors.slate200,
              ),
            ),
            title: Row(
              children: [
                const BrandLogo(size: 36),
                const SizedBox(width: 10),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        const Text(
                          'SPARK ITH',
                          style: TextStyle(
                            fontWeight: FontWeight.w900,
                            fontSize: 16,
                            letterSpacing: -0.3,
                          ),
                        ),
                        const SizedBox(width: 7),
                        if (isAdmin)
                          const StatusPill(
                            label: 'ADMIN',
                            foreground: SparkColors.orange,
                            background: SparkColors.orangeSoft,
                          ),
                      ],
                    ),
                    const Text(
                      'SMART PARKING KAMPUS',
                      style: TextStyle(
                        fontWeight: FontWeight.w800,
                        fontSize: 8.5,
                        letterSpacing: 1.3,
                        color: SparkColors.orange,
                      ),
                    ),
                  ],
                ),
              ],
            ),
            actions: [
              IconButton(
                tooltip: ctrl.darkMode ? 'Mode Terang' : 'Mode Gelap',
                onPressed: ctrl.toggleDarkMode,
                icon: Icon(
                  ctrl.darkMode
                      ? Icons.light_mode_outlined
                      : Icons.dark_mode_outlined,
                ),
              ),
              if (!isLoggedIn)
                Padding(
                  padding: const EdgeInsets.only(right: 12),
                  child: FilledButton.tonalIcon(
                    style: FilledButton.styleFrom(
                      minimumSize: const Size(0, 36),
                      padding: const EdgeInsets.symmetric(
                        horizontal: 12,
                        vertical: 8,
                      ),
                    ),
                    onPressed: () =>
                        showAuthModalSheet(context, controller: ctrl),
                    icon: const Icon(Icons.login_rounded, size: 16),
                    label: const Text(
                      'Masuk',
                      style: TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.w800,
                      ),
                    ),
                  ),
                )
              else
                IconButton(
                  tooltip: ctrl.user?.name ?? 'Akun',
                  onPressed: () =>
                      setState(() => selectedIndex = pages.length - 1),
                  icon: CircleAvatar(
                    radius: 15,
                    backgroundColor: isAdmin
                        ? SparkColors.orangeSoft
                        : SparkColors.emeraldSoft,
                    child: Text(
                      (ctrl.user?.name ?? 'U')[0].toUpperCase(),
                      style: TextStyle(
                        fontWeight: FontWeight.w900,
                        fontSize: 13,
                        color: isAdmin
                            ? SparkColors.orange
                            : SparkColors.emerald,
                      ),
                    ),
                  ),
                ),
              const SizedBox(width: 4),
            ],
          ),
          bottomNavigationBar: NavigationBar(
            height: 70,
            selectedIndex: safeIndex,
            onDestinationSelected: (idx) => setState(() => selectedIndex = idx),
            destinations: destinations,
          ),
          body: IndexedStack(index: safeIndex, children: pages),
        );
      },
    );
  }
}
