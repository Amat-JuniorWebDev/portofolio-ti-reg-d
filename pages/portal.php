<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once ROOT_PATH . '/config/security.php';

$activePage = 'portal';
$pageTitle = 'Portal Tautan — TI 1D Reg BJM';
$pageDescription = 'Kumpulan tautan resmi akademik UNISKA MAB dan saluran informasi kelas TI 1D Reg BJM.';
$pageCss = 'portal.css';

require_once ROOT_PATH . '/includes/head.php';
?>
<body class="min-h-[1024px] bg-background text-on-background font-body antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <a href="#main-content" data-i18n="skip_main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:rounded-full focus:bg-primary focus:text-surface focus:font-label focus:text-label-lg">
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
            <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-16 h-16 top-[14%] right-[3%] text-primary" style="animation-delay: -1.2s;">
                <ellipse cx="32" cy="14" rx="20" ry="7" stroke="currentColor" stroke-width="2.75"></ellipse>
                <path d="M12 14v36c0 3.866 8.954 7 20 7s20-3.134 20-7V14" stroke="currentColor" stroke-width="2.75"></path>
                <path d="M12 27c0 3.866 8.954 7 20 7s20-3.134 20-7M12 39c0 3.866 8.954 7 20 7s20-3.134 20-7" stroke="currentColor" stroke-width="2.2"></path>
            </svg>
            <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-14 h-14 top-[44%] left-[2.5%] text-bright-blue" style="animation-delay: -2.8s;">
                <path d="M22 14c-4.5 0-6 2.5-6 6.5v6c0 3-1.5 5-4.5 5.5 3 .5 4.5 2.5 4.5 5.5v6c0 4 1.5 6.5 6 6.5M42 14c4.5 0 6 2.5 6 6.5v6c0 3 1.5 5 4.5 5.5-3 .5-4.5 2.5-4.5 5.5v6c0 4-1.5 6.5-6 6.5" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-14 h-14 bottom-[14%] right-[4%] text-primary" style="animation-delay: -4.4s;">
                <rect x="8" y="10" width="20" height="16" rx="3" stroke="currentColor" stroke-width="2.25"></rect>
                <rect x="36" y="38" width="20" height="16" rx="3" stroke="currentColor" stroke-width="2.25"></rect>
                <path d="M28 18h12v20" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path>
                <circle cx="40" cy="18" r="2.5" fill="currentColor"></circle>
            </svg>
        </div>

        <!-- SECTION 1: PAGE HEADER -->
        <section id="portal-header" class="relative z-10 max-w-[1160px] mx-auto px-4 sm:px-6 pt-24 pb-7 lg:pt-32 lg:pb-10 flex flex-col gap-2 sm:gap-3 portal-reveal">
            <h1 data-design-text-token="display-lg" data-i18n="portal_heading" class="font-display text-display-lg-mobile md:text-display-lg md:text-[44px] text-on-background">
                Portal Kelas
            </h1>
            <p data-design-text-token="body-md" data-i18n="portal_subtitle" class="font-body text-body-md-mobile sm:text-body-md text-on-surface-variant max-w-2xl text-pretty">
                Kumpulan tautan resmi akademik UNISKA MAB dan saluran informasi kelas TI 1D Reg BJM.
            </p>
        </section>

        <!-- SECTION 2: TWO CATEGORIZED LINK DIRECTORIES (48px vertical spacing between groups on desktop) -->
        <section aria-label="Direktori Tautan Portal Kelas" class="relative z-10 max-w-[1160px] mx-auto px-4 sm:px-6 pb-28 sm:pb-24 flex flex-col gap-9 sm:gap-12">

            <!-- CATEGORY 1: AKADEMIK KAMPUS (2 Cards) -->
            <div class="flex flex-col gap-4 sm:gap-5">
                <div class="portal-reveal flex items-center gap-3 pb-3 border-b border-outline-variant">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-primary-soft text-primary-hover font-mono text-mono-sm font-semibold tabular-nums">
                        01
                    </span>
                    <h2 data-design-text-token="headline-lg" data-i18n="portal_cat_academic" class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-background">
                        Akademik Kampus
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5 items-stretch">
                    <!-- Card 1.1: SIA UNISKA -->
                    <a href="<?= e(safe_external_url('https://sia.uniska-bjm.ac.id')) ?>" target="_blank" rel="noopener noreferrer" class="portal-reveal portal-card-lift group bg-surface rounded-md border border-outline-variant p-4 sm:p-5 hover:border-primary transition-colors duration-state-change ease-state-change flex flex-col justify-between gap-3.5 sm:gap-4 h-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <div class="flex flex-col gap-3.5 sm:gap-4">
                            <div class="flex items-center justify-between">
                                <span class="portal-icon-box w-10 h-10 rounded-sm bg-surface-input border border-outline-variant flex items-center justify-center text-on-surface" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                        <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                                    </svg>
                                </span>
                                <span class="portal-arrow-glide font-mono text-body-md text-text-muted group-hover:text-primary-hover" aria-hidden="true">↗</span>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <h3 data-design-text-token="title-lg" data-i18n="portal_card_sia_title" class="font-title text-title-lg-mobile sm:text-title-lg text-on-surface font-bold sm:font-bold group-hover:text-primary-hover transition-colors duration-state-change ease-state-change">
                                    SIA UNISKA
                                </h3>
                                <p data-design-text-token="body-md-mobile" data-i18n="portal_card_sia_desc" class="font-body text-body-md-mobile text-on-surface-variant">
                                    Sistem Informasi Akademik untuk pengisian KRS, pengecekan KHS, dan administrasi mahasiswa.
                                </p>
                            </div>
                        </div>
                        <span data-design-text-token="mono-sm" class="font-mono text-[11px] sm:text-mono-sm sm:font-semibold text-text-muted">
                            sia.uniska-bjm.ac.id
                        </span>
                    </a>

                    <!-- Card 1.2: E-Learning Kampus -->
                    <a href="<?= e(safe_external_url('https://elearning.uniska-bjm.ac.id')) ?>" target="_blank" rel="noopener noreferrer" class="portal-reveal portal-card-lift group bg-surface rounded-md border border-outline-variant p-4 sm:p-5 hover:border-primary transition-colors duration-state-change ease-state-change flex flex-col justify-between gap-3.5 sm:gap-4 h-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <div class="flex flex-col gap-3.5 sm:gap-4">
                            <div class="flex items-center justify-between">
                                <span class="portal-icon-box w-10 h-10 rounded-sm bg-surface-input border border-outline-variant flex items-center justify-center text-on-surface" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="3" width="20" height="14" rx="2"></rect>
                                        <path d="M8 21h8M12 17v4"></path>
                                    </svg>
                                </span>
                                <span class="portal-arrow-glide font-mono text-body-md text-text-muted group-hover:text-primary-hover" aria-hidden="true">↗</span>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <h3 data-design-text-token="title-lg" data-i18n="portal_card_elearning_title" class="font-title text-title-lg-mobile sm:text-title-lg text-on-surface font-bold sm:font-bold group-hover:text-primary-hover transition-colors duration-state-change ease-state-change">
                                    E-Learning Kampus
                                </h3>
                                <p data-design-text-token="body-md-mobile" data-i18n="portal_card_elearning_desc" class="font-body text-body-md-mobile text-on-surface-variant">
                                    Akses modul kuliah, pengumpulan tugas, dan kuis daring tiap mata kuliah.
                                </p>
                            </div>
                        </div>
                        <span data-design-text-token="mono-sm" class="font-mono text-[11px] sm:text-mono-sm sm:font-semibold text-text-muted">
                            elearning.uniska-bjm.ac.id
                        </span>
                    </a>
                </div>
            </div>

            <!-- CATEGORY 2: MEDIA SOSIAL & UTILITAS (2 Cards) -->
            <div class="flex flex-col gap-4 sm:gap-5">
                <div class="portal-reveal flex items-center gap-3 pb-3 border-b border-outline-variant">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-secondary text-on-secondary font-mono text-mono-sm font-bold tabular-nums">
                        02
                    </span>
                    <h2 data-design-text-token="headline-lg" data-i18n="portal_cat_social" class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-background">
                        Media Sosial &amp; Utilitas
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5 items-stretch">
                    <!-- Card 2.1: Instagram Resmi @tiregd.id -->
                    <a href="<?= e(safe_external_url('https://www.instagram.com/tiregd.id?utm_source=ig_web_button_share_sheet&amp;avpt=ZDNlZDc0MzIxNw==')) ?>" target="_blank" rel="noopener noreferrer" class="portal-reveal portal-card-lift group bg-surface rounded-md border border-outline-variant p-4 sm:p-5 hover:border-primary transition-colors duration-state-change ease-state-change flex flex-col justify-between gap-3.5 sm:gap-4 h-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <div class="flex flex-col gap-3.5 sm:gap-4">
                            <div class="flex items-center justify-between">
                                <span class="portal-icon-box w-10 h-10 rounded-sm bg-surface-input border border-outline-variant flex items-center justify-center text-on-surface" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="2" width="20" height="20" rx="5"></rect>
                                        <circle cx="12" cy="12" r="4"></circle>
                                        <circle cx="17.5" cy="6.5" r="0.75" fill="currentColor"></circle>
                                    </svg>
                                </span>
                                <span class="portal-arrow-glide font-mono text-body-md text-text-muted group-hover:text-primary-hover" aria-hidden="true">↗</span>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <h3 data-design-text-token="title-lg" data-i18n="portal_card_ig_title" class="font-title text-title-lg-mobile sm:text-title-lg text-on-surface font-bold sm:font-bold group-hover:text-primary-hover transition-colors duration-state-change ease-state-change">
                                    Instagram Resmi @tiregd.id
                                </h3>
                                <p data-design-text-token="body-md-mobile" data-i18n="portal_card_ig_desc" class="font-body text-body-md-mobile text-on-surface-variant">
                                    Dokumentasi kegiatan kelas, pengumuman visual, dan sorotan angkatan.
                                </p>
                            </div>
                        </div>
                        <span data-design-text-token="mono-sm" class="font-mono text-[11px] sm:text-mono-sm sm:font-semibold text-text-muted">
                            instagram.com/tiregd.id
                        </span>
                    </a>

                    <!-- Card 2.2: Channel Saluran TI 1D Reg BJM -->
                    <a href="<?= e(safe_external_url('https://whatsapp.com/channel/0029VbE36AC3mFYCd5PMlM2w')) ?>" target="_blank" rel="noopener noreferrer" class="portal-reveal portal-card-lift group bg-surface rounded-md border border-outline-variant p-4 sm:p-5 hover:border-primary transition-colors duration-state-change ease-state-change flex flex-col justify-between gap-3.5 sm:gap-4 h-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <div class="flex flex-col gap-3.5 sm:gap-4">
                            <div class="flex items-center justify-between">
                                <span class="portal-icon-box w-10 h-10 rounded-sm bg-surface-input border border-outline-variant flex items-center justify-center text-on-surface" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                    </svg>
                                </span>
                                <span class="portal-arrow-glide font-mono text-body-md text-text-muted group-hover:text-primary-hover" aria-hidden="true">↗</span>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <h3 data-design-text-token="title-lg" data-i18n="portal_card_wa_title" class="font-title text-title-lg-mobile sm:text-title-lg text-on-surface font-bold sm:font-bold group-hover:text-primary-hover transition-colors duration-state-change ease-state-change">
                                    Channel Saluran TI 1D Reg BJM
                                </h3>
                                <p data-design-text-token="body-md-mobile" data-i18n="portal_card_wa_desc" class="font-body text-body-md-mobile text-on-surface-variant">
                                    Saluran resmi pengumuman perkuliahan, info jadwal pengganti, dan agenda kelas.
                                </p>
                            </div>
                        </div>
                        <span data-design-text-token="mono-sm" class="font-mono text-[11px] sm:text-mono-sm sm:font-semibold text-text-muted">
                            whatsapp.com/channel
                        </span>
                    </a>
                </div>
            </div>

        </section>

    </main>

    <?php require_once ROOT_PATH . '/includes/footer.php'; ?>

    <script src="<?= e(asset_url('js/portal.js')) ?>?v=2"></script>
</body>
</html>