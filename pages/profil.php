<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once ROOT_PATH . '/config/security.php';

$activePage = 'profil';
$pageTitle = 'Profil Kelas — TI 1D Reg BJM';
$pageDescription = 'Identitas resmi kelas, visi dan misi angkatan, struktur pengurus inti, serta dokumentasi kebersamaan mahasiswa TI 1D Reg BJM UNISKA MAB.';
$pageCss = 'profil.css';

require_once ROOT_PATH . '/includes/head.php';
?>
<body class="min-h-[1024px] bg-background text-on-background font-body antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Top Reading Progress Bar -->
    <div id="scroll-progress-bar" aria-hidden="true" class="scroll-progress-bar"></div>

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:rounded-full focus:bg-primary focus:text-surface focus:font-label focus:text-label-lg">
        Lewati ke isi utama
    </a>

    <?php require_once ROOT_PATH . '/includes/navbar.php'; ?>

    <main id="main-content" class="bg-background">

        <!-- SECTION 1: EDITORIAL PAGE HEADER & CLASS IDENTITY -->
        <section id="profil-header" class="relative arch-grid-bg border-b border-grid-line overflow-hidden">
            <!-- Architectural 8px Intersection Dots (#158BF5) -->
            <span aria-hidden="true" class="hidden md:block absolute top-16 left-16 w-2 h-2 rounded-full bg-bright-blue"></span>
            <span aria-hidden="true" class="hidden md:block absolute top-16 right-16 w-2 h-2 rounded-full bg-bright-blue"></span>
            <span aria-hidden="true" class="hidden md:block absolute bottom-12 left-16 w-2 h-2 rounded-full bg-bright-blue"></span>
            <span aria-hidden="true" class="hidden md:block absolute bottom-12 right-16 w-2 h-2 rounded-full bg-bright-blue"></span>

            <!-- Floating Blurred Tech & Database Icons -->
            <div aria-hidden="true" class="absolute inset-0 pointer-events-none select-none overflow-hidden">
                <!-- Python (Top Left) -->
                <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-16 h-16 top-[20%] left-[2.5%] text-bright-blue" style="animation-delay: 0s;">
                    <path d="M31.6 8C20.2 8 21 13 21 13V18.4H32V20H16.6C16.6 20 10 19.2 10 30.8C10 42.4 15.8 42 15.8 42H19.4V36.4C19.4 36.4 19.2 30.6 25.1 30.6H35.2C35.2 30.6 40.8 30.7 40.8 25.2V13.6C40.8 13.6 41.7 8 31.6 8ZM25.8 11.4C27 11.4 28 12.4 28 13.6C28 14.8 27 15.8 25.8 15.8C24.6 15.8 23.6 14.8 23.6 13.6C23.6 12.4 24.6 11.4 25.8 11.4Z" fill="currentColor"></path>
                    <path d="M32.4 56C43.8 56 43 51 43 51V45.6H32V44H47.4C47.4 44 54 44.8 54 33.2C54 21.6 48.2 22 48.2 22H44.6V27.6C44.6 27.6 44.8 33.4 38.9 33.4H28.8C28.8 33.4 23.2 33.3 23.2 38.8V50.4C23.2 50.4 22.3 56 32.4 56ZM38.2 52.6C37 52.6 36 51.6 36 50.4C36 49.2 37 48.2 38.2 48.2C39.4 48.2 40.4 49.2 40.4 50.4C40.4 51.6 39.4 52.6 38.2 52.6Z" fill="currentColor" fill-opacity="0.72"></path>
                </svg>
                <!-- SQL Database Cylinder (Bottom Right) -->
                <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-16 h-16 bottom-[14%] right-[2.5%] text-primary" style="animation-delay: -2.2s;">
                    <ellipse cx="32" cy="14" rx="20" ry="7" stroke="currentColor" stroke-width="2.75"></ellipse>
                    <path d="M12 14v36c0 3.866 8.954 7 20 7s20-3.134 20-7V14" stroke="currentColor" stroke-width="2.75"></path>
                    <path d="M12 27c0 3.866 8.954 7 20 7s20-3.134 20-7M12 39c0 3.866 8.954 7 20 7s20-3.134 20-7" stroke="currentColor" stroke-width="2.2"></path>
                </svg>
            </div>

            <div class="relative z-10 max-w-[1160px] mx-auto px-4 sm:px-6 pt-24 pb-12 lg:pt-32 lg:pb-16 grid grid-cols-1 lg:grid-cols-[1.15fr_0.85fr] items-center gap-8 lg:gap-12">
                <!-- Left: Mono Pill + H1 "Tentang TI 1D Reg BJM" + 2-Paragraph Class Intro -->
                <div class="flex flex-col items-start gap-4 sm:gap-5">
                    <span data-design-text-token="mono-sm" data-i18n="profil_pill" class="font-mono text-[11px] sm:text-mono-sm uppercase tracking-wider text-primary-hover px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-primary-soft font-semibold">
                        PROFIL KELAS • ANGKATAN 2026
                    </span>

                    <h1 data-component-id="typography-display" data-component-type="typography" data-component-variant="display" data-design-text-token="display-lg" class="font-display text-[36px] leading-[1.12] sm:text-[48px] lg:text-display-lg text-on-background text-balance font-extrabold tracking-[-0.03em]">
                        <span data-i18n="profil_heading_top" class="block">Tentang</span>
                        <span class="inline-block mt-2 bg-secondary text-on-secondary px-3.5 py-1 sm:px-4 rounded-md">TI 1D Reg BJM</span>
                    </h1>

                    <p data-design-text-token="body-md" data-i18n="profil_intro_p1" class="font-body text-body-md-mobile sm:text-body-md text-on-surface-variant max-w-prose text-pretty">
                        TI 1D Reguler Banjarmasin merupakan kelas mahasiswa Program Studi Teknik Informatika angkatan 2026 di Universitas Islam Kalimantan Muhammad Arsyad Al Banjari (UNISKA MAB). Kami bertumbuh bersama melalui perkuliahan teori, praktikum laboratorium, serta kolaborasi proyek perangkat lunak.
                    </p>

                    <p data-design-text-token="body-md" data-i18n="profil_intro_p2" class="font-body text-body-md-mobile sm:text-body-md text-on-surface-variant max-w-prose text-pretty">
                        Halaman profil ini merangkum identitas resmi kelas, visi dan misi angkatan, bagan struktur pengurus inti, serta dokumentasi kebersamaan seluruh mahasiswa TI 1D Reg BJM selama menempuh studi di Banjarmasin.
                    </p>
                </div>

                <!-- Right: Clean Brand Identity Card -->
                <aside class="anim-stack-card bg-surface rounded-xl border border-outline-variant p-5 sm:p-6 flex flex-col gap-5 sm:gap-6 shadow-sm">
                    <!-- Minimal Official Campus & Class Emblem -->
                    <div class="flex items-center gap-3.5 sm:gap-4 pb-4 sm:pb-5 border-b border-outline-variant">
                        <div class="inline-flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 rounded-lg bg-primary-hover text-surface shrink-0">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 2L20 5.5V12C20 17.2 16.5 21 12 22.5C7.5 21 4 17.2 4 12V5.5L12 2Z" stroke="#FFFFFF" stroke-width="1.8" fill="#FFFFFF" fill-opacity="0.16"></path>
                                <path d="M8.5 9V13.2C8.5 15 10 16.2 12 16.2C14 16.2 15.5 15 15.5 13.2V9" stroke="#EEF621" stroke-width="2" stroke-linecap="round"></path>
                            </svg>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span data-design-text-token="title-lg" class="font-title text-title-lg text-on-surface">
                                TI 1D Reg BJM
                            </span>
                            <span data-design-text-token="label-sm" class="font-label text-label-sm text-on-surface-variant">
                                Universitas Islam Kalimantan (UNISKA MAB)
                            </span>
                        </div>
                    </div>

                    <!-- Concise Class Metadata -->
                    <dl class="flex flex-col gap-3 sm:gap-3.5">
                        <div class="flex items-center justify-between gap-4">
                            <dt data-design-text-token="label-sm" data-i18n="profil_meta_prodi_label" class="font-label text-label-sm text-text-muted">Program Studi</dt>
                            <dd data-design-text-token="label-lg" data-i18n="profil_meta_prodi_val" class="font-label text-[14px] sm:text-label-lg text-on-surface text-right font-bold">Teknik Informatika</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt data-design-text-token="label-sm" data-i18n="profil_meta_kelas_label" class="font-label text-label-sm text-text-muted">Kelas</dt>
                            <dd data-design-text-token="label-lg" data-i18n="profil_meta_kelas_val" class="font-label text-[14px] sm:text-label-lg text-on-surface text-right font-bold">1D Reguler Banjarmasin</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt data-design-text-token="label-sm" data-i18n="profil_meta_angkatan_label" class="font-label text-label-sm text-text-muted">Angkatan</dt>
                            <dd data-design-text-token="mono-sm" class="font-mono text-mono-sm tabular-nums px-3 py-1 rounded-full bg-primary-soft text-primary-hover">2026</dd>
                        </div>
                    </dl>
                </aside>
            </div>
        </section>

        <!-- SECTION 2: VISI & MISI (2-COLUMN STRUCTURED WHITE CARDS) -->
        <section id="visi-misi" class="relative overflow-hidden bg-surface-variant border-b border-outline-variant py-12 lg:py-16">
            <span aria-hidden="true" class="hidden md:block absolute top-8 left-16 w-2 h-2 rounded-full bg-bright-blue"></span>
            <span aria-hidden="true" class="hidden md:block absolute bottom-8 right-16 w-2 h-2 rounded-full bg-bright-blue"></span>

            <!-- Floating Blurred Tech & Database Icons -->
            <div aria-hidden="true" class="absolute inset-0 pointer-events-none select-none overflow-hidden">
                <!-- Code Brackets </> (Top Left) -->
                <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-14 h-14 top-[14%] left-[2.5%] text-on-surface-variant" style="animation-delay: -1.4s;">
                    <path d="M22 18L10 32l12 14M42 18l12 14-12 14M36 14l-8 36" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <!-- Curly Braces { } (Bottom Right) -->
                <svg viewBox="0 0 64 64" fill="none" class="hidden md:block floating-tech-icon w-14 h-14 bottom-[14%] right-[2.5%] text-bright-blue" style="animation-delay: -3.8s;">
                    <path d="M22 14c-4.5 0-6 2.5-6 6.5v6c0 3-1.5 5-4.5 5.5 3 .5 4.5 2.5 4.5 5.5v6c0 4 1.5 6.5 6 6.5M42 14c4.5 0 6 2.5 6 6.5v6c0 3 1.5 5 4.5 5.5-3 .5-4.5 2.5-4.5 5.5v6c0 4-1.5 6.5-6 6.5" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>

            <div class="relative z-10 max-w-[1160px] mx-auto px-4 sm:px-6 grid grid-cols-1 md:grid-cols-2 items-stretch gap-5 sm:gap-6">
                <!-- Left Card: Visi Kelas -->
                <article data-component-id="card-visi" data-component-type="card" data-component-variant="outlined" class="anim-stack-card bg-surface rounded-lg border border-outline-variant p-5 sm:p-7 flex flex-col items-start gap-4 sm:gap-5 h-full">
                    <span data-design-text-token="label-sm" data-i18n="visi_badge" class="inline-flex items-center px-4 py-1.5 rounded-full bg-primary-hover text-surface font-label text-label-sm font-semibold">
                        Visi Kelas
                    </span>

                    <p data-design-text-token="body-md" data-i18n="visi_text" class="font-body text-body-md-mobile sm:text-body-md text-on-surface text-pretty">
                        Menjadikan kelas TI 1D Reg BJM sebagai komunitas belajar Teknik Informatika yang solid, adaptif terhadap perkembangan teknologi, dan unggul dalam kolaborasi akademik. Kami bertekad menjaga semangat kebersamaan serta menghasilkan karya nyata dari ruang kuliah hingga proyek perangkat lunak.
                    </p>
                </article>

                <!-- Right Card: Misi Kelas -->
                <article data-component-id="card-misi" data-component-type="card" data-component-variant="outlined" class="anim-stack-card bg-surface rounded-lg border border-outline-variant p-5 sm:p-7 flex flex-col items-start gap-4 sm:gap-5 h-full">
                    <span data-design-text-token="label-sm" data-i18n="misi_badge" class="inline-flex items-center px-4 py-1.5 rounded-full bg-secondary text-on-secondary font-label text-label-sm font-semibold">
                        Misi Kelas
                    </span>

                    <ul class="flex flex-col gap-3">
                        <li class="flex items-start gap-3">
                            <span aria-hidden="true" class="w-2 h-2 bg-bright-blue shrink-0 mt-2"></span>
                            <span data-design-text-token="body-md" data-i18n="misi_1" class="font-body text-body-md-mobile sm:text-body-md text-on-surface-variant">
                                Menjaga penyebaran informasi jadwal kuliah, tugas, dan agenda kelas secara cepat dan akurat.
                            </span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span aria-hidden="true" class="w-2 h-2 bg-bright-blue shrink-0 mt-2"></span>
                            <span data-design-text-token="body-md" data-i18n="misi_2" class="font-body text-body-md-mobile sm:text-body-md text-on-surface-variant">
                                Membangun budaya belajar saling mendukung melalui diskusi praktikum dan berbagi catatan materi.
                            </span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span aria-hidden="true" class="w-2 h-2 bg-bright-blue shrink-0 mt-2"></span>
                            <span data-design-text-token="body-md" data-i18n="misi_3" class="font-body text-body-md-mobile sm:text-body-md text-on-surface-variant">
                                Mengarsipkan seluruh dokumentasi kegiatan kelas dan momen angkatan secara rapi dan terpusat.
                            </span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span aria-hidden="true" class="w-2 h-2 bg-bright-blue shrink-0 mt-2"></span>
                            <span data-design-text-token="body-md" data-i18n="misi_4" class="font-body text-body-md-mobile sm:text-body-md text-on-surface-variant">
                                Menjalin koordinasi yang baik dengan dosen pengampu serta lingkungan Program Studi Teknik Informatika.
                            </span>
                        </li>
                    </ul>
                </article>
            </div>
        </section>

        <!-- SECTION 3: STRUKTUR PENGURUS KELAS (DARK ARCHITECTURAL ORG-CHART) -->
        <section id="struktur-pengurus" class="relative overflow-hidden bg-background py-12 lg:py-16">
            <div class="relative z-10 max-w-[1160px] mx-auto px-4 sm:px-6">
                <div class="org-editorial-card bg-[#0b1220] relative overflow-hidden rounded-2xl border border-white/10 p-5 sm:p-10 md:p-12 shadow-[0_28px_70px_-20px_rgba(11,18,32,0.45)]">
                    <!-- Hairline Top Highlight -->
                    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/25 to-transparent"></div>

                    <div class="relative z-10 flex flex-col gap-8 sm:gap-10">
                        <!-- Section Header -->
                        <div class="flex flex-wrap items-end justify-between gap-3 sm:gap-4 pb-5 sm:pb-6 border-b border-white/10">
                            <div class="flex flex-col gap-2">
                                <div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-white/[0.06] border border-white/10">
                                    <span aria-hidden="true" class="w-1.5 h-1.5 rounded-full bg-secondary anim-pulse-yellow"></span>
                                    <span data-i18n="org_pill" class="font-mono text-[10px] sm:text-[11px] tracking-[0.12em] sm:tracking-[0.14em] uppercase text-slate-300">
                                        HIERARKI INTI • TI 1D REG BJM
                                    </span>
                                </div>
                                <h2 data-design-text-token="headline-lg" data-i18n="org_heading" class="font-headline text-[24px] sm:text-headline-lg text-white font-bold tracking-[-0.02em] leading-[1.2]">
                                    Struktur Pengurus Kelas
                                </h2>
                            </div>
                            <span data-design-text-token="mono-sm" data-i18n="org_period" class="font-mono text-[11px] sm:text-mono-sm uppercase tracking-wider text-slate-300 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white/[0.06] border border-white/10 font-semibold">
                                Periode 2026/2027
                            </span>
                        </div>

                        <!-- Centered Vertical Architectural Org-Chart -->
                        <div class="flex flex-col items-center">
                            <!-- Top Node: Ketua Kelas -->
                            <div class="anim-stack-card w-full max-w-[400px] rounded-xl bg-white/[0.06] border border-secondary/50 px-5 py-5 sm:px-7 sm:py-6 flex flex-col items-center text-center gap-2.5 sm:gap-3 shadow-[0_14px_34px_-12px_rgba(238,246,33,0.18)] backdrop-blur-sm">
                                <div class="inline-flex items-center gap-2">
                                    <span class="font-mono text-[11px] text-secondary/90">01</span>
                                    <span aria-hidden="true" class="w-3 h-px bg-white/20"></span>
                                    <span data-design-text-token="label-sm" data-i18n="org_ketua_role" class="font-label text-label-sm font-bold px-3 py-0.5 rounded-full bg-secondary text-on-secondary">
                                        Ketua Kelas
                                    </span>
                                </div>
                                <p data-design-text-token="headline-lg-mobile" class="font-headline text-[19px] sm:text-headline-lg-mobile font-bold text-white tracking-tight leading-[1.2]">
                                    Rahmat Ridha Amrullah
                                </p>
                            </div>

                            <!-- Vertical Connector Line (Animated Track Flow) -->
                            <div aria-hidden="true" class="flex flex-col items-center">
                                <span class="w-2 h-2 rounded-full bg-secondary -mt-1"></span>
                                <span class="anim-track-line w-0.5 h-9 sm:h-10 bg-gradient-to-b from-secondary/70 to-bright-blue/70"></span>
                                <span class="w-2 h-2 rounded-full bg-bright-blue -mb-1"></span>
                            </div>

                            <!-- Second Node: Wakil Ketua Kelas -->
                            <div class="anim-stack-card w-full max-w-[380px] rounded-xl bg-white/[0.04] border border-white/15 px-5 py-4 sm:px-7 sm:py-5 flex flex-col items-center text-center gap-2 sm:gap-2.5 backdrop-blur-sm">
                                <div class="inline-flex items-center gap-2">
                                    <span class="font-mono text-[11px] text-slate-400">02</span>
                                    <span aria-hidden="true" class="w-3 h-px bg-white/20"></span>
                                    <span data-design-text-token="label-sm" data-i18n="org_wakil_role" class="font-label text-label-sm font-semibold px-3 py-0.5 rounded-full bg-bright-blue/20 text-sky-300 border border-bright-blue/30">
                                        Wakil Ketua Kelas
                                    </span>
                                </div>
                                <p data-design-text-token="title-lg" class="font-title text-[16px] sm:text-title-lg text-white font-bold tracking-[-0.01em] leading-[1.3]">
                                    Nasywa Syaira Pratama
                                </p>
                            </div>

                            <!-- Vertical Connector Line to Base Bar -->
                            <div aria-hidden="true" class="flex flex-col items-center">
                                <span class="w-1.5 h-1.5 rounded-full bg-bright-blue/80 -mt-1"></span>
                                <span class="anim-track-line w-0.5 h-7 sm:h-8 bg-white/20"></span>
                                <span class="w-1.5 h-1.5 rounded-full bg-white/40 -mb-1"></span>
                            </div>

                            <!-- Flat Base Bar -->
                            <div class="w-full max-w-[460px] rounded-full bg-white/[0.04] border border-white/10 px-4 sm:px-6 py-2.5 sm:py-3 text-center">
                                <span data-design-text-token="label-lg" data-i18n="org_members" class="font-mono text-[11px] sm:text-[12px] tracking-[0.06em] sm:tracking-[0.08em] uppercase text-slate-300">
                                    Seluruh Mahasiswa TI 1D Reg BJM
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 4: KEBERSAMAAN KELAS (EDITORIAL GALLERY SHOWCASE) -->
        <section id="kebersamaan-kelas" class="relative overflow-hidden bg-surface-variant border-t border-outline-variant py-12 lg:py-20">
            <div class="relative z-10 max-w-[1160px] mx-auto px-4 sm:px-6 flex flex-col gap-6 sm:gap-8">
                <!-- Header Row -->
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div class="flex flex-col gap-1.5 sm:gap-2">
                        <span data-design-text-token="mono-sm" data-i18n="gallery_pill" class="font-mono text-[11px] sm:text-mono-sm uppercase tracking-[0.12em] sm:tracking-[0.14em] text-primary-hover font-semibold">
                            ARSIP KEBERSAMAAN • ANGKATAN 2026
                        </span>
                        <h2 data-design-text-token="headline-lg" data-i18n="gallery_heading" class="font-headline text-[24px] sm:text-headline-lg text-on-background font-bold tracking-[-0.02em] leading-[1.2]">
                            Kebersamaan TI 1D Reg BJM
                        </h2>
                    </div>

                    <a href="<?= e(page_url('pages/album.php')) ?>" class="group inline-flex items-center gap-2 px-4 py-2 rounded-full bg-surface border border-outline-variant hover:border-primary text-on-surface font-label text-label-sm font-semibold transition-colors duration-state-change">
                        <span data-i18n="gallery_all_btn">Lihat Semua di Album</span>
                        <span aria-hidden="true" class="material-symbols-outlined text-[16px] text-primary transition-transform duration-state-change group-hover:translate-x-0.5">arrow_forward</span>
                    </a>
                </div>

                <!-- 2-Column Editorial Framed Photographs -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6 lg:gap-8">
                    <!-- Group Photo 1 -->
                    <figure class="gallery-photo-card group bg-surface rounded-2xl border border-outline-variant p-2.5 sm:p-3 shadow-[0_14px_36px_-18px_rgba(27,33,41,0.16)] flex flex-col gap-3.5 sm:gap-4">
                        <div class="relative overflow-hidden rounded-xl bg-surface-variant aspect-[16/10]">
                            <img src="<?= e(asset_url('images/hero/profil-1.jpg')) ?>" alt="Foto Bersama Kelas TI 1D Reg BJM Semester 1 di Kampus UNISKA MAB Banjarmasin" loading="lazy" class="w-full h-full object-cover">
                            <span data-i18n="gallery_tag_1" class="absolute top-3 left-3 font-mono text-[10px] sm:text-[11px] font-semibold tracking-wider px-2.5 py-1 rounded-full bg-[#0b1220]/70 text-white backdrop-blur-md border border-white/15">
                                01 / SEMESTER 1
                            </span>
                        </div>
                        <figcaption class="px-1.5 sm:px-2 pb-1.5 sm:pb-2 flex items-start justify-between gap-4">
                            <div class="flex flex-col gap-0.5 sm:gap-1">
                                <span data-design-text-token="title-lg" data-i18n="gallery_title_1" class="font-title text-[16px] sm:text-title-lg text-on-surface font-bold tracking-[-0.01em] leading-[1.3]">
                                    Foto Bersama Kelas TI 1D Reg BJM
                                </span>
                                <span data-design-text-token="label-sm" data-i18n="gallery_sub_1" class="font-label text-label-sm text-text-muted">
                                    Kampus UNISKA MAB Banjarmasin • 2026
                                </span>
                            </div>
                            <span aria-hidden="true" class="w-2 h-2 rounded-full bg-primary mt-2 shrink-0"></span>
                        </figcaption>
                    </figure>

                    <!-- Group Photo 2 -->
                    <figure class="gallery-photo-card group bg-surface rounded-2xl border border-outline-variant p-2.5 sm:p-3 shadow-[0_14px_36px_-18px_rgba(27,33,41,0.16)] flex flex-col gap-3.5 sm:gap-4">
                        <div class="relative overflow-hidden rounded-xl bg-surface-variant aspect-[16/10]">
                            <img src="<?= e(asset_url('images/hero/profil-2.jpg')) ?>" alt="Momen Kebersamaan Mahasiswa TI 1D Reg BJM Angkatan 2026" loading="lazy" class="w-full h-full object-cover">
                            <span data-i18n="gallery_tag_2" class="absolute top-3 left-3 font-mono text-[10px] sm:text-[11px] font-semibold tracking-wider px-2.5 py-1 rounded-full bg-[#0b1220]/70 text-white backdrop-blur-md border border-white/15">
                                02 / ANGKATAN 2026
                            </span>
                        </div>
                        <figcaption class="px-1.5 sm:px-2 pb-1.5 sm:pb-2 flex items-start justify-between gap-4">
                            <div class="flex flex-col gap-0.5 sm:gap-1">
                                <span data-design-text-token="title-lg" data-i18n="gallery_title_2" class="font-title text-[16px] sm:text-title-lg text-on-surface font-bold tracking-[-0.01em] leading-[1.3]">
                                    Momen Kebersamaan Mahasiswa TI 1D
                                </span>
                                <span data-design-text-token="label-sm" data-i18n="gallery_sub_2" class="font-label text-label-sm text-text-muted">
                                    Dokumentasi Universal Kelas • 2026
                                </span>
                            </div>
                            <span aria-hidden="true" class="w-2 h-2 rounded-full bg-secondary anim-pulse-yellow mt-2 shrink-0"></span>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

    </main>

    <?php require_once ROOT_PATH . '/includes/footer.php'; ?>

    <script src="<?= e(asset_url('js/profil.js')) ?>?v=4"></script>
</body>
</html>