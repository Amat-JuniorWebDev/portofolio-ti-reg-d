<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once ROOT_PATH . '/config/security.php';

$activePage = 'contact';
$pageTitle = 'Kontak — TI 1D Reg BJM';
$pageDescription = 'Saluran resmi koordinasi kelas, akademik, dan kolaborasi bersama pengurus TI 1D Reg BJM.';
$pageCss = 'contact.css';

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
        </div>

        <!-- SECTION 1: PAGE HEADER -->
        <section id="kontak-header" class="relative z-10 max-w-[1160px] mx-auto px-4 sm:px-6 pt-24 pb-7 lg:pt-32 lg:pb-10 flex flex-col gap-2 sm:gap-3 contact-reveal">
            <h1 data-design-text-token="display-lg" data-i18n="contact_heading" class="font-display text-display-lg-mobile md:text-display-lg md:text-[44px] text-on-background">
                Hubungi Kami
            </h1>
            <p data-design-text-token="body-md" data-i18n="contact_subtitle" class="font-body text-body-md-mobile sm:text-body-md text-on-surface-variant max-w-2xl text-pretty">
                Saluran resmi koordinasi kelas, akademik, dan kolaborasi bersama pengurus TI 1D Reg BJM.
            </p>
        </section>

        <!-- SECTION 2: OFFICIAL CHANNELS (BALANCED EDITORIAL LAYOUT) -->
        <section aria-label="Saluran Resmi Kontak" class="relative z-10 max-w-[1160px] mx-auto px-4 sm:px-6 pb-28 sm:pb-24 flex flex-col gap-5 sm:gap-6">

            <!-- FEATURED CARD 01: NO. KETUA KELAS -->
            <div class="contact-reveal contact-card-lift bg-surface rounded-lg border border-outline-variant p-5 sm:p-7 hover:border-primary transition-colors duration-state-change ease-state-change flex flex-col md:flex-row md:items-center justify-between gap-5 sm:gap-6">
                <div class="flex flex-col gap-2.5">
                    <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-secondary text-on-secondary font-mono text-mono-sm font-bold sm:font-bold tabular-nums">
                            01
                        </span>
                        <span data-i18n="contact_card1_role" class="font-label text-label-sm text-text-muted">
                            No. Ketua Kelas
                        </span>
                        <span aria-hidden="true" class="text-outline">•</span>
                        <span class="font-label text-label-sm text-primary-hover font-semibold sm:font-semibold">
                            Muhammad Rizky Pratama
                        </span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span id="ketua-phone-text" class="font-display text-[22px] sm:text-[28px] leading-tight text-on-surface font-bold tabular-nums tracking-tight">
                            +62 812-5408-2026
                        </span>
                        <p data-i18n="contact_card1_desc" class="font-body text-body-md-mobile text-on-surface-variant">
                            Koordinasi cepat seputar informasi perkuliahan, administrasi kelas, dan agenda angkatan.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:flex sm:items-center gap-2.5 sm:gap-3 w-full md:w-auto shrink-0">
                    <button type="button" id="copy-phone-btn" onclick="copyClassPhone()" data-i18n="contact_btn_copy" class="contact-btn-press inline-flex items-center justify-center px-4 sm:px-5 py-2.5 rounded-full bg-surface border border-outline text-on-surface font-label text-label-sm font-semibold sm:font-semibold hover:border-primary hover:text-primary-hover transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        Salin
                    </button>
                    <a href="<?= e(safe_external_url('https://wa.me/6281254082026')) ?>" target="_blank" rel="noopener noreferrer" data-i18n="contact_btn_wa" class="contact-btn-press inline-flex items-center justify-center px-4 sm:px-5 py-2.5 rounded-full bg-primary-hover hover:bg-primary text-surface font-label text-label-sm font-bold sm:font-bold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 whitespace-nowrap">
                        Chat WhatsApp ↗
                    </a>
                </div>
            </div>

            <!-- 2-COLUMN EQUAL-HEIGHT GRID: CARD 02 & CARD 03 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 items-stretch">
                <!-- Card 02: Perizinan & Koordinasi Dosen -->
                <div class="contact-reveal contact-card-lift bg-surface rounded-lg border border-outline-variant p-5 sm:p-7 hover:border-primary transition-colors duration-state-change ease-state-change flex flex-col gap-3.5 sm:gap-4">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-soft text-primary-hover font-mono text-mono-sm font-semibold sm:font-semibold tabular-nums">
                                02
                            </span>
                            <span data-i18n="contact_card2_tag" class="font-label text-label-sm text-text-muted">
                                Layanan Akademik
                            </span>
                        </div>
                        <span class="contact-icon-box w-10 h-10 rounded bg-surface-input border border-outline-variant flex items-center justify-center text-primary shrink-0" aria-hidden="true">
                            <span class="material-symbols-outlined text-[20px]">assignment_turned_in</span>
                        </span>
                    </div>
                    <div class="flex flex-col gap-1.5 sm:gap-2">
                        <h2 data-i18n="contact_card2_title" class="font-title text-[18px] sm:text-[20px] leading-snug text-on-surface font-bold">
                            Perizinan &amp; Koordinasi Dosen
                        </h2>
                        <p data-i18n="contact_card2_desc" class="font-body text-body-md-mobile sm:text-body-md text-on-surface-variant text-pretty">
                            Konfirmasi jadwal pengganti, penyampaian surat izin mahasiswa, dan koordinasi perkuliahan bersama dosen pengampu.
                        </p>
                    </div>
                </div>

                <!-- Card 03: Kolaborasi Proyek & Riset IT -->
                <div class="contact-reveal contact-card-lift bg-surface rounded-lg border border-outline-variant p-5 sm:p-7 hover:border-primary transition-colors duration-state-change ease-state-change flex flex-col gap-3.5 sm:gap-4">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-soft text-primary-hover font-mono text-mono-sm font-semibold sm:font-semibold tabular-nums">
                                03
                            </span>
                            <span data-i18n="contact_card3_tag" class="font-label text-label-sm text-text-muted">
                                Kemitraan &amp; Inovasi
                            </span>
                        </div>
                        <span class="contact-icon-box w-10 h-10 rounded bg-surface-input border border-outline-variant flex items-center justify-center text-primary shrink-0" aria-hidden="true">
                            <span class="material-symbols-outlined text-[20px]">hub</span>
                        </span>
                    </div>
                    <div class="flex flex-col gap-1.5 sm:gap-2">
                        <h2 data-i18n="contact_card3_title" class="font-title text-[18px] sm:text-[20px] leading-snug text-on-surface font-bold">
                            Kolaborasi Proyek &amp; Riset IT
                        </h2>
                        <p data-i18n="contact_card3_desc" class="font-body text-body-md-mobile sm:text-body-md text-on-surface-variant text-pretty">
                            Terbuka untuk kerja sama pengembangan perangkat lunak, tim kompetisi IT, dan riset teknologi bersama TI 1D Reg BJM.
                        </p>
                    </div>
                </div>
            </div>

            <!-- QUIET OPERATIONAL NOTE BAR -->
            <div class="contact-reveal bg-surface-input rounded-md border border-outline-variant border-l-4 border-l-bright-blue px-4 py-3.5 sm:px-5 sm:py-4 flex items-start sm:items-center gap-3">
                <span class="material-symbols-outlined text-[18px] text-primary shrink-0 mt-0.5 sm:mt-0" aria-hidden="true">info</span>
                <p data-i18n="contact_note" class="font-body text-body-md-mobile text-on-surface-variant">
                    Seluruh pesan dan pengajuan koordinasi ditinjau langsung oleh Ketua Kelas dan pengurus TI 1D Reg BJM.
                </p>
            </div>

        </section>

    </main>

    <?php require_once ROOT_PATH . '/includes/footer.php'; ?>

    <script src="<?= e(asset_url('js/contact.js')) ?>?v=1"></script>
</body>
</html>