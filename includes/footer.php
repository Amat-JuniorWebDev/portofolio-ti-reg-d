<?php
/** @var string|null $activePage */
$activePage = $activePage ?? '';
?>
<?php if ($activePage === 'opening'): ?>
    <!-- Bottom Subtle Accent Edge -->
    <footer class="relative z-10 w-full flex flex-col items-center gap-3 md:gap-4">
        <p data-design-text-token="mono-sm" data-i18n="footer_note" class="font-mono text-[11px] md:text-mono-sm text-on-surface-variant uppercase tracking-[0.12em] md:tracking-wider px-4 md:px-8 text-center">
            TEKNIK INFORMATIKA • ANGKATAN 2026
        </p>
        <div aria-hidden="true" class="w-full h-1 bottom-accent-bar"></div>
    </footer>
<?php else: ?>
    <!-- SECTION 7: STRUCTURED FOOTER -->
    <footer id="kontak" class="w-full bg-surface-variant border-t border-outline-variant">
        <div class="max-w-[1200px] mx-auto px-6 py-12 flex flex-col gap-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Left Column -->
                <div class="flex flex-col items-start gap-3">
                    <a href="<?= e(page_url('pages/home.php')) ?>" class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-full bg-primary-hover text-surface font-headline font-bold text-label-lg tracking-tight whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                        <span class="inline-flex items-center gap-1.5" aria-hidden="true">
                            <!-- Logo UNISKA -->
                            <img src="<?= e(asset_url('images/brand/logo-kampus.png')) ?>" alt="" width="24" height="24" class="h-6 w-auto object-contain shrink-0">
                            <!-- Logo Kelas TI 1D -->
                            <img src="<?= e(asset_url('images/brand/logo-kelas.png')) ?>" alt="" width="36" height="36" class="h-9 w-auto -my-1.5 object-contain shrink-0">
                        </span>
                        <!-- Garis Pembatas -->
                        <span aria-hidden="true" class="w-px h-5 bg-surface/40"></span>
                        <span data-design-text-token="label-lg">TI 1D Reg BJM</span>
                    </a>
                    <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
                        Fakultas Teknologi Informasi — UNISKA MAB<br>
                        Jl. Adhyaksa No. 2, Kayu Tangi, Banjarmasin
                    </p>
                </div>

                <!-- Center Column: 6 Page Links -->
                <div class="flex flex-col gap-3">
                    <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Navigasi Halaman</span>
                    <ul class="grid grid-cols-2 gap-x-6 gap-y-2">
                        <li><a href="<?= e(page_url('pages/home.php')) ?>" class="font-body text-body-md-mobile text-on-surface-variant hover:text-primary transition-colors duration-state-change ease-state-change">Beranda</a></li>
                        <li><a href="<?= e(page_url('pages/profil.php')) ?>" class="font-body text-body-md-mobile text-on-surface-variant hover:text-primary transition-colors duration-state-change ease-state-change">Profil</a></li>
                        <li><a href="<?= e(page_url('pages/jadwal.php')) ?>" class="font-body text-body-md-mobile text-on-surface-variant hover:text-primary transition-colors duration-state-change ease-state-change">Jadwal</a></li>
                        <li><a href="<?= e(page_url('pages/album.php')) ?>" class="font-body text-body-md-mobile text-on-surface-variant hover:text-primary transition-colors duration-state-change ease-state-change">Album</a></li>
                        <li><a href="<?= e(page_url('pages/portal.php')) ?>" class="font-body text-body-md-mobile text-on-surface-variant hover:text-primary transition-colors duration-state-change ease-state-change">Portal</a></li>
                        <li><a href="<?= e(page_url('pages/contact.php')) ?>" class="font-body text-body-md-mobile text-on-surface-variant hover:text-primary transition-colors duration-state-change ease-state-change">Kontak</a></li>
                    </ul>
                </div>

                <!-- Right Column: Official Channels (Instagram Only) -->
                <div class="flex flex-col gap-3">
                    <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Saluran Resmi</span>
                    <ul class="flex flex-col gap-2">
                        <li class="flex items-center">
                            <a href="https://www.instagram.com/tiregd.id?utm_source=ig_web_button_share_sheet&amp;avpt=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-body-md-mobile text-on-surface-variant hover:text-primary transition-colors duration-state-change ease-state-change" style="display: inline-flex; align-items: center; gap: 8px;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="block w-[18px] h-[18px] text-primary shrink-0" style="display: block; width: 18px; height: 18px; flex-shrink: 0;" aria-hidden="true">
                                    <rect x="2" y="2" width="20" height="20" rx="5"></rect>
                                    <circle cx="12" cy="12" r="4"></circle>
                                    <circle cx="17.5" cy="6.5" r="0.75" fill="currentColor"></circle>
                                </svg>
                                <span class="font-mono text-mono-md leading-none" style="line-height: 1;">tiregd.id</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 border-t border-outline-variant flex items-center justify-between">
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-text-muted">
                    © 2026 TI 1D Reg BJM — UNISKA MAB Banjarmasin.
                </p>
            </div>
        </div>
    </footer>
<?php endif; ?>