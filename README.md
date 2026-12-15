# TI 1D Reg BJM — Portal Website Kelas

Website resmi kelas **TI 1D Reguler Banjarmasin** — Fakultas Teknologi Informasi, **Universitas Islam Kalimantan Muhammad Arsyad Al Banjari (UNISKA MAB) Banjarmasin**. Dibangun dengan arsitektur PHP Native yang ringan, responsif (*mobile-first*), dan bergaya visual *Liquid Glass* dengan *architectural grid*.

---

## Fitur Utama

* **Desain Konsisten & Responsif:** Antarmuka *floating pill liquid glass navbar*, *architectural grid*, serta dukungan penuh **Mode Terang & Mode Gelap** yang tersimpan di `localStorage`.
* **Dukungan Multi-Bahasa (ID / EN):** Peralihan bahasa Indonesia dan Inggris secara menyeluruh lintas halaman (termasuk format tanggal realtime WITA) dengan penyimpanan preferensi otomatis.
* **Halaman Lengkap:**
  * **Beranda & Profil:** Identitas angkatan, struktur kelas, dan ringkasan informasi TI 1D Reg BJM.
  * **Jadwal Kuliah (`pages/jadwal.php`):** Jam & tanggal realtime **WITA**, filter hari *swipeable* di mobile, penanda *Hari Ini*, dan tampilan jadwal berbasis `data/jadwal.json`.
  * **Album Dokumentasi (`pages/album.php`):** Pembacaan foto dinamis langsung dari `assets/images/album/` melalui `controller/album-controller.php`, galeri *3-card coverflow*, *touch swipe* di mobile, dan modal *lightbox*.
  * **Portal Kelas (`pages/portal.php`):** Direktori tautan resmi akademik (**SIA UNISKA**, **E-Learning Kampus**) serta saluran kelas (**Instagram `tiregd.id`**, **Saluran WhatsApp**).
  * **Kontak (`pages/contact.php`):** Informasi kontak resmi Ketua Kelas dengan tombol salin nomor sekali klik dan pintasan WhatsApp langsung.
* **Smooth Motion:** Animasi pembukaan (*opening reveal*), *stack*, *swap*, *flip*, dan *toggle* berbasis CSS `@keyframes` yang halus di Safari serta menghormati `prefers-reduced-motion`.
* **Keamanan Berlapis:** Perlindungan pada level aplikasi (`config/security.php`) dan level server (`.htaccess`) meliputi pemblokiran direktori internal, filter serangan query string, anti-eksekusi skrip di folder aset, dan *Security Headers* (CSP, HSTS, X-Frame-Options, Permissions-Policy, COOP/CORP).

---

## Teknologi yang Digunakan

| Lapisan | Teknologi |
| :--- | :--- |
| **Backend** | PHP Native 8.x |
| **Styling** | Tailwind CSS + Custom CSS modular per halaman |
| **Interaktivitas** | Vanilla JavaScript (zero-dependency) |
| **Tipografi & Ikon** | Plus Jakarta Sans, JetBrains Mono, Material Symbols Outlined |
| **Data** | JSON lokal & pembacaan direktori file sistem |
| **Server & Keamanan** | Apache `.htaccess` + `config/security.php` |

---

## Struktur Proyek

```text
.
├── assets/
│   ├── css/                  # Stylesheet khusus per halaman (jadwal.css, album.css, portal.css, contact.css, dll.)
│   ├── js/                   # Logika UI, i18n ID/EN, tema, & animasi per halaman
│   └── images/
│       └── album/            # Koleksi foto dokumentasi kelas (album-1.jpg, album-2.jpg, ...)
├── config/
│   ├── config.php            # Konfigurasi path, helper URL aset, & utilitas pembacaan JSON
│   └── security.php          # Helper sanitasi output (XSS) & proteksi aplikasi
├── controller/
│   └── album-controller.php  # Pemindai & pengelola daftar foto dari assets/images/album/
├── data/
│   ├── jadwal.json           # Data jadwal perkuliahan TI 1D Reg BJM
│   └── ...                   # File data JSON pendukung lainnya
├── includes/
│   ├── head.php              # Meta tag, konfigurasi Tailwind, font, & pemuat CSS halaman
│   ├── navbar.php            # Navigasi utama Liquid Glass + kontrol bahasa & tema
│   └── footer.php            # Footer terstruktur & saluran resmi kelas
├── pages/
│   ├── jadwal.php            # Halaman jadwal perkuliahan
│   ├── album.php             # Halaman album dokumentasi
│   ├── portal.php            # Halaman portal tautan resmi
│   ├── contact.php           # Halaman kontak & koordinasi kelas
│   └── ...                   # Halaman Beranda & Profil
├── .htaccess                 # Aturan keamanan server, header keamanan, & caching Apache
└── README.md                 # Dokumentasi proyek