(function () {
    var currentLanguage = "id";
    var copyTimer = null;

    var translations = {
        id: {
            skip_main: "Lewati ke isi utama",
            nav_home: "Beranda",
            nav_profile: "Profil",
            nav_schedule: "Jadwal",
            nav_album: "Album",
            nav_portal: "Portal",
            nav_contact: "Kontak",
            contact_heading: "Hubungi Kami",
            contact_subtitle:
                "Saluran resmi koordinasi kelas, akademik, dan kolaborasi bersama pengurus TI 1D Reg BJM.",
            contact_card1_role: "No. Ketua Kelas",
            contact_card1_desc:
                "Koordinasi cepat seputar informasi perkuliahan, administrasi kelas, dan agenda angkatan.",
            contact_btn_copy: "Salin",
            contact_btn_copied: "Tersalin",
            contact_btn_wa: "Chat WhatsApp ↗",
            contact_card2_tag: "Layanan Akademik",
            contact_card2_title: "Perizinan & Koordinasi Dosen",
            contact_card2_desc:
                "Konfirmasi jadwal pengganti, penyampaian surat izin mahasiswa, dan koordinasi perkuliahan bersama dosen pengampu.",
            contact_card3_tag: "Kemitraan & Inovasi",
            contact_card3_title: "Kolaborasi Proyek & Riset IT",
            contact_card3_desc:
                "Terbuka untuk kerja sama pengembangan perangkat lunak, tim kompetisi IT, dan riset teknologi bersama TI 1D Reg BJM.",
            contact_note:
                "Seluruh pesan dan pengajuan koordinasi ditinjau langsung oleh Ketua Kelas dan pengurus TI 1D Reg BJM.",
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
            contact_heading: "Contact Us",
            contact_subtitle:
                "Official channels for class coordination, academic matters, and collaboration with TI 1D Reg BJM representatives.",
            contact_card1_role: "Class Representative",
            contact_card1_desc:
                "Quick coordination for lecture information, class administration, and cohort agendas.",
            contact_btn_copy: "Copy",
            contact_btn_copied: "Copied",
            contact_btn_wa: "WhatsApp Chat ↗",
            contact_card2_tag: "Academic Services",
            contact_card2_title: "Leave Permits & Lecturer Coordination",
            contact_card2_desc:
                "Confirmation of replacement schedules, submission of student leave notices, and lecture coordination with course lecturers.",
            contact_card3_tag: "Partnership & Innovation",
            contact_card3_title: "IT Project & Research Collaboration",
            contact_card3_desc:
                "Open to software development collaborations, IT competition teams, and technology research with TI 1D Reg BJM.",
            contact_note:
                "All messages and coordination requests are reviewed directly by the Class Representative and TI 1D Reg BJM committee.",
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

    function fallbackCopy(text) {
        try {
            var ta = document.createElement("textarea");
            ta.value = text;
            ta.setAttribute("readonly", "");
            ta.style.position = "fixed";
            ta.style.opacity = "0";
            document.body.appendChild(ta);
            ta.select();
            document.execCommand("copy");
            document.body.removeChild(ta);
        } catch (e) {}
    }

    window.copyClassPhone = function () {
        var phoneEl = document.getElementById("ketua-phone-text");
        var btn = document.getElementById("copy-phone-btn");
        var phone = phoneEl ? phoneEl.textContent.trim() : "+62 812-5408-2026";

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(phone).catch(function () {
                fallbackCopy(phone);
            });
        } else {
            fallbackCopy(phone);
        }

        if (btn) {
            var dict = translations[currentLanguage] || translations.id;
            btn.textContent = dict.contact_btn_copied;
            btn.classList.remove("contact-copied");
            void btn.offsetWidth;
            btn.classList.add("contact-copied");

            if (copyTimer) {
                window.clearTimeout(copyTimer);
            }
            copyTimer = window.setTimeout(function () {
                var activeDict = translations[currentLanguage] || translations.id;
                btn.textContent = activeDict.contact_btn_copy;
                btn.classList.remove("contact-copied");
                copyTimer = null;
            }, 2000);
        }
    };

    function runOpeningReveal() {
        var prefersReduced =
            window.matchMedia &&
            window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if (prefersReduced) {
            return;
        }

        var targets = document.querySelectorAll(".contact-reveal");
        for (var i = 0; i < targets.length; i++) {
            targets[i].style.opacity = "0";
        }

        window.requestAnimationFrame(function () {
            for (var j = 0; j < targets.length; j++) {
                (function (el, idx) {
                    el.style.opacity = "";
                    el.classList.remove("contact-reveal-active");
                    el.style.animationDelay = Math.min(idx, 6) * 90 + "ms";
                    void el.offsetWidth;
                    el.classList.add("contact-reveal-active");
                    el.addEventListener(
                        "animationend",
                        function () {
                            el.classList.remove("contact-reveal-active");
                            el.style.animationDelay = "";
                        },
                        { once: true }
                    );
                })(targets[j], j);
            }
        });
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

        var copyBtn = document.getElementById("copy-phone-btn");
        if (copyBtn && copyTimer) {
            copyBtn.textContent = dict.contact_btn_copied;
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

        runOpeningReveal();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", boot);
    } else {
        boot();
    }
})();