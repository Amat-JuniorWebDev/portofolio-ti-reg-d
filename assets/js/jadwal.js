(function () {
    var activeClasses =
        "day-filter-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-secondary text-on-secondary font-label text-label-sm font-bold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary";
    var inactiveClasses =
        "day-filter-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-surface border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary-hover font-label text-label-sm font-semibold transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary";

    var currentLanguage = "id";

    function animateVisibleSchedule(baseDelay) {
        var startDelay = typeof baseDelay === 'number' ? baseDelay : 0;
        var visibleItems = document.querySelectorAll(
            ".schedule-day-group.flex article, #jadwal-empty-state.flex"
        );
        for (var i = 0; i < visibleItems.length; i++) {
            var el = visibleItems[i];
            el.classList.remove("jadwal-swap-in");
            el.style.animationDelay = startDelay + Math.min(i, 6) * 90 + "ms";
            void el.offsetWidth;
            el.classList.add("jadwal-swap-in");
        }
    }

    window.filterDay = function (day) {
        var buttons = document.querySelectorAll(".day-filter-btn");
        for (var i = 0; i < buttons.length; i++) {
            var isMatch = buttons[i].getAttribute("data-day-filter") === day;
            buttons[i].setAttribute("aria-selected", String(isMatch));
            buttons[i].className = isMatch ? activeClasses : inactiveClasses;
        }

        var groups = document.querySelectorAll(".schedule-day-group");
        var visibleHasItems = false;

        for (var j = 0; j < groups.length; j++) {
            var gDay = groups[j].getAttribute("data-day");
            var hasItems = groups[j].getAttribute("data-has-items") === "true";
            var show = day === "semua" ? hasItems : gDay === day;

            groups[j].classList.toggle("hidden", !show);
            groups[j].classList.toggle("flex", show);

            if (show && hasItems) {
                visibleHasItems = true;
            }
        }

        var emptyState = document.getElementById("jadwal-empty-state");
        if (emptyState) {
            emptyState.classList.toggle("hidden", visibleHasItems);
            emptyState.classList.toggle("flex", !visibleHasItems);
        }

        animateVisibleSchedule();
    };

    var translations = {
        id: {
            skip_main: "Lewati ke isi utama",
            nav_home: "Beranda",
            nav_profile: "Profil",
            nav_schedule: "Jadwal",
            nav_album: "Album",
            nav_portal: "Portal",
            nav_contact: "Kontak",
            jadwal_heading: "Jadwal Kuliah",
            jadwal_subtitle: "Semester Ganjil 2026/2027 • TI 1D Reg BJM",
            day_all: "Semua",
            day_senin: "Senin",
            day_selasa: "Selasa",
            day_rabu: "Rabu",
            day_kamis: "Kamis",
            day_jumat: "Jumat",
            day_sabtu: "Sabtu",
            jadwal_today_badge: "Hari Ini",
            jadwal_empty_title: "Tidak ada jadwal kuliah hari ini",
            jadwal_empty_desc:
                "Hari ini bebas perkuliahan tatap muka. Gunakan waktu untuk praktikum atau persiapan tugas.",
            jadwal_empty_btn: "Lihat Jadwal Senin",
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
            jadwal_heading: "Class Schedule",
            jadwal_subtitle: "Odd Semester 2026/2027 • TI 1D Reg BJM",
            day_all: "All",
            day_senin: "Monday",
            day_selasa: "Tuesday",
            day_rabu: "Wednesday",
            day_kamis: "Thursday",
            day_jumat: "Friday",
            day_sabtu: "Saturday",
            jadwal_today_badge: "Today",
            jadwal_empty_title: "No classes scheduled today",
            jadwal_empty_desc:
                "There are no on-campus lectures today. Use this time for lab practice or assignment preparation.",
            jadwal_empty_btn: "View Monday Schedule",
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

    function translateMetaBadges(lang) {
        var metaNodes = document.querySelectorAll("[data-meta-raw]");
        for (var i = 0; i < metaNodes.length; i++) {
            var raw = metaNodes[i].getAttribute("data-meta-raw") || "";
            if (lang === "en") {
                metaNodes[i].textContent = raw
                    .replace(/\bSKS\b/gi, "Credits")
                    .replace(/\bPraktikum\b/gi, "Lab Practice")
                    .replace(/\bTeori\b/gi, "Lecture");
            } else {
                metaNodes[i].textContent = raw;
            }
        }
    }

    function updateWitaClock() {
        var clockEl = document.getElementById("wita-realtime-clock");
        if (!clockEl) {
            return;
        }

        var now = new Date();
        var isEn = currentLanguage === "en";
        var locale = isEn ? "en-GB" : "id-ID";
        var prefix = isEn ? "Today: " : "Hari Ini: ";

        try {
            var parts = new Intl.DateTimeFormat(locale, {
                timeZone: "Asia/Makassar",
                weekday: "long",
                day: "2-digit",
                month: "long",
                year: "numeric",
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit",
                hourCycle: "h23",
            }).formatToParts(now);

            var map = {};
            for (var i = 0; i < parts.length; i++) {
                map[parts[i].type] = parts[i].value;
            }

            clockEl.textContent =
                prefix +
                map.weekday +
                ", " +
                map.day +
                " " +
                map.month +
                " " +
                map.year +
                " • " +
                map.hour +
                ":" +
                map.minute +
                ":" +
                map.second +
                " WITA";
        } catch (e) {}
    }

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

        translateMetaBadges(currentLanguage);
        updateWitaClock();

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

    function runOpeningReveal() {
        var prefersReduced =
            window.matchMedia &&
            window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if (prefersReduced) {
            animateVisibleSchedule(0);
            return;
        }

        var targets = document.querySelectorAll(
            "#jadwal-header > div, .schedule-day-group.flex > div:first-child"
        );
        for (var i = 0; i < targets.length; i++) {
            targets[i].style.opacity = "0";
        }

        window.requestAnimationFrame(function () {
            for (var j = 0; j < targets.length; j++) {
                (function (el, idx) {
                    el.style.opacity = "";
                    el.classList.remove("jadwal-opening-in");
                    el.style.animationDelay = idx * 95 + "ms";
                    void el.offsetWidth;
                    el.classList.add("jadwal-opening-in");
                    el.addEventListener(
                        "animationend",
                        function () {
                            el.classList.remove("jadwal-opening-in");
                            el.style.animationDelay = "";
                        },
                        { once: true }
                    );
                })(targets[j], j);
            }
            animateVisibleSchedule(targets.length * 80);
        });
    }

    function boot() {
        try {
            var savedLang = localStorage.getItem("ti1d_lang");
            if (savedLang === "en" || savedLang === "id") {
                window.setLanguage(savedLang);
            } else {
                updateWitaClock();
            }

            var savedTheme = localStorage.getItem("ti1d_theme");
            if (savedTheme === "dark") {
                document.documentElement.classList.add("dark");
                var icon = document.getElementById("theme-toggle-icon");
                if (icon) {
                    icon.textContent = "light_mode";
                }
            }
        } catch (e) {
            updateWitaClock();
        }

        window.setInterval(updateWitaClock, 1000);
        runOpeningReveal();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", boot);
    } else {
        boot();
    }
})();
