(function () {
    var currentLang = "id";

    var translations = {
        id: {
            nav_home: "Beranda",
            nav_profile: "Profil",
            nav_schedule: "Jadwal",
            nav_album: "Album",
            nav_portal: "Portal",
            nav_contact: "Kontak",
            hero_subtitle: "Informatika",
            hero_desc:
                "Pusat informasi kelas, jadwal kuliah mingguan, direktori mahasiswa, dan arsip dokumentasi angkatan 2026 di Banjarmasin.",
            cta_view_schedule: "Lihat Jadwal",
            cta_class_profile: "Profil Kelas",
            album_open_btn: "Buka Album Kelas",
            album_archive_label: "ARSIP DOKUMENTASI • 2026",
            schedule_heading: "Jadwal Hari Ini",
            schedule_full_link: "Lihat Jadwal Lengkap",
            schedule_today_badge: "Hari Ini",
            schedule_empty_title: "Tidak Ada Perkuliahan Hari Ini",
            schedule_empty_desc:
                "Cek jadwal mata kuliah mingguan lengkap untuk hari berikutnya.",
            schedule_open_btn: "Buka Jadwal",
            about_heading: "Tentang Kelas TI 1D Reg BJM",
            about_p1:
                "TI 1D Reguler Banjarmasin merupakan kelas mahasiswa Program Studi Teknik Informatika angkatan 2026 di Universitas Islam Kalimantan Muhammad Arsyad Al Banjari (UNISKA MAB). Kami membangun lingkungan belajar yang saling mendukung dari ruang kuliah hingga praktik laboratorium.",
            about_p2:
                "Melalui portal portofolio ini, seluruh jadwal mata kuliah WITA, materi referensi, direktori anggota, serta arsip kegiatan terdokumentasi rapi agar koordinasi kelas selalu cepat dan terarah.",
            tag_collaborative: "Kolaboratif",
            tag_structured: "Terstruktur",
            tag_practice: "Berbasis Praktik",
            see_profile_btn: "Lihat Profil",
            portal_heading: "Akses Portal & Koordinasi Kelas",
            portal_desc:
                "Tautan SIAKAD, Google Drive materi kuliah, repositori kelas, dan saluran kontak resmi.",
            portal_open_btn: "Buka Portal",
            portal_contact_btn: "Hubungi Kami",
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
            nav_home: "Home",
            nav_profile: "Profile",
            nav_schedule: "Schedule",
            nav_album: "Album",
            nav_portal: "Portal",
            nav_contact: "Contact",
            hero_subtitle: "Informatics",
            hero_desc:
                "Class information hub, weekly lecture schedule, student directory, and 2026 cohort documentation archive in Banjarmasin.",
            cta_view_schedule: "View Schedule",
            cta_class_profile: "Class Profile",
            album_open_btn: "Open Class Album",
            album_archive_label: "DOCUMENTATION ARCHIVE • 2026",
            schedule_heading: "Today's Schedule",
            schedule_full_link: "View Full Schedule",
            schedule_today_badge: "Today",
            schedule_empty_title: "No Classes Scheduled Today",
            schedule_empty_desc:
                "Check the full weekly course schedule for upcoming days.",
            schedule_open_btn: "Open Schedule",
            about_heading: "About Class TI 1D Reg BJM",
            about_p1:
                "TI 1D Regular Banjarmasin is a 2026 cohort class in the Informatics Engineering Study Program at Universitas Islam Kalimantan Muhammad Arsyad Al Banjari (UNISKA MAB). We foster a supportive learning environment from lecture rooms to computer labs.",
            about_p2:
                "Through this portfolio portal, WITA course schedules, reference materials, member directory, and activity archives are neatly organized so class coordination stays fast and clear.",
            tag_collaborative: "Collaborative",
            tag_structured: "Structured",
            tag_practice: "Practice-Based",
            see_profile_btn: "See Profile",
            portal_heading: "Portal Access & Class Coordination",
            portal_desc:
                "SIAKAD links, Google Drive lecture materials, class repository, and official contact channels.",
            portal_open_btn: "Open Portal",
            portal_contact_btn: "Contact Us",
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
        currentLang = lang === "en" ? "en" : "id";
        var dict = translations[currentLang] || translations.id;
        document.documentElement.lang = currentLang;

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
            if (currentLang === "id") {
                btnId.className = "px-2.5 py-1.5 rounded-full bg-primary-hover text-surface font-mono text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary";
                btnEn.className = "px-2.5 py-1.5 rounded-full text-on-surface-variant hover:text-on-surface font-mono text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary";
                btnId.setAttribute("aria-pressed", "true");
                btnEn.setAttribute("aria-pressed", "false");
            } else {
                btnEn.className = "px-2.5 py-1.5 rounded-full bg-primary-hover text-surface font-mono text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary";
                btnId.className = "px-2.5 py-1.5 rounded-full text-on-surface-variant hover:text-on-surface font-mono text-mono-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary";
                btnEn.setAttribute("aria-pressed", "true");
                btnId.setAttribute("aria-pressed", "false");
            }
        }

        try {
            localStorage.setItem("ti1d_lang", currentLang);
        } catch (e) {}

        updateWitaClock();
    };

    window.toggleTheme = function () {
        var root = document.documentElement;
        var isDark = root.classList.toggle("dark");
        var icon = document.getElementById("theme-toggle-icon");
        var btn = document.getElementById("theme-toggle-btn");
        if (icon) icon.textContent = isDark ? "light_mode" : "dark_mode";
        if (btn)
            btn.setAttribute(
                "aria-label",
                isDark ? "Ubah ke mode terang" : "Ubah ke mode gelap",
            );
        try {
            localStorage.setItem("ti1d_theme", isDark ? "dark" : "light");
        } catch (e) {}
    };

    var coverflowEl = document.getElementById("album-coverflow");
    var albumSlides = [];
    if (coverflowEl && coverflowEl.getAttribute("data-slides")) {
        try {
            albumSlides = JSON.parse(coverflowEl.getAttribute("data-slides"));
        } catch (e) {
            albumSlides = [];
        }
    }
    var albumIndex = 0;

    function padTwo(num) {
        return num < 10 ? "0" + num : String(num);
    }

    function triggerAnim(el, className) {
        if (!el) {
            return;
        }
        el.classList.remove(
            "coverflow-anim-next",
            "coverflow-anim-prev",
            "coverflow-anim-side",
            "coverflow-anim-watermark"
        );
        void el.offsetWidth;
        el.classList.add(className);
    }

    window.rotateCoverflow = function (dir) {
        var total = albumSlides.length;
        if (total === 0) return;

        albumIndex = (albumIndex + dir + total) % total;
        var prevIdx = (albumIndex - 1 + total) % total;
        var nextIdx = (albumIndex + 1) % total;

        var activeImg = document.getElementById("coverflow-active-img");
        var prevImg = document.getElementById("coverflow-prev-img");
        var nextImg = document.getElementById("coverflow-next-img");
        var titleEl = document.getElementById("coverflow-title");
        var metaEl = document.getElementById("coverflow-meta");
        var counterEl = document.getElementById("album-counter");
        var watermarkEl = document.getElementById("album-watermark");

        if (activeImg) {
            activeImg.src = albumSlides[albumIndex].src;
            activeImg.alt = albumSlides[albumIndex].alt;
        }
        if (prevImg) prevImg.src = albumSlides[prevIdx].src;
        if (nextImg) nextImg.src = albumSlides[nextIdx].src;
        if (titleEl) titleEl.textContent = albumSlides[albumIndex].title;
        if (metaEl) metaEl.textContent = albumSlides[albumIndex].meta;
        if (counterEl) {
            counterEl.textContent =
                padTwo(albumIndex + 1) + " / " + padTwo(total);
        }
        if (watermarkEl) watermarkEl.textContent = padTwo(albumIndex + 1);

        var directionClass = dir >= 0 ? "coverflow-anim-next" : "coverflow-anim-prev";
        triggerAnim(activeImg, directionClass);
        triggerAnim(prevImg, "coverflow-anim-side");
        triggerAnim(nextImg, "coverflow-anim-side");
        triggerAnim(watermarkEl, "coverflow-anim-watermark");
    };

    function updateWitaClock() {
        var clockEl = document.getElementById("wita-realtime-clock");
        if (!clockEl) return;

        var now = new Date();
        try {
            var parts = new Intl.DateTimeFormat("id-ID", {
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

            clockEl.textContent = (
                map.weekday +
                " • " +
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
                " WITA"
            ).toUpperCase();
        } catch (e) {}
    }

    updateWitaClock();
    window.setInterval(updateWitaClock, 1000);

    // Premium Editorial Scroll & Staggered Reveal
    function initEditorialMotion() {
        var targets = document.querySelectorAll(
            "#beranda h1, #beranda p, #beranda .grid, #album-kelas .bg-surface, #jadwal-hari-ini article, #profil figure, #profil .flex-col, #portal .portal-editorial-card, #portal .anim-stack-card"
        );

        if (!targets.length) {
            return;
        }

        if (!("IntersectionObserver" in window)) {
            return;
        }

        for (var i = 0; i < targets.length; i++) {
            targets[i].classList.add("reveal-item");
            var delay = (i % 4) * 80;
            targets[i].style.transitionDelay = delay + "ms";
        }

        var observer = new IntersectionObserver(
            function (entries, obs) {
                for (var j = 0; j < entries.length; j++) {
                    if (entries[j].isIntersecting) {
                        entries[j].target.classList.add("is-visible");
                        obs.unobserve(entries[j].target);
                    }
                }
            },
            { threshold: 0.12, rootMargin: "0px 0px -32px 0px" }
        );

        for (var k = 0; k < targets.length; k++) {
            observer.observe(targets[k]);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initEditorialMotion);
    } else {
        initEditorialMotion();
    }

    // Efek Typing Huruf per Huruf untuk Judul Hero (TI 1D Reg BJM)
    function initHeroTyping() {
        var el = document.querySelector("#beranda .anim-typing-cursor");
        if (!el) {
            return;
        }

        var fullText = el.textContent.trim();
        var index = 0;
        el.textContent = "";

        function typeNext() {
            if (index < fullText.length) {
                el.textContent += fullText.charAt(index);
                index++;
                setTimeout(typeNext, 85);
            }
        }

        setTimeout(typeNext, 250);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initHeroTyping);
    } else {
        initHeroTyping();
    }

})();