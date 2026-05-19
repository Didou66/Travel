import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'package:voyageur/core/localization/app_localizations.dart';
import 'package:voyageur/core/localization/locale_provider.dart';
import 'package:voyageur/core/router/app_router.dart';
import 'package:voyageur/core/theme/app_theme.dart';
import 'package:voyageur/core/theme/theme_provider.dart';

class VoyageurApp extends ConsumerWidget {
  const VoyageurApp({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final router = ref.watch(routerProvider);
    final locale = ref.watch(localeProvider);
    final themeMode = ref.watch(themeModeProvider);

    return MaterialApp.router(
      title: 'Voyageur',
      debugShowCheckedModeBanner: false,
      theme: AppTheme.light,
      darkTheme: AppTheme.dark,
      themeMode: themeMode,
      locale: locale,
      supportedLocales: AppLocalizations.supportedLocales,
      localizationsDelegates: const [
        GlobalMaterialLocalizations.delegate,
        GlobalWidgetsLocalizations.delegate,
        GlobalCupertinoLocalizations.delegate,
      ],
      localeResolutionCallback: AppLocalizations.localeResolution,
      routerConfig: router,
    );
  }
}
