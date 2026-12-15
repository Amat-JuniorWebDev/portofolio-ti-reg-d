<?php
/** @var string|null $activePage */
$activePage = $activePage ?? '';

$navItems = [
    'home' => ['label' => 'Beranda', 'i18n' => 'nav_home', 'icon' => 'home', 'path' => 'pages/home.php'],
    'profil' => ['label' => 'Profil', 'i18n' => 'nav_profile', 'icon' => 'group', 'path' => 'pages/profil.php'],
    'jadwal' => ['label' => 'Jadwal', 'i18n' => 'nav_schedule', 'icon' => 'calendar_today', 'path' => 'pages/jadwal.php'],
    'album' => ['label' => 'Album', 'i18n' => 'nav_album', 'icon' => 'photo_library', 'path' => 'pages/album.php'],
    'portal' => ['label' => 'Portal', 'i18n' => 'nav_portal', 'icon' => 'apps', 'path' => 'pages/portal.php'],
    'kontak' => ['label' => 'Kontak', 'i18n' => 'nav_contact', 'icon' => 'mail', 'path' => 'pages/contact.php'],
];
?>
<?php if ($activePage === 'opening'): ?>
    <!-- Top Minimal Header Bar (No Full Nav) -->
    <header class="relative z-10 w-full max-w-[1280px] mx-auto px-4 pt-5 md:px-8 md:pt-8 flex items-center justify-between gap-2 md:gap-4">
        <a href="<?= e(page_url('pages/home.php')) ?>" class="inline-flex items-center gap-1.5 md:gap-2.5 px-2.5 py-1.5 md:px-3.5 md:py-2 rounded-full bg-primary-hover text-surface font-headline font-bold text-[12px] md:text-label-lg tracking-tight whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
            <span class="inline-flex items-center gap-1.5" aria-hidden="true">
                <!-- Logo UNISKA -->
                <img src="<?= e(asset_url('images/brand/logo-kampus.png')) ?>" alt="" width="24" height="24" class="h-5 w-auto md:h-6 object-contain shrink-0">
                <!-- Logo Kelas TI 1D -->
                <img src="<?= e(asset_url('images/brand/logo-kelas.png')) ?>" alt="" width="36" height="36" class="h-7 w-auto md:h-9 -my-1.5 object-contain shrink-0">
            </span>
            <!-- Garis Pembatas -->
            <span aria-hidden="true" class="w-px h-3.5 md:h-5 bg-surface/40"></span>
            <span data-design-text-token="label-lg">TI 1D Reg BJM</span>
        </a>

        <!-- Right Utility Controls: Language (ID/EN) + Theme (Light/Dark) + Schedule Shortcut -->
        <div class="flex items-center gap-1.5 md:gap-2 shrink-0">
            <!-- Language Switcher (ID / EN) -->
            <div role="group" aria-label="Pilih Bahasa" class="inline-flex items-center p-0.5 md:p-1 rounded-full bg-surface-variant border border-outline-variant">
                <button type="button" id="lang-btn-id" onclick="setLanguage('id')" aria-pressed="true" class="px-2 py-1 md:px-2.5 md:py-1.5 rounded-full bg-primary-hover text-surface font-mono text-[11px] md:text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">ID</button>
                <button type="button" id="lang-btn-en" onclick="setLanguage('en')" aria-pressed="false" class="px-2 py-1 md:px-2.5 md:py-1.5 rounded-full text-on-surface-variant hover:text-on-surface font-mono text-[11px] md:text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">EN</button>
            </div>

            <!-- Theme Switcher (Light / Dark) -->
            <button type="button" id="theme-toggle-btn" onclick="toggleTheme()" aria-label="Ubah ke mode gelap" title="Ubah Tema Gelap / Terang" class="inline-flex items-center justify-center w-9 h-9 md:w-11 md:h-11 rounded-full bg-surface-variant border border-outline-variant text-on-surface hover:border-primary transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                <span id="theme-toggle-icon" class="material-symbols-outlined text-[18px] md:text-[20px]" aria-hidden="true">dark_mode</span>
            </button>

            <!-- Quick Shortcut to Jadwal -->
            <a href="<?= e(page_url('pages/jadwal.php')) ?>" aria-label="Pintasan Jadwal Kuliah" title="Jadwal Kuliah" class="inline-flex items-center justify-center w-9 h-9 md:w-11 md:h-11 rounded-full bg-secondary border-2 md:border-[3px] border-bright-blue text-on-secondary hover:bg-secondary-hover transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                <span class="material-symbols-outlined text-[18px] md:text-[20px]" aria-hidden="true">schedule</span>
            </a>
        </div>
    </header>
