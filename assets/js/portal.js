(function () {
    var currentLanguage = "id";

    var translations = {
        id: {
            skip_main: "Lewati ke isi utama",
            nav_home: "Beranda",
            nav_profile: "Profil",
            nav_schedule: "Jadwal",
            nav_album: "Album",
            nav_portal: "Portal",
            nav_contact: "Kontak",
            portal_heading: "Portal Kelas",
            portal_subtitle:
                "Kumpulan tautan resmi akademik UNISKA MAB dan saluran informasi kelas TI 1D Reg BJM.",
            portal_cat_academic: "Akademik Kampus",
            portal_card_sia_title: "SIA UNISKA",
            portal_card_sia_desc:
                "Sistem Informasi Akademik untuk pengisian KRS, pengecekan KHS, dan administrasi mahasiswa.",
            portal_card_elearning_title: "E-Learning Kampus",
            portal_card_elearning_desc:
                "Akses modul kuliah, pengumpulan tugas, dan kuis daring tiap mata kuliah.",
            portal_cat_social: "Media Sosial & Utilitas",
            portal_card_ig_title: "Instagram Resmi @tiregd.id",
            portal_card_ig_desc:
                "Dokumentasi kegiatan kelas, pengumuman visual, dan sorotan angkatan.",
            portal_card_wa_title: "Channel Saluran TI 1D Reg BJM",
            portal_card_wa_desc:
                "Saluran resmi pengumuman perkuliahan, info jadwal pengganti, dan agenda kelas.",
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
            portal_heading: "Class Portal",
            portal_subtitle:
                "Official UNISKA MAB academic links and information channels for TI 1D Reg BJM.",
            portal_cat_academic: "Campus Academics",
            portal_card_sia_title: "SIA UNISKA",
            portal_card_sia_desc:
                "Academic Information System for course registration (KRS), grade reports (KHS), and student administration.",
            portal_card_elearning_title: "Campus E-Learning",
            portal_card_elearning_desc:
                "Access lecture modules, assignment submissions, and online quizzes for each course.",
            portal_cat_social: "Social Media & Utilities",
            portal_card_ig_title: "Official Instagram @tiregd.id",
            portal_card_ig_desc:
                "Class activity documentation, visual announcements, and cohort highlights.",
            portal_card_wa_title: "TI 1D Reg BJM Official Channel",
            portal_card_wa_desc:
                "Official channel for lecture announcements, replacement schedule updates, and class agendas.",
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

    function runRevealMotion() {
        var targets = document.querySelectorAll(".portal-reveal");
        for (var i = 0; i < targets.length; i++) {
            var el = targets[i];
            el.style.animationDelay = Math.min(i, 6) * 85 + "ms";
            el.classList.add("portal-reveal-active");
        }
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

    function boot() {
        try {
            var savedLang = localStorage.getItem("ti1d_lang");
            if (savedLang === "en" || savedLang === "id") {
                window.setLanguage(savedLang);
            }

            var savedTheme = localStorage.getItem("ti1d_theme");
            if (savedTheme === "dark") {
                document.documentElement.classList.add("dark");
                var icon = document.getElementById("theme-toggle-icon");
                var btn = document.getElementById("theme-toggle-btn");
                if (icon) {
                    icon.textContent = "light_mode";
                }
                if (btn) {
                    btn.setAttribute("aria-label", "Ubah ke mode terang");
                }
            }
        } catch (e) {}

        window.requestAnimationFrame(runRevealMotion);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", boot);
    } else {
        boot();
    }
})();