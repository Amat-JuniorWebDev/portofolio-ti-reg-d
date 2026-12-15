<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once ROOT_PATH . '/config/security.php';
require_once ROOT_PATH . '/controller/album-controller.php';

require_once ROOT_PATH . '/includes/head.php';
?>
<body class="min-h-[1024px] bg-background text-on-background font-body antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:rounded-full focus:bg-primary-hover focus:text-surface focus:font-label focus:text-label-lg" data-i18n="skip_main">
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
            <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-16 h-16 top-[12%] right-[3%] text-primary" style="animation-delay: -1.4s;">
                <ellipse cx="32" cy="14" rx="20" ry="7" stroke="currentColor" stroke-width="2.75"></ellipse>
                <path d="M12 14v36c0 3.866 8.954 7 20 7s20-3.134 20-7V14" stroke="currentColor" stroke-width="2.75"></path>
                <path d="M12 27c0 3.866 8.954 7 20 7s20-3.134 20-7M12 39c0 3.866 8.954 7 20 7s20-3.134 20-7" stroke="currentColor" stroke-width="2.2"></path>
            </svg>
            <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-14 h-14 top-[46%] left-[2.5%] text-bright-blue" style="animation-delay: -2.9s;">
                <path d="M22 14c-4.5 0-6 2.5-6 6.5v6c0 3-1.5 5-4.5 5.5 3 .5 4.5 2.5 4.5 5.5v6c0 4 1.5 6.5 6 6.5M42 14c4.5 0 6 2.5 6 6.5v6c0 3 1.5 5 4.5 5.5-3 .5-4.5 2.5-4.5 5.5v6c0 4-1.5 6.5-6 6.5" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-14 h-14 bottom-[14%] right-[3.5%] text-primary" style="animation-delay: -4.6s;">
                <rect x="8" y="10" width="20" height="16" rx="3" stroke="currentColor" stroke-width="2.25"></rect>
                <rect x="36" y="38" width="20" height="16" rx="3" stroke="currentColor" stroke-width="2.25"></rect>
                <path d="M28 18h12v20" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path>
                <circle cx="40" cy="18" r="2.5" fill="currentColor"></circle>
            </svg>
        </div>

        <!-- 1. HEADER & CATEGORY FILTER PILLS -->
        <section id="album-header" class="relative z-10 max-w-[1160px] mx-auto px-4 sm:px-6 pt-24 pb-6 lg:pt-32 lg:pb-8 flex flex-col gap-5 sm:gap-6">
            <div class="flex flex-col gap-1.5 sm:gap-2">
                <h1 data-design-text-token="display-lg" class="font-display text-display-lg-mobile md:text-display-lg md:text-[44px] text-on-background" data-i18n="album_heading">
                    Album Dokumentasi
                </h1>
                <p data-design-text-token="body-md" class="font-body text-body-md-mobile sm:text-body-md text-on-surface-variant" data-i18n="album_subtitle">
                    Arsip visual perkuliahan, praktikum, dan kebersamaan kelas TI 1D Reg BJM.
                </p>
            </div>

            <!-- Horizontal Capsule Filter Pills -->
            <div role="tablist" aria-label="Filter Kategori Dokumentasi" class="flex flex-nowrap sm:flex-wrap items-center gap-2 overflow-x-auto no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0 pb-1 sm:pb-0">
                <button type="button" role="tab" aria-selected="true" data-cat-filter="semua" onclick="filterAlbum('semua')" class="album-filter-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-secondary text-on-secondary font-label text-label-sm font-bold sm:font-bold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" data-i18n="album_cat_all">
                    Semua
                </button>
                <button type="button" role="tab" aria-selected="false" data-cat-filter="kuliah" onclick="filterAlbum('kuliah')" class="album-filter-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-surface border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary-hover font-label text-label-sm font-semibold sm:font-semibold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" data-i18n="album_cat_kuliah">
                    Kuliah
                </button>
                <button type="button" role="tab" aria-selected="false" data-cat-filter="kebersamaan" onclick="filterAlbum('kebersamaan')" class="album-filter-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-surface border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary-hover font-label text-label-sm font-semibold sm:font-semibold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" data-i18n="album_cat_kebersamaan">
                    Kebersamaan
                </button>
                <button type="button" role="tab" aria-selected="false" data-cat-filter="acara" onclick="filterAlbum('acara')" class="album-filter-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-surface border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary-hover font-label text-label-sm font-semibold sm:font-semibold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" data-i18n="album_cat_acara">
                    Acara Kampus
                </button>
            </div>
        </section>

        <!-- 2. EDITORIAL CURATED PHOTOGRAPHY GALLERY + INTERACTIVE COVERFLOW STAGE -->
        <section aria-label="Galeri Foto Dokumentasi" class="relative z-10 max-w-[1160px] mx-auto px-4 sm:px-6 pb-28 sm:pb-20 flex flex-col gap-8 sm:gap-10">

            <!-- INTERACTIVE 3-CARD COVERFLOW STAGE -->
            <div class="bg-surface rounded-xl border border-outline-variant p-4 sm:p-7 flex flex-col gap-4 sm:gap-5">
                <div class="flex items-center justify-between gap-2.5 sm:gap-4">
                    <span class="font-mono text-[10px] sm:text-mono-sm sm:font-semibold uppercase tracking-wider text-primary-hover px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-primary-soft truncate" data-i18n="album_stage_badge">
                        GALERI GESER • SOROTAN INTERAKTIF
                    </span>
                    <span id="coverflow-counter" class="shrink-0 font-mono text-[12px] sm:text-mono-md tabular-nums px-2.5 py-1 sm:px-3 rounded-full bg-surface-variant border border-outline-variant text-on-surface">
                        <?= e($initialCounter) ?>
                    </span>
                </div>

                <div id="coverflow-stage" role="region" aria-label="Galeri coverflow dokumentasi kelas TI 1D Reg BJM" class="relative flex items-center justify-center py-1 sm:py-4 min-h-[240px] sm:min-h-[320px] md:min-h-[360px] select-none">
                    <!-- Subtle Editorial Watermark Index Behind Stage -->
                    <span id="coverflow-watermark" aria-hidden="true" class="pointer-events-none absolute left-3 sm:left-[18%] top-0 font-display text-[96px] sm:text-[160px] leading-none font-extrabold text-outline-variant/45 select-none">
                        01
                    </span>

                    <!-- Left Arrow (<) -->
                    <button type="button" onclick="rotateCoverflow(-1)" aria-label="Foto album sebelumnya" class="album-nav-btn absolute left-2.5 md:static z-30 shrink-0 inline-flex items-center justify-center w-9 h-9 md:w-11 md:h-11 rounded-full bg-surface/90 md:bg-surface backdrop-blur-md md:backdrop-blur-none border border-outline hover:border-primary hover:bg-surface-variant text-on-surface shadow-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <span class="material-symbols-outlined text-[20px] md:text-[22px]" aria-hidden="true">chevron_left</span>
                    </button>

                    <!-- 3-Card Coverflow Composition -->
                    <div class="relative flex-1 flex items-center justify-center mx-0 md:mx-2">
                        <!-- Left Flanking Preview Card -->
                        <button type="button" onclick="rotateCoverflow(-1)" aria-label="Lihat foto sebelumnya" class="album-card-flank album-card-flank-prev hidden md:block relative z-10 w-[250px] h-[190px] -mr-14 rounded-lg overflow-hidden border border-outline-variant bg-surface-variant opacity-75 hover:opacity-95 shadow-md transition-opacity duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <img id="coverflow-prev-img" src="<?= e($prevPhoto['src']) ?>" alt="Pratinjau foto sebelumnya" class="w-full h-full object-cover">
                        </button>

                        <!-- Center Hero Active Card -->
                        <button type="button" onclick="openCoverflowLightbox()" aria-label="Perbesar foto aktif di lightbox" class="album-card-hero relative z-20 w-full max-w-[540px] h-[230px] sm:h-[300px] md:h-[320px] rounded-xl overflow-hidden border border-outline-variant bg-surface-variant shadow-[0_18px_44px_rgba(27,33,41,0.14)] md:shadow-[0_24px_60px_rgba(27,33,41,0.16)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <img id="coverflow-active-img" src="<?= e($activePhoto['src']) ?>" alt="<?= e($activePhoto['alt']) ?>" class="w-full h-full object-cover transition-opacity duration-surface-enter ease-surface-enter">
                        </button>

                        <!-- Right Flanking Preview Card -->
                        <button type="button" onclick="rotateCoverflow(1)" aria-label="Lihat foto berikutnya" class="album-card-flank album-card-flank-next hidden md:block relative z-10 w-[250px] h-[190px] -ml-14 rounded-lg overflow-hidden border border-outline-variant bg-surface-variant opacity-75 hover:opacity-95 shadow-md transition-opacity duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <img id="coverflow-next-img" src="<?= e($nextPhoto['src']) ?>" alt="Pratinjau foto berikutnya" class="w-full h-full object-cover">
                        </button>
                    </div>

                    <!-- Right Arrow (>) -->
                    <button type="button" onclick="rotateCoverflow(1)" aria-label="Foto album berikutnya" class="album-nav-btn absolute right-2.5 md:static z-30 shrink-0 inline-flex items-center justify-center w-9 h-9 md:w-11 md:h-11 rounded-full bg-surface/90 md:bg-surface backdrop-blur-md md:backdrop-blur-none border border-outline hover:border-primary hover:bg-surface-variant text-on-surface shadow-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <span class="material-symbols-outlined text-[20px] md:text-[22px]" aria-hidden="true">chevron_right</span>
                    </button>
                </div>

                <!-- Action Button (Tanpa Keterangan Foto) -->
                <div class="flex flex-col items-center text-center">
                    <button type="button" onclick="openCoverflowLightbox()" class="w-full sm:w-auto justify-center inline-flex items-center gap-2 px-4 py-2.5 sm:py-2 rounded-full bg-primary-soft hover:bg-primary text-primary-hover hover:text-surface font-label text-label-sm font-bold sm:font-bold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">zoom_in</span>
                        <span data-i18n="album_zoom_btn">Perbesar Foto</span>
                    </button>
                </div>
            </div>

        </section>

    </main>

    <!-- 3. MODAL LIGHTBOX -->
    <div id="album-lightbox" role="dialog" aria-modal="true" aria-label="Pratinjau Foto Dokumentasi" hidden class="fixed inset-0 z-50 lightbox-scrim flex flex-col items-center justify-center p-4 sm:p-6">
        <!-- Close Button -->
        <button type="button" onclick="closeLightbox()" aria-label="Tutup pratinjau" class="fixed top-4 right-4 sm:top-6 sm:right-6 z-20 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-surface text-on-surface hover:bg-secondary hover:text-on-secondary inline-flex items-center justify-center shadow-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
            <span class="material-symbols-outlined text-[20px] sm:text-[22px]" aria-hidden="true">close</span>
        </button>

        <div class="w-full max-w-[980px] flex items-center justify-center gap-3 sm:gap-4">
            <!-- Previous Button -->
            <button type="button" onclick="stepLightbox(-1)" aria-label="Foto sebelumnya" class="fixed bottom-6 left-6 sm:static z-20 w-11 h-11 rounded-full bg-surface text-on-surface hover:bg-secondary hover:text-on-secondary inline-flex items-center justify-center shrink-0 shadow-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">arrow_back</span>
            </button>

            <!-- Centered Crisp Photo -->
            <figure class="flex flex-col items-center max-w-full">
                <img id="lightbox-img" src="<?= e($activePhoto['src']) ?>" alt="<?= e($activePhoto['alt']) ?>" class="max-h-[72vh] sm:max-h-[819px] w-auto rounded-md object-contain shadow-2xl" data-stitch-vh="max-h-[819px]===max-h-[80vh]">
            </figure>

            <!-- Next Button -->
            <button type="button" onclick="stepLightbox(1)" aria-label="Foto berikutnya" class="fixed bottom-6 right-6 sm:static z-20 w-11 h-11 rounded-full bg-surface text-on-surface hover:bg-secondary hover:text-on-secondary inline-flex items-center justify-center shrink-0 shadow-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">arrow_forward</span>
            </button>
        </div>
    </div>

    <?php require_once ROOT_PATH . '/includes/footer.php'; ?>

    <script>
        window.ALBUM_PHOTOS = <?= json_encode($albumPhotos, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="<?= e(asset_url('js/album.js')) ?>?v=7"></script>
</body>
</html>