<?php else: ?>
    <!-- SECTION 1: FLOATING PILL LIQUID GLASS NAVBAR -->
    <header class="fixed top-3 lg:top-4 left-0 right-0 z-40 w-full px-3 sm:px-6 pointer-events-none">
        <div class="max-w-[1160px] mx-auto px-2.5 py-1.5 lg:px-3 lg:py-2 rounded-full navbar-liquid-glass pointer-events-auto flex items-center justify-between lg:grid lg:grid-cols-[1fr_auto_1fr] gap-2 lg:gap-4">
            <!-- Brand Badge (Left) -->
            <a href="<?= e(page_url('pages/home.php')) ?>" class="lg:justify-self-start inline-flex items-center gap-1.5 lg:gap-2.5 px-2.5 py-1.5 lg:px-3.5 lg:py-2 rounded-full bg-primary-hover text-surface font-headline font-bold text-[12px] lg:text-label-lg tracking-tight whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                <span class="inline-flex items-center gap-1 lg:gap-1.5" aria-hidden="true">
                    <img src="<?= e(asset_url('images/brand/logo-kampus.png')) ?>" alt="" width="24" height="24" class="h-5 lg:h-6 w-auto object-contain shrink-0">
                    <img src="<?= e(asset_url('images/brand/logo-kelas.png')) ?>" alt="" width="36" height="36" class="h-7 lg:h-9 -my-1.5 w-auto object-contain shrink-0">
                </span>
                <span aria-hidden="true" class="w-px h-4 lg:h-5 bg-surface/40"></span>
                <span data-design-text-token="label-lg">TI 1D Reg BJM</span>
            </a>

            <!-- Desktop Navigation Links (Hidden on Mobile) -->
            <nav aria-label="Navigasi Utama" class="hidden lg:block justify-self-center">
                <ul class="flex items-center gap-1">
                    <?php foreach ($navItems as $key => $item): ?>
                        <?php $isActive = $activePage === $key; ?>
                        <li>
                            <a href="<?= e(page_url($item['path'])) ?>"<?= $isActive ? ' aria-current="page"' : '' ?> class="<?= $isActive ? 'inline-flex items-center px-3.5 py-2 rounded-full bg-secondary text-on-secondary font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary' : 'inline-flex items-center px-3.5 py-2 rounded-full text-on-surface-variant hover:text-primary-hover hover:bg-primary-soft font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary' ?>">
                                <span data-design-text-token="label-lg" data-i18n="<?= e($item['i18n']) ?>"><?= e($item['label']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <!-- Right Utility Controls -->
            <div class="lg:justify-self-end flex items-center gap-1.5 lg:gap-2 shrink-0">
                <div role="group" aria-label="Pilih Bahasa" class="inline-flex items-center p-0.5 lg:p-1 rounded-full bg-surface-variant border border-outline-variant">
                    <button type="button" id="lang-btn-id" onclick="setLanguage('id')" aria-pressed="true" class="px-2 py-1 lg:px-2.5 lg:py-1.5 rounded-full bg-primary-hover text-surface font-mono text-[11px] lg:text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">ID</button>
                    <button type="button" id="lang-btn-en" onclick="setLanguage('en')" aria-pressed="false" class="px-2 py-1 lg:px-2.5 lg:py-1.5 rounded-full text-on-surface-variant hover:text-on-surface font-mono text-[11px] lg:text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">EN</button>
                </div>

                <button type="button" id="theme-toggle-btn" onclick="toggleTheme()" aria-label="Ubah ke mode gelap" title="Ubah Tema Gelap / Terang" class="inline-flex items-center justify-center w-9 h-9 lg:w-11 lg:h-11 rounded-full bg-surface-variant border border-outline-variant text-on-surface hover:border-primary transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <span id="theme-toggle-icon" class="material-symbols-outlined text-[18px] lg:text-[20px]" aria-hidden="true">dark_mode</span>
                </button>

                <a href="<?= e(page_url('pages/jadwal.php')) ?>" aria-label="Pintasan Jadwal Kuliah" title="Jadwal Kuliah" class="inline-flex items-center justify-center w-9 h-9 lg:w-11 lg:h-11 rounded-full bg-secondary border-2 lg:border-[3px] border-bright-blue text-on-secondary hover:bg-secondary-hover transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <span class="material-symbols-outlined text-[18px] lg:text-[20px]" aria-hidden="true">schedule</span>
                </a>
            </div>
        </div>
    </header>

    <!-- MOBILE FLOATING BOTTOM NAVBAR (Matches Mobile Reference) -->
    <nav aria-label="Navigasi Mobile" class="lg:hidden fixed bottom-3 left-3 right-3 z-40 pointer-events-none">
        <ul class="max-w-[460px] mx-auto grid grid-cols-6 items-center gap-0.5 p-1.5 rounded-full navbar-liquid-glass pointer-events-auto shadow-[0_12px_32px_rgba(27,33,41,0.14)]">
            <?php foreach ($navItems as $key => $item): ?>
                <?php $isActive = $activePage === $key; ?>
                <li>
                    <a href="<?= e(page_url($item['path'])) ?>"<?= $isActive ? ' aria-current="page"' : '' ?> class="<?= $isActive ? 'flex flex-col items-center justify-center gap-0.5 py-1.5 px-1 rounded-full bg-secondary text-on-secondary font-label font-bold transition-colors duration-state-change' : 'flex flex-col items-center justify-center gap-0.5 py-1.5 px-1 rounded-full text-on-surface-variant hover:text-primary-hover font-label transition-colors duration-state-change' ?>">
                        <span class="material-symbols-outlined text-[19px] leading-none" aria-hidden="true"><?= e($item['icon']) ?></span>
                        <span data-i18n="<?= e($item['i18n']) ?>" class="text-[10px] leading-tight tracking-tight truncate"><?= e($item['label']) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
<?php endif; ?>