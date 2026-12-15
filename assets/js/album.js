(function () {
    var photos =
        Array.isArray(window.ALBUM_PHOTOS) && window.ALBUM_PHOTOS.length
            ? window.ALBUM_PHOTOS
            : [];
    var currentIdx = 0;
    var currentLanguage = "id";

    function buildAllOrder() {
        var list = [];
        for (var i = 0; i < photos.length; i++) {
            list.push(i);
        }
        return list;
    }

    var coverflowOrder = buildAllOrder();
    var coverflowPos = 0;

    var activeCatClasses =
        "album-filter-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-secondary text-on-secondary font-label text-label-sm font-bold sm:font-bold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary";
    var inactiveCatClasses =
        "album-filter-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-surface border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary-hover font-label text-label-sm font-semibold sm:font-semibold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary";

    function triggerMotion(el, className) {
        if (!el) {
            return;
        }
        el.classList.remove(
            "album-swap-next",
            "album-swap-prev",
            "album-flip-tick",
            "album-lightbox-in"
        );
        void el.offsetWidth;
        el.classList.add(className);
    }

    window.filterAlbum = function (cat) {
        var buttons = document.querySelectorAll(".album-filter-btn");
        for (var i = 0; i < buttons.length; i++) {
            var isMatch = buttons[i].getAttribute("data-cat-filter") === cat;
            buttons[i].setAttribute("aria-selected", String(isMatch));
            buttons[i].className = isMatch ? activeCatClasses : inactiveCatClasses;
        }
        if (cat === "semua") {
            coverflowOrder = buildAllOrder();
        } else {
            var filtered = [];
            for (var j = 0; j < photos.length; j++) {
                if (photos[j].cat === cat) {
                    filtered.push(j);
                }
            }
            coverflowOrder = filtered.length ? filtered : buildAllOrder();
        }
        coverflowPos = 0;
        renderCoverflow(1);
    };

    function renderLightbox() {
        if (!photos.length) {
            return;
        }
        var p = photos[currentIdx];
        var img = document.getElementById("lightbox-img");
        if (img) {
            img.src = p.src;
            img.alt = p.alt || "";
        }
    }

    function renderCoverflow(direction) {
        var total = coverflowOrder.length;
        if (!total || !photos.length) {
            return;
        }

        var activeIdx = coverflowOrder[coverflowPos];
        var prevIdx = coverflowOrder[(coverflowPos - 1 + total) % total];
        var nextIdx = coverflowOrder[(coverflowPos + 1) % total];

        var activeEl = document.getElementById("coverflow-active-img");
        var prevEl = document.getElementById("coverflow-prev-img");
        var nextEl = document.getElementById("coverflow-next-img");
        var counterEl = document.getElementById("coverflow-counter");
        var watermarkEl = document.getElementById("coverflow-watermark");

        var p = photos[activeIdx];
        if (activeEl) {
            activeEl.src = p.src;
            activeEl.alt = p.alt || "";
        }
        if (prevEl) {
            prevEl.src = photos[prevIdx].src;
        }
        if (nextEl) {
            nextEl.src = photos[nextIdx].src;
        }
        var numStr = String(coverflowPos + 1).padStart(2, "0");
        var totalStr = String(total).padStart(2, "0");
        if (counterEl) {
            counterEl.textContent = numStr + " / " + totalStr;
        }
        if (watermarkEl) {
            watermarkEl.textContent = numStr;
        }

        if (direction) {
            var swapClass =
                direction < 0 ? "album-swap-prev" : "album-swap-next";
            triggerMotion(activeEl, swapClass);
            triggerMotion(watermarkEl, "album-flip-tick");
            triggerMotion(counterEl, "album-flip-tick");
        }
    }

    window.rotateCoverflow = function (delta) {
        var total = coverflowOrder.length;
        if (!total) {
            return;
        }
        coverflowPos = (coverflowPos + delta + total) % total;
        renderCoverflow(delta);
    };

    window.openCoverflowLightbox = function () {
        if (!coverflowOrder.length) {
            return;
        }
        openLightbox(coverflowOrder[coverflowPos]);
    };

    window.openLightbox = function (idx) {
        if (!photos.length) {
            return;
        }
        currentIdx = idx;
        renderLightbox();
        var lb = document.getElementById("album-lightbox");
        if (lb) {
            lb.hidden = false;
            triggerMotion(
                document.getElementById("lightbox-img"),
                "album-lightbox-in"
            );
        }
    };

    window.closeLightbox = function () {
        var lb = document.getElementById("album-lightbox");
        if (lb) {
            lb.hidden = true;
        }
    };

    window.stepLightbox = function (delta) {
        if (!photos.length) {
            return;
        }
        currentIdx = (currentIdx + delta + photos.length) % photos.length;
        renderLightbox();
        triggerMotion(
            document.getElementById("lightbox-img"),
            delta < 0 ? "album-swap-prev" : "album-swap-next"
        );
    };

    document.addEventListener("keydown", function (e) {
        var lb = document.getElementById("album-lightbox");
        if (!lb || lb.hidden) {
            return;
        }
        if (e.key === "Escape") {
            closeLightbox();
        }
        if (e.key === "ArrowLeft") {
            stepLightbox(-1);
        }
        if (e.key === "ArrowRight") {
            stepLightbox(1);
        }
    });

    var translations = {
        id: {
            skip_main: "Lewati ke isi utama",
            nav_home: "Beranda",
            nav_profile: "Profil",
            nav_schedule: "Jadwal",
            nav_album: "Album",
            nav_portal: "Portal",
            nav_contact: "Kontak",
            album_heading: "Album Dokumentasi",
            album_subtitle:
                "Arsip visual perkuliahan, praktikum, dan kebersamaan kelas TI 1D Reg BJM.",
            album_cat_all: "Semua",
            album_cat_kuliah: "Kuliah",
            album_cat_kebersamaan: "Kebersamaan",
            album_cat_acara: "Acara Kampus",
            album_stage_badge: "GALERI GESER • SOROTAN INTERAKTIF",
            album_zoom_btn: "Perbesar Foto",
            footer_address:
                "Fakultas Teknologi Informasi — UNISKA MAB<br>Jl. Adhyaksa No. 2, Kayu Tangi, Banjarmasin",
            footer_nav_heading: "Navigasi Halaman",
            footer_nav_home: "Beranda",
            footer_nav_profile: "Profil",
            footer_nav_schedule: "Jadwal",
            footer_nav_album: "Album",
            footer_nav_portal: "Portal",
            footer_nav_contact: "Kontak",
            footer_channels_heading: "Saluran Resmi",
            footer_copyright: "© 2026 TI 1D Reg BJM — UNISKA MAB Banjarmasin.",
        },
        en: {
            skip_main: "Skip to main content",
            nav_home: "Home",
            nav_profile: "Profile",
            nav_schedule: "Schedule",
            nav_album: "Album",
            nav_portal: "Portal",
            nav_contact: "Contact",
            album_heading: "Documentation Album",
            album_subtitle:
                "Visual archive of lectures, lab sessions, and togetherness of TI 1D Reg BJM.",
            album_cat_all: "All",
            album_cat_kuliah: "Lectures",
            album_cat_kebersamaan: "Togetherness",
            album_cat_acara: "Campus Events",
            album_stage_badge: "SWIPE GALLERY • INTERACTIVE SHOWCASE",
            album_zoom_btn: "Enlarge Photo",
            footer_address:
                "Faculty of Information Technology — UNISKA MAB<br>Jl. Adhyaksa No. 2, Kayu Tangi, Banjarmasin",
            footer_nav_heading: "Page Navigation",
            footer_nav_home: "Home",
            footer_nav_profile: "Profile",
            footer_nav_schedule: "Schedule",
            footer_nav_album: "Album",
            footer_nav_portal: "Portal",
            footer_nav_contact: "Contact",
            footer_channels_heading: "Official Channels",
            footer_copyright: "© 2026 TI 1D Reg BJM — UNISKA MAB Banjarmasin.",
        },
    };

    window.setLanguage = function (lang) {
        currentLanguage = lang === "en" ? "en" : "id";
        var dict = translations[currentLanguage] || translations.id;
        document.documentElement.lang = currentLanguage;

        var nodes = document.querySelectorAll("[data-i18n]");
        for (var i = 0; i < nodes.length; i++) {
            var key = nodes[i].getAttribute("data-i18n");
            if (dict[key]) {
                if (dict[key].indexOf("<") !== -1) {
                    nodes[i].innerHTML = dict[key];
                } else {
                    nodes[i].textContent = dict[key];
                }
            }
        }

        var btnId = document.getElementById("lang-btn-id");
        var btnEn = document.getElementById("lang-btn-en");
        if (btnId && btnEn) {
            var isId = currentLanguage === "id";
            btnId.setAttribute("aria-pressed", String(isId));
            btnEn.setAttribute("aria-pressed", String(!isId));
            btnId.className = isId
                ? "px-2 py-1 lg:px-2.5 lg:py-1.5 rounded-full bg-primary-hover text-surface font-mono text-[11px] lg:text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                : "px-2 py-1 lg:px-2.5 lg:py-1.5 rounded-full text-on-surface-variant hover:text-on-surface font-mono text-[11px] lg:text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary";
            btnEn.className = !isId
                ? "px-2 py-1 lg:px-2.5 lg:py-1.5 rounded-full bg-primary-hover text-surface font-mono text-[11px] lg:text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                : "px-2 py-1 lg:px-2.5 lg:py-1.5 rounded-full text-on-surface-variant hover:text-on-surface font-mono text-[11px] lg:text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary";
        }
        try {
            localStorage.setItem("ti1d_lang", currentLanguage);
        } catch (e) {}
    };

    window.toggleTheme = function () {
        var root = document.documentElement;
        var isDark = root.classList.toggle("dark");
        var icon = document.getElementById("theme-toggle-icon");
        var btn = document.getElementById("theme-toggle-btn");
        if (icon) {
            icon.textContent = isDark ? "light_mode" : "dark_mode";
        }
        if (btn) {
            btn.setAttribute(
                "aria-label",
                isDark ? "Ubah ke mode terang" : "Ubah ke mode gelap"
            );
        }
        try {
            localStorage.setItem("ti1d_theme", isDark ? "dark" : "light");
        } catch (e) {}
    };

    function bindHorizontalSwipe(el, onPrev, onNext) {
        if (!el) {
            return;
        }
        var startX = 0;
        var startY = 0;
        el.addEventListener(
            "touchstart",
            function (e) {
                if (e.touches && e.touches.length === 1) {
                    startX = e.touches[0].clientX;
                    startY = e.touches[0].clientY;
                }
            },
            { passive: true }
        );
        el.addEventListener(
            "touchend",
            function (e) {
                if (!e.changedTouches || !e.changedTouches.length) {
                    return;
                }
                var dx = e.changedTouches[0].clientX - startX;
                var dy = e.changedTouches[0].clientY - startY;
                if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
                    if (dx < 0) {
                        onNext();
                    } else {
                        onPrev();
                    }
                }
            },
            { passive: true }
        );
    }

    function runOpeningReveal() {
        var prefersReduced =
            window.matchMedia &&
            window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if (prefersReduced) {
            return;
        }

        var targets = document.querySelectorAll(
            '#album-header > div, section[aria-label="Galeri Foto Dokumentasi"] > div'
        );
        for (var i = 0; i < targets.length; i++) {
            targets[i].style.opacity = "0";
        }

        window.requestAnimationFrame(function () {
            for (var j = 0; j < targets.length; j++) {
                (function (el, idx) {
                    el.style.opacity = "";
                    el.classList.remove("album-opening-in");
                    el.style.animationDelay = idx * 95 + "ms";
                    void el.offsetWidth;
                    el.classList.add("album-opening-in");
                    el.addEventListener(
                        "animationend",
                        function () {
                            el.classList.remove("album-opening-in");
                            el.style.animationDelay = "";
                        },
                        { once: true }
                    );
                })(targets[j], j);
            }
        });
    }

    function boot() {
        bindHorizontalSwipe(
            document.getElementById("coverflow-stage"),
            function () {
                window.rotateCoverflow(-1);
            },
            function () {
                window.rotateCoverflow(1);
            }
        );
        bindHorizontalSwipe(
            document.getElementById("album-lightbox"),
            function () {
                window.stepLightbox(-1);
            },
            function () {
                window.stepLightbox(1);
            }
        );

        try {
            var savedLang = localStorage.getItem("ti1d_lang");
            if (savedLang === "en" || savedLang === "id") {
                window.setLanguage(savedLang);
            }

            var savedTheme = localStorage.getItem("ti1d_theme");
            if (savedTheme === "dark") {
                document.documentElement.classList.add("dark");
                var icon = document.getElementById("theme-toggle-icon");
                if (icon) {
                    icon.textContent = "light_mode";
                }
            }
        } catch (e) {}

        renderCoverflow();
        runOpeningReveal();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", boot);
    } else {
        boot();
    }
})();
