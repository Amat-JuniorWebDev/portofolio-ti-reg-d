(function () {
    var translations = {
        id: {
            eyebrow: "PORTAL RESMI KELAS • V3.0",
            h1_prefix: "Portofolio &",
            h1_highlight: "Arsip Kelas",
            subtitle:
                "Jadwal kuliah, direktori mahasiswa, album dokumentasi, dan portal akademik dalam satu ruang.",
            cta_home: "Masuk ke Beranda",
            cta_schedule: "Langsung ke Jadwal",
            footer_note: "TEKNIK INFORMATIKA • ANGKATAN 2026",
        },
        en: {
            eyebrow: "OFFICIAL CLASS PORTAL • V3.0",
            h1_prefix: "Portfolio &",
            h1_highlight: "Class Archive",
            subtitle:
                "Class schedule, student directory, documentation album, and academic portal in one space.",
            cta_home: "Enter Home",
            cta_schedule: "Jump to Schedule",
            footer_note: "INFORMATICS ENGINEERING • CLASS OF 2026",
        },
    };

    var typingTimer = null;

    function runTypingEffect(text) {
        var target = document.getElementById("opening-typing-target");
        if (!target) return;

        if (typingTimer) {
            window.clearTimeout(typingTimer);
            typingTimer = null;
        }

        var reducedMotion =
            window.matchMedia &&
            window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if (reducedMotion || !text) {
            target.textContent = text || target.textContent;
            return;
        }

        var index = 1;
        target.textContent = text.slice(0, 1);

        function step() {
            if (index < text.length) {
                index += 1;
                target.textContent = text.slice(0, index);
                typingTimer = window.setTimeout(step, 65);
            } else {
                typingTimer = null;
            }
        }

        typingTimer = window.setTimeout(step, 65);
    }

    window.setLanguage = function (lang) {
        var dict = translations[lang] || translations.id;
        document.documentElement.lang = lang;
        var nodes = document.querySelectorAll("[data-i18n]");
        for (var i = 0; i < nodes.length; i++) {
            var key = nodes[i].getAttribute("data-i18n");
            if (key === "h1_highlight" && dict[key]) {
                runTypingEffect(dict[key]);
            } else if (dict[key]) {
                nodes[i].textContent = dict[key];
            }
        }
        var btnId = document.getElementById("lang-btn-id");
        var btnEn = document.getElementById("lang-btn-en");
        if (btnId && btnEn) {
            var isId = lang === "id";
            btnId.setAttribute("aria-pressed", String(isId));
            btnEn.setAttribute("aria-pressed", String(!isId));
            btnId.className = isId
                ? "px-2 py-1 md:px-2.5 md:py-1.5 rounded-full bg-primary-hover text-surface font-mono text-[11px] md:text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                : "px-2 py-1 md:px-2.5 md:py-1.5 rounded-full text-on-surface-variant hover:text-on-surface font-mono text-[11px] md:text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary";
            btnEn.className = !isId
                ? "px-2 py-1 md:px-2.5 md:py-1.5 rounded-full bg-primary-hover text-surface font-mono text-[11px] md:text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                : "px-2 py-1 md:px-2.5 md:py-1.5 rounded-full text-on-surface-variant hover:text-on-surface font-mono text-[11px] md:text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary";
        }
        try {
            localStorage.setItem("ti1d_lang", lang);
        } catch (e) {}
    };

    window.toggleTheme = function () {
        var root = document.documentElement;
        var isDark = root.classList.toggle("dark");
        var icon = document.getElementById("theme-toggle-icon");
        var btn = document.getElementById("theme-toggle-btn");
        if (icon) {
            icon.textContent = isDark ? "light_mode" : "dark_mode";
            icon.classList.remove("theme-icon-flip");
            void icon.offsetWidth;
            icon.classList.add("theme-icon-flip");
        }
        if (btn)
            btn.setAttribute(
                "aria-label",
                isDark ? "Ubah ke mode terang" : "Ubah ke mode gelap",
            );
        try {
            localStorage.setItem("ti1d_theme", isDark ? "dark" : "light");
        } catch (e) {}
    };

    /* Fullscreen Preloader Controller (Setiap Buka / Refresh) */
    (function initPreloader() {
        var preloader = document.getElementById("page-preloader");
        var currentLang = document.documentElement.lang === "en" ? "en" : "id";

        if (!preloader) {
            document.body.classList.remove("is-preloading");
            runTypingEffect(translations[currentLang].h1_highlight);
            return;
        }

        var reducedMotion =
            window.matchMedia &&
            window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        var holdDuration = reducedMotion ? 250 : 1850;
        var dismissed = false;

        function dismissPreloader() {
            if (dismissed) return;
            dismissed = true;
            preloader.classList.add("is-hidden");
            document.body.classList.remove("is-preloading");
            window.setTimeout(function () {
                var activeLang =
                    document.documentElement.lang === "en" ? "en" : "id";
                runTypingEffect(translations[activeLang].h1_highlight);
            }, 180);
            window.setTimeout(function () {
                if (preloader && preloader.parentNode) {
                    preloader.parentNode.removeChild(preloader);
                }
            }, 500);
        }

        function scheduleDismiss() {
            window.setTimeout(dismissPreloader, holdDuration);
        }

        if (document.readyState === "complete") {
            scheduleDismiss();
        } else {
            window.addEventListener("load", scheduleDismiss, { once: true });
            window.setTimeout(dismissPreloader, holdDuration + 1800);
        }
    })();
})();