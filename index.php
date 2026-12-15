<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/config/security.php';

$activePage = 'opening';
$pageTitle = 'Opening / Entry — TI 1D Reg BJM';
$pageDescription = 'Jadwal kuliah, direktori mahasiswa, album dokumentasi, dan portal akademik dalam satu ruang.';
$pageCss = 'opening.css';

require_once ROOT_PATH . '/includes/head.php';
?>
<body class="min-h-[100dvh] bg-background text-on-background font-body antialiased is-preloading">
    <?php require_once ROOT_PATH . '/includes/preloader.php'; ?>

    <div class="relative min-h-[100dvh] flex flex-col justify-between arch-grid-bg overflow-hidden">
        <!-- Architectural 6px Intersection Dots (#158BF5) -->
        <span aria-hidden="true" class="block absolute top-[11%] left-[12.5%] md:top-16 md:left-[128px] w-1.5 h-1.5 rounded-full bg-bright-blue"></span>
        <span aria-hidden="true" class="block absolute top-[11%] right-[12.5%] md:top-16 md:right-[128px] w-1.5 h-1.5 rounded-full bg-bright-blue"></span>
        <span aria-hidden="true" class="block absolute top-[48.5%] left-[6.5%] md:top-1/2 md:left-[192px] w-1.5 h-1.5 rounded-full bg-bright-blue"></span>
        <span aria-hidden="true" class="hidden md:block absolute top-1/2 right-[192px] w-1.5 h-1.5 rounded-full bg-bright-blue"></span>
        <span aria-hidden="true" class="hidden md:block absolute bottom-24 left-[128px] w-1.5 h-1.5 rounded-full bg-bright-blue"></span>
        <span aria-hidden="true" class="block absolute bottom-[19.5%] right-[13%] md:bottom-24 md:right-[128px] w-1.5 h-1.5 rounded-full bg-bright-blue"></span>

        <!-- Floating Blurred Programming Language & Database Icons (Architectural Perimeter) -->
        <div aria-hidden="true" class="absolute inset-0 pointer-events-none select-none overflow-hidden">
            <!-- 1. Python (Top Left) -->
            <div class="block absolute top-[14%] left-[4%] md:top-[18%] md:left-[7%] floating-tech-icon text-bright-blue" style="animation-delay: 0s;">
                <svg width="72" height="72" viewBox="0 0 64 64" fill="none">
                    <path d="M31.6 8C20.2 8 21 13 21 13V18.4H32V20H16.6C16.6 20 10 19.2 10 30.8C10 42.4 15.8 42 15.8 42H19.4V36.4C19.4 36.4 19.2 30.6 25.1 30.6H35.2C35.2 30.6 40.8 30.7 40.8 25.2V13.6C40.8 13.6 41.7 8 31.6 8ZM25.8 11.4C27 11.4 28 12.4 28 13.6C28 14.8 27 15.8 25.8 15.8C24.6 15.8 23.6 14.8 23.6 13.6C23.6 12.4 24.6 11.4 25.8 11.4Z" fill="currentColor"></path>
                    <path d="M32.4 56C43.8 56 43 51 43 51V45.6H32V44H47.4C47.4 44 54 44.8 54 33.2C54 21.6 48.2 22 48.2 22H44.6V27.6C44.6 27.6 44.8 33.4 38.9 33.4H28.8C28.8 33.4 23.2 33.3 23.2 38.8V50.4C23.2 50.4 22.3 56 32.4 56ZM38.2 52.6C37 52.6 36 51.6 36 50.4C36 49.2 37 48.2 38.2 48.2C39.4 48.2 40.4 49.2 40.4 50.4C40.4 51.6 39.4 52.6 38.2 52.6Z" fill="currentColor" fill-opacity="0.72"></path>
                </svg>
            </div>

            <!-- 2. Database / SQL Cylinder (Top Right) -->
            <div class="block absolute top-[15%] right-[4%] md:top-[19%] md:right-[8%] floating-tech-icon text-primary" style="animation-delay: -1.8s;">
                <svg width="70" height="70" viewBox="0 0 64 64" fill="none">
                    <ellipse cx="32" cy="15" rx="20" ry="7" stroke="currentColor" stroke-width="3.2" fill="currentColor" fill-opacity="0.16"></ellipse>
                    <path d="M12 15V31C12 34.9 21 38 32 38C43 38 52 34.9 52 31V15" stroke="currentColor" stroke-width="3.2"></path>
                    <path d="M12 31V47C12 50.9 21 54 32 54C43 54 52 50.9 52 47V31" stroke="currentColor" stroke-width="3.2"></path>
                    <path d="M12 23C12 26.9 21 30 32 30C43 30 52 26.9 52 23" stroke="currentColor" stroke-width="2.4" stroke-opacity="0.65"></path>
                </svg>
            </div>

            <!-- 3. Code / HTML5 Brackets </> (Mid Left) -->
            <div class="block absolute top-[50%] left-[1%] md:top-[50%] md:left-[5%] floating-tech-icon text-on-surface-variant" style="animation-delay: -3.4s;">
                <svg width="68" height="68" viewBox="0 0 64 64" fill="none">
                    <rect x="6" y="10" width="52" height="44" rx="10" stroke="currentColor" stroke-width="3" fill="currentColor" fill-opacity="0.08"></rect>
                    <path d="M24 24L15 32L24 40" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M40 24L49 32L40 40" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M35 21L29 43" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"></path>
                </svg>
            </div>

            <!-- 4. JavaScript / Curly Braces { JS } (Mid Right) -->
            <div class="block absolute top-[48%] right-[1%] md:top-[48%] md:right-[5%] floating-tech-icon text-bright-blue" style="animation-delay: -2.6s;">
                <svg width="68" height="68" viewBox="0 0 64 64" fill="none">
                    <rect x="8" y="8" width="48" height="48" rx="12" stroke="currentColor" stroke-width="3.2" fill="currentColor" fill-opacity="0.14"></rect>
                    <path d="M25 22C22 22 21 23.5 21 26V29.5C21 31 19.5 32 18 32C19.5 32 21 33 21 34.5V38C21 40.5 22 42 25 42" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M39 22C42 22 43 23.5 43 26V29.5C43 31 44.5 32 46 32C44.5 32 43 33 43 34.5V38C43 40.5 42 42 39 42" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                    <circle cx="32" cy="32" r="2.8" fill="currentColor"></circle>
                </svg>
            </div>

            <!-- 5. PHP / Terminal Badge (Bottom Left) -->
            <div class="block absolute bottom-[15%] left-[4%] md:bottom-[16%] md:left-[11%] floating-tech-icon text-primary" style="animation-delay: -4.5s;">
                <svg width="74" height="54" viewBox="0 0 74 54" fill="none">
                    <ellipse cx="37" cy="27" rx="33" ry="21" stroke="currentColor" stroke-width="3.2" fill="currentColor" fill-opacity="0.12"></ellipse>
                    <path d="M18 35V20H24C26.5 20 28 21.5 28 24C28 26.5 26.5 28 24 28H18" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M33 35V16M33 24H39.5C41.5 24 42.5 25.2 42.5 27.5V35" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M48 35V20H54C56.5 20 58 21.5 58 24C58 26.5 56.5 28 54 28H48" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>

            <!-- 6. Relational Database / Schema Nodes (Bottom Right) -->
            <div class="block absolute bottom-[14%] right-[4%] md:bottom-[16%] md:right-[11%] floating-tech-icon text-on-surface-variant" style="animation-delay: -5.2s;">
                <svg width="68" height="68" viewBox="0 0 64 64" fill="none">
                    <rect x="8" y="10" width="22" height="16" rx="4" stroke="currentColor" stroke-width="3" fill="currentColor" fill-opacity="0.12"></rect>
                    <rect x="34" y="38" width="22" height="16" rx="4" stroke="currentColor" stroke-width="3" fill="currentColor" fill-opacity="0.12"></rect>
                    <path d="M30 18H45V38" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                    <circle cx="45" cy="18" r="3" fill="currentColor"></circle>
                    <path d="M13 18H25M39 46H51" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"></path>
                </svg>
            </div>
        </div>

        <?php require_once ROOT_PATH . '/includes/navbar.php'; ?>

        <!-- Centered Architectural Focal Block -->
        <main class="relative z-10 w-full max-w-[960px] mx-auto px-5 py-6 md:px-8 md:py-8 flex flex-col items-center text-center gap-4 md:gap-6">
            <span data-design-text-token="mono-sm" class="inline-flex items-center gap-2 px-3.5 py-1.5 md:px-4 rounded-full bg-primary-soft text-primary-hover font-mono text-[11px] md:text-mono-sm uppercase tracking-wider">
                <span aria-hidden="true" class="opening-pulse-dot"></span>
                <span data-i18n="eyebrow">PORTAL RESMI KELAS • V3.0</span>
            </span>

            <h1 data-component-id="typography-display" data-component-type="typography" data-component-variant="display" data-design-text-token="display-lg" class="font-display text-[36px] leading-[1.12] tracking-[-0.03em] font-extrabold sm:text-[44px] md:text-display-lg text-on-background text-balance">
                <span class="block text-primary">TI 1D Reg BJM</span>
                <span class="block mt-1.5 md:mt-2">
                    <span data-i18n="h1_prefix" class="block md:inline">Portofolio &amp;</span> <span id="opening-typing-target" data-i18n="h1_highlight" class="opening-typing-caret inline-block mt-1.5 md:mt-0 bg-secondary text-on-secondary px-3.5 py-1 rounded-xl md:rounded">Arsip Kelas</span>
                </span>
            </h1>

            <p data-component-id="typography-body" data-component-type="typography" data-component-variant="body" data-design-text-token="body-md" data-i18n="subtitle" class="font-body text-body-md-mobile md:text-body-md text-on-surface-variant max-w-[300px] sm:max-w-lg md:max-w-2xl text-pretty">
                Jadwal kuliah, direktori mahasiswa, album dokumentasi, dan portal akademik dalam satu ruang.
            </p>

            <!-- Action Row -->
            <div class="flex flex-col sm:flex-row sm:flex-wrap items-center justify-center gap-3 md:gap-3.5 pt-2 w-full max-w-[310px] sm:max-w-none md:w-auto">
                <!-- 1. Elevated Architectural Primary Pill -->
                <a href="<?= e(page_url('pages/home.php')) ?>" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="group inline-flex items-center justify-center gap-2.5 w-full sm:w-auto min-h-[50px] md:min-h-[48px] pl-7 pr-6 py-2.5 rounded-full bg-primary-hover hover:bg-primary text-surface font-label text-label-lg shadow-[0_10px_24px_-6px_rgba(11,100,191,0.42),inset_0_1px_0_rgba(255,255,255,0.28)] transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <span data-design-text-token="label-lg" data-i18n="cta_home">Masuk ke Beranda</span>
                    <span aria-hidden="true" class="material-symbols-outlined text-[18px] transition-transform duration-state-change ease-state-change group-hover:translate-x-0.5 group-hover:-translate-y-0.5">arrow_outward</span>
                </a>

                <!-- 2. Crisp Editorial Secondary Pill (Surface + Hairline Border + Curated Lemon Accent Badge) -->
                <a href="<?= e(page_url('pages/home.php#jadwal-hari-ini')) ?>" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="group inline-flex items-center justify-between sm:justify-start gap-3 w-full sm:w-auto min-h-[50px] md:min-h-[48px] pl-6 pr-2.5 sm:pr-2 py-2 rounded-full bg-surface hover:bg-surface-variant text-on-surface border border-outline shadow-[0_4px_14px_rgba(27,33,41,0.06)] font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <span data-design-text-token="label-lg" data-i18n="cta_schedule">Langsung ke Jadwal</span>
                    <span aria-hidden="true" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-secondary text-on-secondary transition-transform duration-state-change ease-state-change group-hover:translate-x-0.5">
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </span>
                </a>
            </div>
        </main>

        <?php require_once ROOT_PATH . '/includes/footer.php'; ?>
    </div>

    <script src="<?= e(asset_url('js/opening.js')) ?>"></script>
</body>
</html>