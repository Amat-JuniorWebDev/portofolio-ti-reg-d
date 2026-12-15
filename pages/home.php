<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once ROOT_PATH . '/config/security.php';

$activePage = 'home';
$pageTitle = 'Beranda — Web Portofolio TI 1D Reg BJM';
$pageDescription = 'Pusat informasi kelas, jadwal kuliah mingguan, direktori mahasiswa, dan arsip dokumentasi angkatan 2026 di Banjarmasin.';
$pageCss = 'home.css';

$albumData = read_json_file('album.json');
$albumSlides = [];

if (!empty($albumData['items']) && is_array($albumData['items'])) {
    foreach (array_slice($albumData['items'], 0, 4) as $index => $item) {
        $file = basename((string) ($item['file'] ?? ''));
        if ($file === '') {
            continue;
        }
        $albumSlides[] = [
            'src' => asset_url('images/album/' . $file),
            'alt' => (string) ($item['alt'] ?? ('Dokumentasi kelas TI 1D Reg BJM ' . ($index + 1))),
        ];
    }
}

$totalSlides = count($albumSlides);
$activeSlide = $albumSlides[0] ?? [
    'src' => '',
    'alt' => 'Belum ada dokumentasi',
];
$prevSlide = $totalSlides > 0 ? $albumSlides[$totalSlides - 1] : $activeSlide;
$nextSlide = $totalSlides > 0 ? $albumSlides[1 % $totalSlides] : $activeSlide;
$albumSlidesJson = json_encode($albumSlides, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '[]';

$witaZone = new DateTimeZone('Asia/Makassar');
$nowWita = new DateTimeImmutable('now', $witaZone);
$hariMap = [
    1 => 'Senin',
    2 => 'Selasa',
    3 => 'Rabu',
    4 => 'Kamis',
    5 => 'Jumat',
    6 => 'Sabtu',
    7 => 'Minggu',
];
$bulanMap = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];
$hariIni = $hariMap[(int) $nowWita->format('N')] ?? 'Senin';
$tanggalWitaAwal = strtoupper(
    $hariIni . ' • ' . $nowWita->format('d') . ' ' . $bulanMap[(int) $nowWita->format('n')] . ' ' . $nowWita->format('Y') . ' • ' . $nowWita->format('H:i:s') . ' WITA'
);

$hariKey = strtolower($hariIni);
$jadwalData = read_json_file('jadwal.json');
$jadwalHariIni = [];

if (!empty($jadwalData[$hariKey]) && is_array($jadwalData[$hariKey])) {
    $jadwalHariIni = $jadwalData[$hariKey];
}

