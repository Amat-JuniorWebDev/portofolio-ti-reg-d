<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once ROOT_PATH . '/config/security.php';
require_once ROOT_PATH . '/controller/jadwal-controller.php';

require_once ROOT_PATH . '/includes/head.php';
?>
<body class="min-h-[1024px] bg-background text-on-background font-body antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:rounded-full focus:bg-primary focus:text-surface focus:font-label focus:text-label-lg" data-i18n="skip_main">
        Lewati ke isi utama
    </a>

    <?php require_once ROOT_PATH . '/includes/navbar.php'; ?>

    <main id="main-content" class="relative arch-grid-bg overflow-hidden">
        <!-- Architectural 8px Intersection Dots (#1085F5) -->
        <span aria-hidden="true" class="hidden md:block absolute top-28 left-16 w-2 h-2 rounded-full bg-bright-blue"></span>
        <span aria-hidden="true" class="hidden md:block absolute top-28 right-16 w-2 h-2 rounded-full bg-bright-blue"></span>
        <span aria-hidden="true" class="hidden md:block absolute bottom-16 left-16 w-2 h-2 rounded-full bg-bright-blue"></span>
        <span aria-hidden="true" class="hidden md:block absolute bottom-16 right-16 w-2 h-2 rounded-full bg-bright-blue"></span>

        <!-- Subtle Floating Blurred Tech & Database Icons -->
        <div aria-hidden="true" class="absolute inset-0 pointer-events-none select-none overflow-hidden">
            <!-- SQL Database Cylinder (Top Right) -->
            <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-16 h-16 top-[14%] right-[3%] text-primary" style="animation-delay: -1.2s;">
                <ellipse cx="32" cy="14" rx="20" ry="7" stroke="currentColor" stroke-width="2.75"></ellipse>
                <path d="M12 14v36c0 3.866 8.954 7 20 7s20-3.134 20-7V14" stroke="currentColor" stroke-width="2.75"></path>
                <path d="M12 27c0 3.866 8.954 7 20 7s20-3.134 20-7M12 39c0 3.866 8.954 7 20 7s20-3.134 20-7" stroke="currentColor" stroke-width="2.2"></path>
            </svg>
            <!-- Code Brackets (Middle Left) -->
            <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-14 h-14 top-[42%] left-[2.5%] text-bright-blue" style="animation-delay: -2.8s;">
                <path d="M22 14c-4.5 0-6 2.5-6 6.5v6c0 3-1.5 5-4.5 5.5 3 .5 4.5 2.5 4.5 5.5v6c0 4 1.5 6.5 6 6.5M42 14c4.5 0 6 2.5 6 6.5v6c0 3 1.5 5 4.5 5.5-3 .5-4.5 2.5-4.5 5.5v6c0 4-1.5 6.5-6 6.5" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <!-- Relational Schema (Bottom Right) -->
            <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-14 h-14 bottom-[16%] right-[4%] text-primary" style="animation-delay: -4.4s;">
                <rect x="8" y="10" width="20" height="16" rx="3" stroke="currentColor" stroke-width="2.25"></rect>
                <rect x="36" y="38" width="20" height="16" rx="3" stroke="currentColor" stroke-width="2.25"></rect>
                <path d="M28 18h12v20" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path>
                <circle cx="40" cy="18" r="2.5" fill="currentColor"></circle>
            </svg>
        </div>

        <!-- SECTION 1: UTILITY HEADER & DAY FILTER PILL BAR -->
        <section id="jadwal-header" class="relative z-10 max-w-[1160px] mx-auto px-4 sm:px-6 pt-24 pb-6 lg:pt-32 lg:pb-8 flex flex-col gap-5 sm:gap-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 sm:gap-6">
                <div class="flex flex-col gap-2">
                    <h1 data-design-text-token="display-lg" class="font-display text-display-lg text-[44px] max-sm:text-[32px] text-on-background" data-i18n="jadwal_heading">
                        Jadwal Kuliah
                    </h1>
                    <p data-design-text-token="body-md" class="font-body text-body-md max-sm:text-body-md-mobile text-on-surface-variant" data-i18n="jadwal_subtitle">
                        Semester Ganjil 2026/2027 • TI 1D Reg BJM
                    </p>
                </div>

                <span class="self-start sm:self-auto inline-flex items-center gap-2 bg-secondary text-on-secondary font-label font-bold text-label-sm max-sm:text-[11px] tabular-nums rounded-full px-3.5 py-1.5 sm:px-4 sm:py-2 max-w-full">
                    <span class="w-2 h-2 rounded-full bg-primary shrink-0 jadwal-pulse-dot" aria-hidden="true"></span>
                    <span id="wita-realtime-clock" class="leading-snug"><?= e($tanggalWitaAwal) ?></span>
                </span>
            </div>

            <!-- 2. DAY FILTER PILL BAR -->
            <div role="tablist" aria-label="Filter Hari Perkuliahan" class="flex flex-nowrap sm:flex-wrap items-center gap-2 overflow-x-auto no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0 pb-1 sm:pb-0">
                <button type="button" role="tab" aria-selected="false" data-day-filter="semua" onclick="filterDay('semua')" class="day-filter-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-surface border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary-hover font-label text-label-sm font-semibold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" data-i18n="day_all">
                    Semua
                </button>
                <?php foreach ($jadwalPerHari as $day): ?>
                    <button
                        type="button"
                        role="tab"
                        aria-selected="<?= $day['is_visible'] ? 'true' : 'false' ?>"
                        data-day-filter="<?= e($day['key']) ?>"
                        onclick="filterDay('<?= e($day['key']) ?>')"
                        class="<?= $day['is_visible']
                            ? 'day-filter-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-secondary text-on-secondary font-label text-label-sm font-bold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary'
                            : 'day-filter-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-surface border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary-hover font-label text-label-sm font-semibold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary' ?>"
                    >
                        <?= e($day['label']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- SECTION 3: SCHEDULE LIST (HIGH-SCANNABILITY CARDS FROM jadwal.json) -->
        <section aria-label="Daftar Jadwal Kuliah" class="relative z-10 max-w-[1160px] mx-auto px-4 sm:px-6 pb-28 sm:pb-20 flex flex-col gap-8 sm:gap-10">

            <?php foreach ($jadwalPerHari as $day): ?>
                <div class="schedule-day-group <?= $day['is_visible'] ? 'flex' : 'hidden' ?> flex-col gap-4" data-day="<?= e($day['key']) ?>" data-has-items="<?= $day['has_items'] ? 'true' : 'false' ?>">
                    <div class="flex items-center gap-3">
                        <h2 class="font-headline text-[22px] leading-snug tracking-tight font-bold text-on-background" data-i18n="day_<?= e($day['key']) ?>">
                            <?= e($day['label']) ?>
                        </h2>
                        <?php if ($day['is_today']): ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary text-on-secondary font-label text-label-sm font-bold" data-i18n="jadwal_today_badge">
                                Hari Ini
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if ($day['has_items']): ?>
                        <div class="flex flex-col gap-3.5">
                            <?php foreach ($day['items'] as $item): ?>
                                <article class="jadwal-card-stack bg-surface rounded-md border border-outline-variant <?= $day['is_today'] ? 'border-l-4 border-l-primary' : '' ?> p-4 sm:p-5 flex flex-col md:flex-row md:items-center gap-4 md:gap-6">
                                    <!-- Left Column (fixed 175px) -->
                                    <div class="w-full md:w-[175px] shrink-0 flex flex-row md:flex-col items-center md:items-start justify-between md:justify-center gap-1.5">
                                        <span class="inline-flex items-center px-2.5 sm:px-3 py-1 rounded-full bg-primary-soft text-primary-hover font-label text-label-sm max-sm:text-[12px] font-bold tabular-nums whitespace-nowrap">
                                            <?= e($item['waktu']) ?>
                                        </span>
                                        <?php if ($item['meta_left'] !== ''): ?>
                                            <span class="font-label text-label-sm max-sm:text-[12px] text-text-muted tabular-nums" data-meta-raw="<?= e($item['meta_left']) ?>">
                                                <?= e($item['meta_left']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Center Column -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-title text-title-lg max-sm:text-title-lg-mobile text-on-surface">
                                            <?= e($item['matkul']) ?>
                                        </h3>
                                        <?php if ($item['sub_text'] !== ''): ?>
                                            <p class="font-mono text-mono-sm max-sm:text-[11px] max-sm:leading-relaxed text-text-muted mt-1">
                                                <?= e($item['sub_text']) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Right Column -->
                                    <div class="w-full md:w-[270px] shrink-0 flex flex-col gap-1.5 pt-3 border-t border-outline-variant md:pt-0 md:border-t-0 md:border-l md:pl-6">
                                        <div class="flex items-center gap-2 text-on-surface-variant font-body text-label-sm">
                                            <span class="material-symbols-outlined text-[18px] text-primary shrink-0" aria-hidden="true">person</span>
                                            <span><?= e($item['dosen']) ?></span>
                                        </div>
                                        <div class="flex items-center gap-2 text-on-surface-variant font-body text-label-sm">
                                            <span class="material-symbols-outlined text-[18px] text-primary shrink-0" aria-hidden="true">location_on</span>
                                            <span><?= e($item['ruangan']) ?></span>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <!-- 4. CLEAN EMPTY STATE (FOR HOLIDAY / EMPTY DAY) -->
            <aside id="jadwal-empty-state" aria-label="Tampilan Hari Libur atau Tanpa Jadwal" class="<?= $defaultHasItems ? 'hidden' : 'flex' ?> bg-surface border border-dashed border-outline rounded-md p-5 sm:p-7 flex-col items-start gap-4 mt-2">
                <div class="flex flex-col gap-1.5">
                    <h3 class="font-title text-title-lg max-sm:text-title-lg-mobile text-on-surface font-bold" data-i18n="jadwal_empty_title">
                        Tidak ada jadwal kuliah hari ini
                    </h3>
                    <p class="font-body text-body-md max-sm:text-body-md-mobile text-on-surface-variant max-w-prose" data-i18n="jadwal_empty_desc">
                        Hari ini bebas perkuliahan tatap muka. Gunakan waktu untuk praktikum atau persiapan tugas.
                    </p>
                </div>

                <button type="button" onclick="filterDay('senin')" class="w-full sm:w-auto inline-flex items-center justify-center px-5 sm:px-6 py-2.5 sm:py-3 rounded-full bg-primary-hover hover:bg-primary text-surface font-label text-label-lg max-sm:text-[14px] font-bold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2" data-i18n="jadwal_empty_btn">
                    Lihat Jadwal Senin
                </button>
            </aside>

        </section>

    </main>

    <?php require_once ROOT_PATH . '/includes/footer.php'; ?>

    <script src="<?= e(asset_url('js/jadwal.js')) ?>?v=5"></script>
</body>
</html>