require_once ROOT_PATH . '/includes/head.php';
?>
<body class="min-h-[1024px] bg-background text-on-background font-body antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:rounded-full focus:bg-primary focus:text-surface focus:font-label focus:text-label-lg">
        Lewati ke isi utama
    </a>

    <?php require_once ROOT_PATH . '/includes/navbar.php'; ?>

    <main id="main-content">

        <!-- SECTION 2: ARCHITECTURAL HERO -->
        <section id="beranda" class="relative arch-grid-bg border-b border-grid-line overflow-hidden">
            <!-- Architectural Intersection Dots -->
            <span aria-hidden="true" class="hidden md:block absolute top-16 left-[128px] w-1.5 h-1.5 rounded-full bg-bright-blue"></span>
            <span aria-hidden="true" class="hidden md:block absolute top-[256px] left-[64px] w-1.5 h-1.5 rounded-full bg-bright-blue"></span>
            <span aria-hidden="true" class="hidden md:block absolute bottom-16 right-[128px] w-1.5 h-1.5 rounded-full bg-bright-blue"></span>

            <!-- Floating Blurred Tech & Database Icons -->
            <div aria-hidden="true" class="absolute inset-0 pointer-events-none select-none overflow-hidden">
                <!-- Python (Top Left) -->
                <div class="hidden md:block absolute top-[18%] left-[3%] floating-tech-icon text-bright-blue" style="animation-delay: 0s;">
                    <svg width="64" height="64" viewBox="0 0 64 64" fill="none">
                        <path d="M31.6 8C20.2 8 21 13 21 13V18.4H32V20H16.6C16.6 20 10 19.2 10 30.8C10 42.4 15.8 42 15.8 42H19.4V36.4C19.4 36.4 19.2 30.6 25.1 30.6H35.2C35.2 30.6 40.8 30.7 40.8 25.2V13.6C40.8 13.6 41.7 8 31.6 8ZM25.8 11.4C27 11.4 28 12.4 28 13.6C28 14.8 27 15.8 25.8 15.8C24.6 15.8 23.6 14.8 23.6 13.6C23.6 12.4 24.6 11.4 25.8 11.4Z" fill="currentColor"></path>
                        <path d="M32.4 56C43.8 56 43 51 43 51V45.6H32V44H47.4C47.4 44 54 44.8 54 33.2C54 21.6 48.2 22 48.2 22H44.6V27.6C44.6 27.6 44.8 33.4 38.9 33.4H28.8C28.8 33.4 23.2 33.3 23.2 38.8V50.4C23.2 50.4 22.3 56 32.4 56ZM38.2 52.6C37 52.6 36 51.6 36 50.4C36 49.2 37 48.2 38.2 48.2C39.4 48.2 40.4 49.2 40.4 50.4C40.4 51.6 39.4 52.6 38.2 52.6Z" fill="currentColor" fill-opacity="0.72"></path>
                    </svg>
                </div>
                <!-- SQL Database (Bottom Right) -->
                <div class="hidden md:block absolute bottom-[12%] right-[3%] floating-tech-icon text-primary" style="animation-delay: -2.2s;">
                    <svg width="62" height="62" viewBox="0 0 64 64" fill="none">
                        <ellipse cx="32" cy="15" rx="20" ry="7" stroke="currentColor" stroke-width="3.2" fill="currentColor" fill-opacity="0.16"></ellipse>
                        <path d="M12 15V31C12 34.9 21 38 32 38C43 38 52 34.9 52 31V15" stroke="currentColor" stroke-width="3.2"></path>
                        <path d="M12 31V47C12 50.9 21 54 32 54C43 54 52 50.9 52 47V31" stroke="currentColor" stroke-width="3.2"></path>
                        <path d="M12 23C12 26.9 21 30 32 30C43 30 52 26.9 52 23" stroke="currentColor" stroke-width="2.4" stroke-opacity="0.65"></path>
                    </svg>
                </div>
            </div>

            <div class="relative z-10 max-w-[1200px] mx-auto px-4 sm:px-6 pt-24 pb-12 lg:pt-36 lg:pb-20 grid grid-cols-1 lg:grid-cols-[1.22fr_1fr] items-center gap-8 lg:gap-12">
                <!-- Left Column (55%) -->
                <div class="flex flex-col items-start gap-5 lg:gap-6">
                    <h1 data-component-id="typography-display" data-component-type="typography" data-component-variant="display" data-design-text-token="display-lg" class="font-display text-[38px] leading-[1.12] sm:text-[48px] lg:text-display-lg text-on-background text-balance font-extrabold tracking-[-0.03em]">
                        <span class="block text-bright-blue anim-typing-cursor">TI 1D Reg BJM</span>
                        <span class="block mt-2">
                            <span data-i18n="hero_subtitle">Informatika</span> <span class="inline-block bg-secondary text-on-secondary px-3.5 py-1 rounded">UNISKA MAB</span>
                        </span>
                    </h1>

                    <p data-component-id="typography-body" data-component-type="typography" data-component-variant="body" data-design-text-token="body-md" data-i18n="hero_desc" class="font-body text-body-md text-on-surface-variant max-w-xl text-pretty">
                        Pusat informasi kelas, jadwal kuliah mingguan, direktori mahasiswa, dan arsip dokumentasi angkatan 2026 di Banjarmasin.
                    </p>

                    <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3.5 pt-1 w-full sm:w-auto">
                        <!-- COMPONENT: button-primary -->
                        <a href="<?= e(page_url('pages/jadwal.php')) ?>" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="group inline-flex items-center justify-center gap-2 sm:gap-2.5 min-h-[46px] sm:min-h-[48px] px-4 sm:pl-7 sm:pr-6 py-2.5 rounded-full bg-primary-hover hover:bg-primary text-surface font-label text-label-lg shadow-[0_10px_24px_-6px_rgba(11,100,191,0.42),inset_0_1px_0_rgba(255,255,255,0.28)] transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                            <span data-design-text-token="label-lg" data-i18n="cta_view_schedule">Lihat Jadwal</span>
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px] transition-transform duration-state-change ease-state-change group-hover:translate-x-0.5 group-hover:-translate-y-0.5">arrow_outward</span>
                        </a>

                        <!-- COMPONENT: button-secondary -->
                        <a href="<?= e(page_url('pages/profil.php')) ?>" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="group inline-flex items-center justify-between sm:justify-start gap-2 sm:gap-3 min-h-[46px] sm:min-h-[48px] pl-4 pr-1.5 sm:pl-6 sm:pr-2 py-2 rounded-full bg-surface hover:bg-surface-variant text-on-surface border border-outline shadow-[0_4px_14px_rgba(27,33,41,0.06)] font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                            <span data-design-text-token="label-lg" data-i18n="cta_class_profile">Profil Kelas</span>
                            <span aria-hidden="true" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-secondary text-on-secondary transition-transform duration-state-change ease-state-change group-hover:translate-x-0.5 shrink-0">
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Right Column (45%): Animated Lottie SVG Illustration -->
                <div class="relative flex items-center justify-center lg:justify-end">
                    <div class="w-full max-w-[520px] aspect-[16/10] flex items-center justify-center">
                        <img src="<?= e(asset_url('animations/komputer.svg')) ?>" alt="Ilustrasi animasi komputer interaktif kelas TI 1D Reg BJM" class="w-full h-full object-contain" data-stitch-original-src="d007d0455730251c===../../uploads/komputer-31e191.svg">
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3: CENTER-FOCUSED EDITORIAL COVERFLOW ALBUM -->
        <section id="album-kelas" class="relative w-full showcase-band-gradient py-8 lg:py-12 overflow-hidden">
            <div aria-hidden="true" class="absolute inset-0 pointer-events-none select-none overflow-hidden">
                <div class="hidden md:block absolute top-6 left-[3%] floating-tech-icon text-surface" style="animation-delay: -1.1s;">
                    <svg width="58" height="58" viewBox="0 0 64 64" fill="none">
                        <rect x="8" y="8" width="48" height="48" rx="12" stroke="currentColor" stroke-width="3.2" fill="currentColor" fill-opacity="0.14"></rect>
                        <path d="M25 22C22 22 21 23.5 21 26V29.5C21 31 19.5 32 18 32C19.5 32 21 33 21 34.5V38C21 40.5 22 42 25 42" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M39 22C42 22 43 23.5 43 26V29.5C43 31 44.5 32 46 32C44.5 32 43 33 43 34.5V38C43 40.5 42 42 39 42" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                        <circle cx="32" cy="32" r="2.8" fill="currentColor"></circle>
                    </svg>
                </div>
                <div class="hidden md:block absolute bottom-6 right-[3%] floating-tech-icon text-surface" style="animation-delay: -3.2s;">
                    <svg width="60" height="60" viewBox="0 0 64 64" fill="none">
                        <ellipse cx="32" cy="15" rx="20" ry="7" stroke="currentColor" stroke-width="3.2" fill="currentColor" fill-opacity="0.16"></ellipse>
                        <path d="M12 15V31C12 34.9 21 38 32 38C43 38 52 34.9 52 31V15" stroke="currentColor" stroke-width="3.2"></path>
                        <path d="M12 31V47C12 50.9 21 54 32 54C43 54 52 50.9 52 47V31" stroke="currentColor" stroke-width="3.2"></path>
                    </svg>
                </div>
            </div>

            <div class="relative z-10 max-w-[1200px] mx-auto px-4 sm:px-6">
                <div class="bg-surface rounded-xl p-4 sm:p-6 lg:p-8 flex flex-col gap-5 lg:gap-6">
                    <!-- Top Header Row -->
                    <div class="flex flex-wrap items-center justify-between gap-3 sm:gap-4">
                        <a href="<?= e(page_url('pages/album.php')) ?>" data-component-id="button-showcase" data-component-type="button" data-component-variant="primary" class="group inline-flex items-center gap-3 min-h-[44px] pl-5 sm:pl-6 pr-2 py-2 rounded-full bg-primary-hover hover:bg-primary text-surface font-label text-label-lg shadow-[0_8px_20px_-6px_rgba(11,100,191,0.38),inset_0_1px_0_rgba(255,255,255,0.24)] transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                            <span data-design-text-token="label-lg" data-i18n="album_open_btn">Buka Album Kelas</span>
                            <span aria-hidden="true" class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-secondary text-on-secondary transition-transform duration-state-change ease-state-change group-hover:translate-x-0.5">
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </span>
                        </a>

                        <div class="flex items-center gap-3">
                            <span data-design-text-token="mono-sm" data-i18n="album_archive_label" class="hidden sm:inline font-mono text-mono-sm text-text-muted uppercase tracking-wider">
                                ARSIP DOKUMENTASI • 2026
                            </span>
                            <span id="album-counter" data-design-text-token="mono-md" class="font-mono text-mono-md tabular-nums px-3 py-1 rounded-full bg-surface-variant border border-outline-variant text-on-surface">
                                <?= e('01 / ' . str_pad((string) $totalSlides, 2, '0', STR_PAD_LEFT)) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Center-Focused Coverflow Stage (Matches Reference Composition) -->
                    <div id="album-coverflow" data-slides="<?= e($albumSlidesJson) ?>" role="region" aria-label="Galeri coverflow dokumentasi kelas TI 1D Reg BJM" class="relative flex items-center justify-center py-3 sm:py-6 min-h-[240px] sm:min-h-[320px] lg:min-h-[380px] select-none">
                        <!-- Subtle Editorial Watermark Index Behind Stage -->
                        <span id="album-watermark" aria-hidden="true" class="hidden sm:block pointer-events-none absolute left-[18%] top-2 font-display text-[160px] leading-none font-extrabold text-outline-variant/45 select-none tracking-[-0.03em]">
                            01
                        </span>

                        <!-- Left Arrow (<) -->
                        <button type="button" id="album-prev-btn" onclick="rotateCoverflow(-1)" aria-label="Foto album sebelumnya" class="z-30 shrink-0 inline-flex items-center justify-center w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-surface/90 border border-outline hover:border-primary hover:bg-surface-variant text-on-surface shadow-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <span class="material-symbols-outlined text-[20px] sm:text-[22px]" aria-hidden="true">chevron_left</span>
                        </button>

                        <!-- 3-Card Coverflow Composition -->
                        <div class="relative flex-1 flex items-center justify-center mx-2">
                            <!-- Left Flanking Preview Card (Recessed behind center card) -->
                            <button type="button" onclick="rotateCoverflow(-1)" aria-label="Lihat foto sebelumnya" class="hidden md:block relative z-10 w-[260px] h-[196px] -mr-14 rounded-lg overflow-hidden border border-outline-variant bg-surface-variant opacity-75 hover:opacity-95 shadow-md transition-opacity duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <img id="coverflow-prev-img" src="<?= e($prevSlide['src']) ?>" alt="Pratinjau foto sebelumnya" class="w-full h-full object-cover">
                            </button>

                            <!-- Center Hero Active Card (Elevated Foreground) -->
                            <figure class="relative z-20 w-full max-w-[560px] h-[210px] sm:h-[280px] lg:h-[330px] rounded-xl overflow-hidden border border-outline-variant bg-surface-variant shadow-[0_24px_60px_rgba(27,33,41,0.18)]">
                                <img id="coverflow-active-img" src="<?= e($activeSlide['src']) ?>" alt="<?= e($activeSlide['alt']) ?>" class="w-full h-full object-cover transition-opacity duration-surface-enter ease-surface-enter">
                            </figure>

                            <!-- Right Flanking Preview Card (Recessed behind center card) -->
                            <button type="button" onclick="rotateCoverflow(1)" aria-label="Lihat foto berikutnya" class="hidden md:block relative z-10 w-[260px] h-[196px] -ml-14 rounded-lg overflow-hidden border border-outline-variant bg-surface-variant opacity-75 hover:opacity-95 shadow-md transition-opacity duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <img id="coverflow-next-img" src="<?= e($nextSlide['src']) ?>" alt="Pratinjau foto berikutnya" class="w-full h-full object-cover">
                            </button>
                        </div>

                        <!-- Right Arrow (>) -->
                        <button type="button" id="album-next-btn" onclick="rotateCoverflow(1)" aria-label="Foto album berikutnya" class="z-30 shrink-0 inline-flex items-center justify-center w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-surface/90 border border-outline hover:border-primary hover:bg-surface-variant text-on-surface shadow-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <span class="material-symbols-outlined text-[20px] sm:text-[22px]" aria-hidden="true">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 4: PREVIEW JADWAL HARI INI -->
        <section id="jadwal-hari-ini" class="relative overflow-hidden arch-grid-bg border-b border-grid-line py-12 lg:py-20">
            <span aria-hidden="true" class="hidden md:block absolute top-12 left-[64px] w-1.5 h-1.5 rounded-full bg-bright-blue"></span>
            <span aria-hidden="true" class="hidden md:block absolute bottom-12 right-[64px] w-1.5 h-1.5 rounded-full bg-bright-blue"></span>

            <!-- Floating Blurred Tech & Database Background Icons -->
            <div aria-hidden="true" class="absolute inset-0 pointer-events-none select-none overflow-hidden">
                <!-- SQL Database Cylinder (Top Left) -->
                <svg viewBox="0 0 64 64" fill="none" class="floating-tech-icon w-16 h-16 top-[12%] left-[4%] text-primary" style="animation-delay: -1.4s;">
                    <ellipse cx="32" cy="14" rx="20" ry="7" stroke="currentColor" stroke-width="2.5"></ellipse>
                    <path d="M12 14v36c0 3.866 8.954 7 20 7s20-3.134 20-7V14" stroke="currentColor" stroke-width="2.5"></path>
                    <path d="M12 26c0 3.866 8.954 7 20 7s20-3.134 20-7M12 38c0 3.866 8.954 7 20 7s20-3.134 20-7" stroke="currentColor" stroke-width="2"></path>
                    <text x="32" y="51" text-anchor="middle" fill="currentColor" font-family="monospace" font-size="9" font-weight="700">SQL</text>
                </svg>
                <!-- Curly Braces / JSON (Bottom Left) -->
                <svg viewBox="0 0 64 64" fill="none" class="floating-tech-icon w-14 h-14 bottom-[10%] left-[8%] text-on-surface-variant" style="animation-delay: -4.2s;">
                    <path d="M22 14c-4.5 0-6 2.5-6 6.5v6c0 3-1.5 5-4.5 5.5 3 .5 4.5 2.5 4.5 5.5v6c0 4 1.5 6.5 6 6.5M42 14c4.5 0 6 2.5 6 6.5v6c0 3 1.5 5 4.5 5.5-3 .5-4.5 2.5-4.5 5.5v6c0 4-1.5 6.5-6 6.5" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <!-- PHP / Code Tag (Top Right) -->
                <svg viewBox="0 0 64 64" fill="none" class="floating-tech-icon w-16 h-16 top-[16%] right-[4%] text-bright-blue" style="animation-delay: -2.8s;">
                    <rect x="8" y="14" width="48" height="36" rx="8" stroke="currentColor" stroke-width="2.25"></rect>
                    <text x="32" y="36" text-anchor="middle" fill="currentColor" font-family="monospace" font-size="14" font-weight="800">&lt;?php</text>
                </svg>
                <!-- Relational Schema (Bottom Right) -->
                <svg viewBox="0 0 64 64" fill="none" class="floating-tech-icon w-14 h-14 bottom-[14%] right-[7%] text-primary" style="animation-delay: -5.6s;">
                    <rect x="8" y="10" width="20" height="16" rx="3" stroke="currentColor" stroke-width="2.25"></rect>
                    <rect x="36" y="38" width="20" height="16" rx="3" stroke="currentColor" stroke-width="2.25"></rect>
                    <path d="M28 18h12v20" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path>
                    <circle cx="40" cy="18" r="2.5" fill="currentColor"></circle>
                </svg>
            </div>

            <div class="relative z-10 max-w-[1200px] mx-auto px-4 sm:px-6 flex flex-col gap-6 lg:gap-8">
                <!-- Section Header -->
                <div class="flex flex-wrap items-center justify-between gap-3 sm:gap-4">
                    <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                        <h2 data-component-id="typography-headline" data-component-type="typography" data-component-variant="headline" data-design-text-token="headline-lg" data-i18n="schedule_heading" class="font-headline text-[26px] sm:text-[32px] leading-[1.2] tracking-[-0.02em] font-bold text-on-background">
                            Jadwal Hari Ini
                        </h2>
                        <span class="inline-flex items-center gap-2 font-mono text-[11px] sm:text-mono-sm tabular-nums px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-surface border border-outline-variant text-on-surface-variant font-semibold">
                            <span aria-hidden="true" class="w-2 h-2 rounded-full bg-primary anim-pulse-live shrink-0"></span>
                            <span id="wita-realtime-clock" data-design-text-token="mono-sm"><?= e($tanggalWitaAwal) ?></span>
                        </span>
                    </div>

                    <a href="<?= e(page_url('pages/jadwal.php')) ?>" class="inline-flex items-center gap-1.5 font-label text-label-lg font-semibold text-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <span data-design-text-token="label-lg" data-i18n="schedule_full_link">Lihat Jadwal Lengkap</span>
                        <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>

                <!-- Schedule Cards (Dinamis dari data/jadwal.json) -->
                <div class="flex flex-col gap-4">
                    <?php if (!empty($jadwalHariIni)): ?>
                        <?php foreach ($jadwalHariIni as $item): ?>
                            <?php
                            $waktuTampil = trim((string) ($item['waktu'] ?? '-'));
                            if ($waktuTampil !== '-' && stripos($waktuTampil, 'WITA') === false) {
                                $waktuTampil .= ' WITA';
                            }

                            $detailParts = array_filter([
                                trim((string) ($item['dosen'] ?? '')),
                                trim((string) ($item['ruangan'] ?? '')),
                                trim((string) ($item['badge'] ?? '')),
                            ], static fn (string $v): bool => $v !== '');
                            ?>
                            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="anim-stack-card bg-surface border-2 border-primary rounded-lg p-5 sm:p-gutter-lg flex flex-wrap md:flex-nowrap items-center justify-between gap-4 md:gap-6">
                                <div class="w-full md:w-auto flex items-center justify-between md:justify-start gap-3 shrink-0">
                                    <span data-design-text-token="mono-md" class="font-mono text-mono-md tabular-nums px-3.5 py-1.5 rounded-full bg-primary-soft text-primary font-semibold">
                                        <?= e($waktuTampil) ?>
                                    </span>
                                    <span data-design-text-token="label-sm" data-i18n="schedule_today_badge" class="font-label text-label-sm font-bold px-3 py-1 rounded-full bg-secondary text-on-secondary">
                                        Hari Ini
                                    </span>
                                </div>

                                <div class="flex-1 min-w-[240px]">
                                    <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-on-surface">
                                        <?= e((string) ($item['matkul'] ?? 'Mata Kuliah')) ?>
                                    </h3>
                                    <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant mt-0.5">
                                        <?= e(implode(' • ', $detailParts)) ?>
                                    </p>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <article class="bg-surface border border-outline-variant rounded-lg p-5 sm:p-gutter-lg flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <h3 data-design-text-token="title-lg" data-i18n="schedule_empty_title" class="font-title text-title-lg text-on-surface">
                                    Tidak Ada Perkuliahan Hari Ini
                                </h3>
                                <p data-design-text-token="body-md" data-i18n="schedule_empty_desc" class="font-body text-body-md text-on-surface-variant mt-0.5">
                                    Cek jadwal mata kuliah mingguan lengkap untuk hari berikutnya.
                                </p>
                            </div>
                            <a href="<?= e(page_url('pages/jadwal.php')) ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary-soft text-primary-hover font-label text-label-sm font-bold hover:bg-primary hover:text-surface transition-colors duration-state-change ease-state-change">
                                <span data-i18n="schedule_open_btn">Buka Jadwal</span>
                                <span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                        </article>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- SECTION 5: PROFIL SINGKAT & NILAI KELAS -->
        <section id="profil" class="relative overflow-hidden bg-background py-12 lg:py-20">
            <!-- Floating Blurred Tech & Database Background Icons -->
            <div aria-hidden="true" class="absolute inset-0 pointer-events-none select-none overflow-hidden">
                <!-- HTML / Code Brackets (Top Left) -->
                <svg viewBox="0 0 64 64" fill="none" class="floating-tech-icon w-16 h-16 top-[10%] left-[3%] text-primary" style="animation-delay: -0.9s;">
                    <path d="M22 18L10 32l12 14M42 18l12 14-12 14M36 14l-8 36" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <!-- Python / Script Badge (Bottom Left) -->
                <svg viewBox="0 0 64 64" fill="none" class="floating-tech-icon w-14 h-14 bottom-[12%] left-[5%] text-bright-blue" style="animation-delay: -3.5s;">
                    <rect x="10" y="14" width="44" height="36" rx="8" stroke="currentColor" stroke-width="2.25"></rect>
                    <text x="32" y="37" text-anchor="middle" fill="currentColor" font-family="monospace" font-size="14" font-weight="800">.PY</text>
                </svg>
                <!-- Database Cylinder (Top Right) -->
                <svg viewBox="0 0 64 64" fill="none" class="floating-tech-icon w-16 h-16 top-[12%] right-[4%] text-on-surface-variant" style="animation-delay: -2.1s;">
                    <ellipse cx="32" cy="14" rx="20" ry="7" stroke="currentColor" stroke-width="2.5"></ellipse>
                    <path d="M12 14v36c0 3.866 8.954 7 20 7s20-3.134 20-7V14" stroke="currentColor" stroke-width="2.5"></path>
                    <path d="M12 27c0 3.866 8.954 7 20 7s20-3.134 20-7M12 39c0 3.866 8.954 7 20 7s20-3.134 20-7" stroke="currentColor" stroke-width="2"></path>
                </svg>
                <!-- Terminal Prompt >_ (Bottom Right) -->
                <svg viewBox="0 0 64 64" fill="none" class="floating-tech-icon w-14 h-14 bottom-[10%] right-[5%] text-primary" style="animation-delay: -4.9s;">
                    <rect x="8" y="12" width="48" height="40" rx="8" stroke="currentColor" stroke-width="2.25"></rect>
                    <path d="M18 26l10 8-10 8M32 42h14" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>

            <div class="relative z-10 max-w-[1200px] mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-2 items-center gap-8 lg:gap-12">
                <!-- Left: 16:9 Candid Group Photo -->
                <figure class="flex flex-col gap-3">
                    <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface-variant aspect-video">
                        <img src="<?= e(asset_url('images/hero/profil-1.jpg')) ?>" alt="Foto kebersamaan mahasiswa kelas TI 1D Reg BJM di kampus UNISKA MAB Banjarmasin" loading="lazy" class="w-full h-full object-cover">
                    </div>
                    <figcaption data-design-text-token="label-sm" class="font-label text-label-sm text-text-muted px-1">
                        Dokumentasi Kelas TI 1D Reg BJM — UNISKA MAB Banjarmasin
                    </figcaption>
                </figure>

                <!-- Right: Overview & Value Tags -->
                <div class="flex flex-col gap-5">
                    <h2 data-design-text-token="headline-lg" data-i18n="about_heading" class="font-headline text-headline-lg text-on-background text-balance">
                        Tentang Kelas TI 1D Reg BJM
                    </h2>

                    <p data-design-text-token="body-md" data-i18n="about_p1" class="font-body text-body-md text-on-surface-variant text-pretty">
                        TI 1D Reguler Banjarmasin merupakan kelas mahasiswa Program Studi Teknik Informatika angkatan 2026 di Universitas Islam Kalimantan Muhammad Arsyad Al Banjari (UNISKA MAB). Kami membangun lingkungan belajar yang saling mendukung dari ruang kuliah hingga praktik laboratorium.
                    </p>

                    <p data-design-text-token="body-md" data-i18n="about_p2" class="font-body text-body-md text-on-surface-variant text-pretty">
                        Melalui portal portofolio ini, seluruh jadwal mata kuliah WITA, materi referensi, direktori anggota, serta arsip kegiatan terdokumentasi rapi agar koordinasi kelas selalu cepat dan terarah.
                    </p>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span data-design-text-token="label-sm" data-i18n="tag_collaborative" class="font-label text-label-sm font-semibold px-4 py-1.5 rounded-full bg-surface border border-outline-variant text-on-surface">
                                Kolaboratif
                            </span>
                            <span data-design-text-token="label-sm" data-i18n="tag_structured" class="font-label text-label-sm font-semibold px-4 py-1.5 rounded-full bg-surface border border-outline-variant text-on-surface">
                                Terstruktur
                            </span>
                            <span data-design-text-token="label-sm" data-i18n="tag_practice" class="font-label text-label-sm font-semibold px-4 py-1.5 rounded-full bg-surface border border-outline-variant text-on-surface">
                                Berbasis Praktik
                            </span>
                        </div>

                        <a href="<?= e(page_url('pages/profil.php')) ?>" data-component-id="button-showcase" data-component-type="button" data-component-variant="primary" class="group inline-flex items-center gap-3 min-h-[44px] pl-5 pr-1.5 py-1.5 rounded-full bg-primary-hover hover:bg-primary text-surface shadow-[0_8px_20px_-6px_rgba(11,100,191,0.38),inset_0_1px_0_rgba(255,255,255,0.24)] font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                            <span data-design-text-token="label-lg" data-i18n="see_profile_btn">Lihat Profil</span>
                            <span aria-hidden="true" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-secondary text-on-secondary transition-transform duration-state-change ease-state-change group-hover:translate-x-0.5">
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 6: EDITORIAL ARCHITECTURAL PORTAL BAND -->
        <section id="portal" class="relative overflow-hidden bg-background pb-12 lg:pb-20">
            <div class="relative z-10 max-w-[1200px] mx-auto px-4 sm:px-6">
                <div class="portal-editorial-card bg-[#0b1220] relative overflow-hidden rounded-2xl border border-white/10 p-5 sm:p-8 md:p-12 shadow-[0_28px_70px_-20px_rgba(11,18,32,0.45)]">
                    <!-- Hairline Top Highlight -->
                    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/25 to-transparent"></div>

                    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-[1.25fr_1fr] items-center gap-6 lg:gap-10">
                        <!-- Left: Editorial Copy & Bespoke Actions -->
                        <div class="flex flex-col items-start gap-4 sm:gap-5">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/[0.06] border border-white/10">
                                <span aria-hidden="true" class="w-1.5 h-1.5 rounded-full bg-secondary anim-pulse-live-yellow"></span>
                                <span class="font-mono text-[10px] sm:text-[11px] tracking-[0.12em] sm:tracking-[0.14em] uppercase text-slate-300">
                                    PORTAL AKADEMIK • TI 1D REG BJM
                                </span>
                            </div>

                            <div class="flex flex-col gap-2.5 sm:gap-3 max-w-xl">
                                <h2 data-design-text-token="headline-lg" data-i18n="portal_heading" class="font-headline text-[24px] sm:text-[30px] md:text-[36px] leading-[1.15] tracking-[-0.025em] font-bold text-white text-balance">
                                    Akses Portal &amp; Koordinasi Kelas
                                </h2>
                                <p data-design-text-token="body-md" data-i18n="portal_desc" class="font-body text-[14px] sm:text-body-md text-slate-300/90 text-pretty">
                                    Tautan SIA UNISKA, E-Learning UNISKA, Instagram kelas, dan saluran channel resmi kelas.
                                </p>
                            </div>

                            <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3.5 pt-1 w-full sm:w-auto">
                                <a href="<?= e(page_url('pages/portal.php')) ?>" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="group inline-flex items-center justify-between sm:justify-start gap-2 sm:gap-3 min-h-[44px] sm:min-h-[46px] pl-4 pr-1.5 sm:pl-6 sm:pr-2 py-1.5 rounded-full bg-secondary hover:bg-secondary-hover text-on-secondary font-label text-[13px] sm:text-label-lg font-bold shadow-[0_10px_28px_-8px_rgba(238,245,76,0.45)] transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-[#0b1220]">
                                    <span data-design-text-token="label-lg" data-i18n="portal_open_btn" class="truncate">Buka Portal</span>
                                    <span aria-hidden="true" class="inline-flex items-center justify-center w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#0b1220] text-white transition-transform duration-state-change ease-state-change group-hover:translate-x-0.5 shrink-0">
                                        <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_forward</span>
                                    </span>
                                </a>

                                <a href="<?= e(page_url('pages/kontak.php')) ?>" class="inline-flex items-center justify-center gap-1.5 sm:gap-2 min-h-[44px] sm:min-h-[46px] px-3 sm:px-6 py-2 rounded-full bg-white/[0.06] hover:bg-white/[0.12] border border-white/15 text-white font-label text-[13px] sm:text-label-lg font-semibold backdrop-blur-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 focus-visible:ring-offset-2 focus-visible:ring-offset-[#0b1220]">
                                    <span data-design-text-token="label-lg" data-i18n="portal_contact_btn" class="truncate">Hubungi Kami</span>
                                    <span aria-hidden="true" class="material-symbols-outlined text-[16px] sm:text-[18px] text-slate-300 shrink-0">arrow_outward</span>
                                </a>
                            </div>
                        </div>

                        <!-- Right: Structured 2x2 Architectural Quick Index -->
                        <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                            <a href="<?= e(page_url('pages/portal.php')) ?>" class="anim-stack-card group flex flex-col justify-between gap-3 sm:gap-4 p-3.5 sm:p-4 rounded-xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 hover:border-white/25 transition-all duration-state-change ease-state-change">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-[11px] text-slate-400">01</span>
                                    <span class="material-symbols-outlined text-[17px] sm:text-[18px] text-secondary transition-transform duration-state-change group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true">arrow_outward</span>
                                </div>
                                <div>
                                    <p class="font-headline text-[14px] sm:text-[15px] font-semibold text-white">SIA UNISKA</p>
                                    <p class="font-mono text-[10px] sm:text-[11px] text-slate-400 mt-0.5">Akademik UNISKA</p>
                                </div>
                            </a>

                            <a href="<?= e(page_url('pages/portal.php')) ?>" class="anim-stack-card group flex flex-col justify-between gap-3 sm:gap-4 p-3.5 sm:p-4 rounded-xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 hover:border-white/25 transition-all duration-state-change ease-state-change">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-[11px] text-slate-400">02</span>
                                    <span class="material-symbols-outlined text-[17px] sm:text-[18px] text-secondary transition-transform duration-state-change group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true">arrow_outward</span>
                                </div>
                                <div>
                                    <p class="font-headline text-[14px] sm:text-[15px] font-semibold text-white">E-Learning UNISKA</p>
                                    <p class="font-mono text-[10px] sm:text-[11px] text-slate-400 mt-0.5">Materi & Tugas</p>
                                </div>
                            </a>

                            <a href="<?= e(page_url('pages/portal.php')) ?>" class="anim-stack-card group flex flex-col justify-between gap-3 sm:gap-4 p-3.5 sm:p-4 rounded-xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 hover:border-white/25 transition-all duration-state-change ease-state-change">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-[11px] text-slate-400">03</span>
                                    <span class="material-symbols-outlined text-[17px] sm:text-[18px] text-secondary transition-transform duration-state-change group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true">arrow_outward</span>
                                </div>
                                <div>
                                    <p class="font-headline text-[14px] sm:text-[15px] font-semibold text-white">Instagram Kelas</p>
                                    <p class="font-mono text-[10px] sm:text-[11px] text-slate-400 mt-0.5">@tiregd.id</p>
                                </div>
                            </a>

                            <a href="<?= e(page_url('pages/kontak.php')) ?>" class="anim-stack-card group flex flex-col justify-between gap-3 sm:gap-4 p-3.5 sm:p-4 rounded-xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 hover:border-white/25 transition-all duration-state-change ease-state-change">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-[11px] text-slate-400">04</span>
                                    <span class="material-symbols-outlined text-[17px] sm:text-[18px] text-secondary transition-transform duration-state-change group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true">arrow_outward</span>
                                </div>
                                <div>
                                    <p class="font-headline text-[14px] sm:text-[15px] font-semibold text-white">Channel Kelas</p>
                                    <p class="font-mono text-[10px] sm:text-[11px] text-slate-400 mt-0.5">Info & Pengumuman</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php require_once ROOT_PATH . '/includes/footer.php'; ?>

    <script src="<?= e(asset_url('js/home.js')) ?>?v=3"></script>
</body>
</html>