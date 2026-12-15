# Design System & Blueprint — Web Portofolio TI 1D Reg BJM (v3.0)

**Proyek:** Redesign Web Portofolio Kelas TI 1D Reg BJM (v3.0)  
**Dokumen:** `docs/design.md`  
**Sinkronisasi:** `docs/prd.md` (Arsitektur PHP Native Modular — Pola *Regina Al Barakah Group*)  
**Tanggal:** 12 Desember 2026  
**Status:** Final Draft v3.0 (Light Editorial Canvas + Electric Blue & Lemon + Liquid Glass Mobile Dock)  

---

## 1. Arah Desain & Prinsip Anti-AI-Slop

Desain v3.0 mengadaptasi bahasa visual modern berbasis kanvas putih terang dengan garis grid arsitektural bertitik biru, aksen **Electric Blue** dan **Vivid Lemon**, serta blok *showcase* putih di atas bidang gradien biru–kuning. Pada layar *mobile*, navigasi utama menggunakan **Bottom Menu berbalut Liquid Glass** agar nyaman dijangkau ibu jari saat mahasiswa mengecek jadwal kuliah harian.

### Penyesuaian Referensi ke Identitas Kelas TI 1D Reg BJM
* **Tanpa elemen akun/login fiktif:** Ikon profil bundar di pojok kanan atas referensi diubah menjadi tombol pintasan **Jadwal Hari Ini** (atau **Kontak** pada mobile) karena autentikasi berada di luar *scope* PRD.
* **Konten nyata kelas:** Mockup layar HP pada *hero* tidak menampilkan profil Instagram fiktif, melainkan pratinjau langsung **Jadwal Kuliah Hari Ini** (atau foto dokumentasi kelas `assets/images/hero/bg-team.webp` yang bersih) berbingkai kartu putih dan aksen kuning lemon.
* **Satu nama baku:** Seluruh antarmuka, judul tab, dan metadata memakai nama konsisten **TI 1D Reg BJM**.

### Aturan Ketat Anti-AI-Slop
1. **Dilarang memakai dekorasi generator umum:** Tidak ada *dark mode* neon ungu/cyan, bola cahaya blur (*ambient glow orbs*) melayang acak di belakang kartu, ikon 3D/isometrik generik, atau ilustrasi vektor stok (`Programmer.svg` dihapus permanen).
2. **Gradien hanya di dalam blok struktural:** Gradien biru–cyan–kuning hanya digunakan sebagai wadah *showcase* bertepi tegas (seperti pada seksi *Galeri* dan *Highlight Kelas*), tidak dipakai sebagai warna teks H1 atau latar belakang tombol kecil.
3. **Fotografi asli kelas:** Seluruh visual kegiatan dan anggota wajib memakai foto asli berformat `.webp`. Bila foto belum tersedia, tampilkan bidang placeholder netral bertuliskan *"Foto menyusul"* tanpa gambar stok.
4. **Efek Liquid Glass terbatas pada Bottom Menu Mobile:** Jangan menempelkan `backdrop-filter` di semua kartu agar hierarki fokus tetap tajam dan performa gulir di smartphone tetap ringan.
5. **Bahasa natural Bahasa Indonesia:** Gunakan teks antarmuka yang langsung menjelaskan fungsi (*Lihat jadwal lengkap*, *Buka album*, *Kirim pesan*) tanpa slogan klise atau *Lorem Ipsum*.

---

## 2. Sistem Warna (*Color Tokens*)

Seluruh warna diukur untuk keterbacaan tinggi di layar HP (termasuk di luar ruangan) dengan kontras teks memenuhi standar WCAG AA (`≥ 4.5:1`).

```css
:root {
  /* Kanvas & Permukaan */
  --bg-canvas: #FFFFFF;                     /* Latar utama halaman (putih bersih) */
  --bg-subtle: #F5F8FC;                     /* Latar sekunder halus untuk bagian non-putih */
  --bg-surface: #FFFFFF;                    /* Kartu konten, panel jadwal, kontainer dalam */
  --bg-input: #F8FAFC;                      /* Kolom formulir kontak & pencarian */

  /* Warna Utama (Adaptasi Referensi Biru & Kuning Lemon) */
  --blue-primary: #0F7AE5;                  /* CTA utama, teks aksen, link (kontras > 4.5:1 dgn teks putih) */
  --blue-bright: #158BF5;                   /* Aksen grafis, judul H1 baris 1, titik grid, batas gradien */
  --blue-hover: #0B64BF;                    /* Hover tombol utama */
  --blue-soft: rgba(21, 139, 245, 0.10);    /* Latar badge/tag ringan */

  --lemon-primary: #EEF621;                 /* Highlight H1, pill menu aktif, tombol sekunder, badge "Hari Ini" */
  --lemon-hover: #DCE614;                   /* Hover tombol sekunder */
  --cyan-accent: #2CC8F8;                   /* Warna transisi atas blok showcase gradien */

  /* Gradien Struktural (Khusus Wadah Showcase & Banner) */
  --grad-showcase: linear-gradient(155deg, #158BF5 0%, #2CC8F8 48%, #EEF621 100%);
  --grad-soft-band: linear-gradient(135deg, #43D4FA 0%, #EEF621 100%);

  /* Tipografi */
  --text-primary: #1B2129;                  /* Judul gelap, teks di atas kuning lemon & putih */
  --text-secondary: #525D6B;                /* Paragraf, dosen, ruang kuliah (kontras 6.6:1 di putih) */
  --text-muted: #667282;                    /* Caption, metadata, domain tautan (kontras 4.8:1 di putih) */
  --text-on-blue: #FFFFFF;                  /* Teks di atas --blue-primary */

  /* Garis & Grid Arsitektural */
  --border-subtle: #E2E8F0;                 /* Pembatas kartu & baris standar */
  --border-strong: #CBD5E1;                 /* Batas kolom input */
  --grid-line: rgba(21, 139, 245, 0.18);    /* Garis grid tipis di kanvas putih */
  --grid-dot: #158BF5;                      /* Titik simpul 6x6px di perpotongan garis grid */

  /* Liquid Glass (Khusus Mobile Bottom Menu) */
  --glass-bg: rgba(255, 255, 255, 0.58);
  --glass-border: rgba(255, 255, 255, 0.72);
  --glass-specular: inset 0 1.5px 1px rgba(255, 255, 255, 0.92), inset 0 -1px 1px rgba(21, 139, 245, 0.12);
  --glass-shadow: 0 12px 32px rgba(27, 33, 41, 0.12), 0 2px 8px rgba(21, 139, 245, 0.10);

  /* Status Sistem (Khusus Validasi Formulir & Notifikasi) */
  --status-success: #15803D;
  --status-success-bg: #DCFCE7;
  --status-warning: #B45309;
  --status-warning-bg: #FEF3C7;
  --status-error: #DC2626;
  --status-error-bg: #FEE2E2;
  --focus-ring: rgba(15, 122, 229, 0.35);
}
```

### Aturan Penggunaan Warna
* **Teks di atas `--lemon-primary` (`#EEF621`)** wajib selalu memakai `--text-primary` (`#1B2129`), dilarang menggunakan teks putih.
* **Teks di atas `--blue-primary` (`#0F7AE5`)** wajib selalu memakai `--text-on-blue` (`#FFFFFF`).
* Warna `--status-error` dan `--status-success` hanya digunakan pada umpan balik formulir kontak (`pages/contact.php`) dan pesan sistem.

---

## 3. Tipografi (*Font Pairing, Scale & CSP*)

Dimuat satu kali secara terpusat di dalam `includes/head.php`:

```html
<link rel="preconnect" href="[https://fonts.googleapis.com](https://fonts.googleapis.com)">
<link rel="preconnect" href="[https://fonts.gstatic.com](https://fonts.gstatic.com)" crossorigin>
<link href="[https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap](https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap)" rel="stylesheet">
```

> **Catatan Keamanan (CSP di `config/security.php`):**
> Wajib izinkan domain Google Fonts agar tipografi tidak terblokir di produksi:
> * `style-src 'self' https://fonts.googleapis.com;`
> * `font-src 'self' https://fonts.gstatic.com;`

### Peran Font
* **Display, Judul & UI:** `'Plus Jakarta Sans', system-ui, -apple-system, sans-serif` (400–800) — bentuk huruf bulat-geometris yang bersih dan segar, cocok dengan gaya visual referensi.
* **Jam Kuliah, NPM & Kode Ruang:** `'JetBrains Mono', monospace` (500–600, dengan `font-variant-numeric: tabular-nums`) — menjaga keselarasan angka waktu (`08.00–10.30 WITA`) dan kode kelas.

| Elemen | Font & Bobot | Desktop | Mobile | Line-Height / Tracking |
| :--- | :--- | :--- | :--- | :--- |
| **Hero Display (`H1`)** | Plus Jakarta Sans 800 | `clamp(2.5rem, 5vw, 3.75rem)` | `2.125rem` (34px) | `1.10` / `-0.03em` |
| **Section Title (`H2`)** | Plus Jakarta Sans 700 | `2rem` (32px) | `1.5rem` (24px) | `1.20` / `-0.02em` |
| **Card Title (`H3`)** | Plus Jakarta Sans 700 | `1.125rem` (18px) | `1.0625rem` (17px) | `1.30` / `-0.01em` |
| **Body Text** | Plus Jakarta Sans 400 | `1rem` (16px) | `0.9375rem` (15px) | `1.60` / `0` |
| **Nav & Button** | Plus Jakarta Sans 600 | `0.9375rem` (15px) | `0.875rem` (14px) | `1.20` / `0` |
| **Jam / NPM / Meta** | JetBrains Mono 500 | `0.8125rem` (13px) | `0.75rem` (12px) | `1.30` / `+0.02em` |

### Ciri Khas Tipografi Hero
* Baris pertama judul utama berwarna `--blue-bright` (`TI 1D Reg BJM`).
* Baris kedua berwarna `--text-primary` dengan kata kunci terakhir dibungkus latar sorotan `--lemon-primary` (`padding: 2px 14px; border-radius: 12px;`)—mengadopsi langsung gaya *highlight* pada referensi tanpa berlebihan di judul-judul halaman lain.
* Format waktu Indonesia: **`08.00–10.30 WITA`**; format tanggal: **`Sabtu, 12 Desember 2026`**.

---

## 4. Grid Arsitektural, Spasi & Geometri

* **Container Max-Width:** `1200px` (`margin: 0 auto`).
* **Horizontal Padding:** `28px` (desktop), `16px` (mobile).
* **Section Spacing:** `80px` (desktop), `56px` (mobile).
* **Bottom Clearance Mobile (`< 768px`):** Tambahkan `padding-bottom: calc(96px + env(safe-area-inset-bottom));` pada elemen `<footer>` agar konten paling bawah tidak tertutup oleh *Liquid Glass Bottom Menu*.
* **Garis Grid & Titik Simpul (Ciri Khas Referensi):**
  * Pada kanvas putih (khususnya bagian *Hero* dan *Header Halaman*), tampilkan garis pemisah vertikal/horizontal tipis `1px solid var(--grid-line)` dengan titik lingkaran kecil `6px × 6px` berwarna `--grid-dot` di titik perpotongan struktural.
  * Di layar mobile (`< 768px`), kurangi kerapatan garis grid menjadi bingkai tepi halus saja agar layar kecil tetap bersih.
* **Hierarki Border Radius:**
  * Kontainer bingkai putih di dalam blok gradien: `28px`
  * Kartu konten (Jadwal, Profil, Album, Portal, Form): `20px`
  * Highlight kata H1 & Input formulir: `12px`
  * Tombol CTA, Filter Hari, Pill Menu Aktif, & Liquid Glass Bottom Dock: `9999px` (kapsul penuh)

---

## 5. Spesifikasi Komponen Global & Utilitas

### A. Bilah Navigasi Atas — Desktop (`includes/navbar.php`, `≥ 768px`)
* Menempel rapi di bagian atas (`position: sticky; top: 0; z-index: 40;`), latar `rgba(255, 255, 255, 0.92)` dengan garis bawah `1px solid var(--border-subtle)`.
* **Kiri:** Lencana/logo kelas berbentuk pil persegi membulat biru (`--blue-primary`, radius `12px`) memuat logo dari `assets/images/brand/` + teks **TI 1D Reg BJM**.
* **Tengah-Kiri:** 6 tautan utama sesuai PRD (**Beranda**, **Profil**, **Jadwal**, **Album**, **Portal**, **Kontak**). Tautan halaman aktif otomatis dibungkus pil `--lemon-primary` berteks `--text-primary` (bobot 600) dengan atribut `aria-current="page"`.
* **Kanan:** Tombol bundar aksen kuning-berpinggir-biru (`44px × 44px`, latar `--lemon-primary`, border `3px solid var(--blue-bright)`) sebagai pintasan cepat ke **Jadwal Hari Ini** (bukan tombol login/akun).

### B. Bottom Menu Mobile — Liquid Glass (`includes/navbar.php`, `< 768px`)
Komponen navigasi utama perangkat *smartphone* yang dirancang mengikuti prinsip **Liquid Glass** (jernih, memiliki pantulan tepi optik, dan ramah jangkauan jempol):

* **Posisi & Bentuk:** Mengambang di bagian bawah layar (`position: fixed; bottom: calc(14px + env(safe-area-inset-bottom)); left: 16px; right: 16px; max-width: 420px; margin: 0 auto; z-index: 60; border-radius: 9999px;`).
* **Material Liquid Glass:**
  ```css
  .mobile-bottom-nav {
    background: var(--glass-bg);
    backdrop-filter: blur(22px) saturate(185%);
    -webkit-backdrop-filter: blur(22px) saturate(185%);
    border: 1px solid var(--glass-border);
    box-shadow: var(--glass-specular), var(--glass-shadow);
    padding: 6px;
  }

  /* Fallback aman bila browser tidak mendukung backdrop-filter */
  @supports not ((backdrop-filter: blur(1px)) or (-webkit-backdrop-filter: blur(1px))) {
    .mobile-bottom-nav {
      background: rgba(255, 255, 255, 0.96);
      border: 1px solid var(--border-subtle);
    }
  }
  ```
* **Susunan 5 Tab Utama (Target Sentuh ≥ `44 × 44px`):**
  1. **Beranda** (`pages/home.php`)
  2. **Jadwal** (`pages/jadwal.php`)
  3. **Profil** (`pages/profil.php`)
  4. **Album** (`pages/album.php`)
  5. **Portal** (`pages/portal.php`)
* **Akses Halaman Kontak di Mobile:** Pada layar `< 768px`, bilah atas tetap tampil ringkas berisi identitas **TI 1D Reg BJM** di kiri dan tombol kapsul/bundar **Kontak** di kanan, sehingga seluruh 6 halaman PRD dapat diakses dalam 1 ketukan tanpa memadatkan *bottom bar*.
* **Indikator Tab Aktif:** Item aktif di dalam *Liquid Glass* dibungkus pil bagian dalam berwarna `--lemon-primary` (atau `--blue-soft` dengan ikon & teks `--blue-primary`, bobot 600) yang terasa menyatu dengan kaca; item non-aktif berwarna `--text-secondary`.

### C. Sistem Tombol (*Buttons*)
* **Primary Button (Biru):** Latar `--blue-primary`, teks `--text-on-blue` (600), radius `9999px`, padding `12px 24px`, hover ke `--blue-hover`.
* **Secondary Button (Kuning + Chevron Biru):** Latar `--lemon-primary`, teks `--text-primary` (600), radius `9999px`, padding `8px 10px 8px 22px`, disertai lingkaran ikon panah kanan (`28px × 28px`, latar `--blue-primary`, panah putih) di ujung kanan—mengadopsi ciri khas tombol sekunder pada referensi.
* **Showcase CTA Button (Biru + Chevron Kuning):** Khusus tombol aksi di dalam blok *showcase* (contoh: *Lihat Album Lengkap*), memakai latar `--blue-primary`, teks putih, dan lingkaran panah kanan berwarna `--lemon-primary` berikon `--text-primary`.
* **Fokus Keyboard:** `:focus-visible { outline: 3px solid var(--blue-primary); outline-offset: 2px; }` pada seluruh tombol, tab, dan tautan.

### D. Blok Showcase Gradien Biru–Kuning (*Signature Band*)
* Bagian khusus untuk menonjolkan konten visual penting (seperti pratinjau **Album Dokumentasi** atau **Highlight Jadwal** di Beranda).
* Bidang luar memakai latar `--grad-showcase` (penuh lebar layar atau radius `28px` di dalam kontainer) yang membungkus panel dalam berwarna `--bg-surface` (`#FFFFFF`, radius `28px`, padding `28px` desktop / `18px` mobile).
* Menjaga keterbacaan teks tetap setinggi mungkin karena teks & kartu utama tetap duduk di atas permukaan putih bersih.

### E. Tab Filter Hari, Kartu Jadwal & Empty State (`pages/jadwal.php`)
* **Tab Filter Hari:** Baris tombol kapsul (*Semua, Senin–Sabtu*, dapat digulir horizontal di mobile tanpa *scrollbar* yang memicu *overflow* halaman).
  * *Aktif:* latar `--blue-primary`, teks putih (600).
  * *Non-aktif:* latar `--bg-surface`, border `1px solid var(--border-subtle)`, teks `--text-secondary`.
* **Kartu Jadwal:** Latar `--bg-surface`, radius `20px`, border `1px solid var(--border-subtle)`, padding `20px`.
  * Kolom jam di kiri/atas memakai pil `JetBrains Mono` berlatar `--blue-soft` teks `--blue-primary` (misal `08.00–10.30 WITA`).
  * Mata kuliah aktif pada hari ini ditandai border `2px solid var(--blue-primary)` dan pil kecil **`Hari Ini`** berlatar `--lemon-primary` teks `--text-primary`.
  * Waktu aktif disinkronkan menggunakan zona waktu **`Asia/Makassar` (WITA)** dari `controller/jadwal-controller.php` dan `assets/js/jadwal.js`.
* **Empty State (Hari Libur):** Panel putih berbingkai `1px dashed var(--border-strong)` (radius `20px`) berisi judul *"Tidak Ada Jadwal Kuliah"*, keterangan singkat, dan tombol pintasan ke jadwal hari kuliah berikutnya.

### F. Profil, Pengurus & Direktori Anggota (`pages/profil.php`)
* **Pengurus Inti:** Kartu sorotan bersih berlatar `--bg-surface` dengan bingkai atas aksen `--blue-primary` / `--lemon-primary`, foto rasio `1:1` (`object-fit: cover; object-position: top;`), nama, jabatan, dan NPM (`JetBrains Mono`).
* **Direktori Anggota:** Kolom pencarian nama/NPM di bagian atas (`--bg-input`, radius `12px`, `<label>` terlihat), diikuti grid 4 kolom (desktop) / 2 kolom (mobile) dari `data/anggota.json` dengan foto rasio `3:4` (`object-position: top`).

### G. Grid Album & Modal Lightbox (`pages/album.php`)
* Filter kategori kapsul (*Semua, Kuliah, Kebersamaan, Acara Kampus*).
* Grid 3 kolom (desktop) / 2 kolom (mobile) di dalam panel bersih dari `data/album.json` dan `assets/images/album/*.webp`. Keterangan kegiatan dan tanggal diletakkan rapi di **bawah** foto agar wajah pada foto tidak tertutup teks.
* **Lightbox:** Latar `rgba(27, 33, 41, 0.90)` dengan `backdrop-filter: blur(8px)` (`z-index: 100`), foto terpusat (`max-width: 92vw; max-height: 80vh; border-radius: 16px; object-fit: contain;`), keterangan & tanggal di bawah foto, tombol **Tutup**, **Sebelumnya**, dan **Berikutnya** (`≥ 44 × 44px`), serta dukungan tombol keyboard (`Escape`, `ArrowLeft`, `ArrowRight`).

### H. Daftar Tautan Portal (`pages/portal.php`)
* Dikelompokkan menjadi 3 kategori (*Akademik Kampus*, *Materi & Repositori*, *Media Sosial & Utilitas*).
* Tiap tautan berupa kartu datar (`--bg-surface`, radius `20px`, border `1px solid var(--border-subtle)`) berisi judul, deskripsi 1–2 baris, nama domain tujuan (`JetBrains Mono`, `--text-muted`), dan indikator panah buka tab baru di kanan.
* Wajib menyertakan atribut keamanan `target="_blank" rel="noopener noreferrer"`.

### I. Formulir Kontak & Validasi (`pages/contact.php`)
* Kolom: **Nama Lengkap**, **Email atau WhatsApp**, **Subjek**, **Pesan** (`textarea`), ditambah kolom *honeypot* tersembunyi untuk `controller/contact-controller.php`.
* Label selalu terlihat di atas kolom (`--text-primary`, 600). Input memakai `--bg-input`, border `1px solid var(--border-strong)`, radius `12px`, padding `12px 14px`.
* **Focus State:** `border-color: var(--blue-primary); box-shadow: 0 0 0 3px var(--focus-ring);`.
* **Error State:** `border-color: var(--status-error)` dengan pesan galat spesifik tepat di bawah kolom terhubung via `aria-describedby`.
* **Alert Banner:** Kotak notifikasi berlatar `--status-success-bg` atau `--status-error-bg` bertepi kiri `4px` sewarna status. Tombol kirim berubah ke status `disabled` (**Mengirim...**) saat pengiriman berlangsung.

### J. Footer (`includes/footer.php`)
* Latar `--bg-subtle` dipisahkan garis atas `1px solid var(--border-subtle)`.
* Berisi lencana identitas **TI 1D Reg BJM**, tautan ke 6 halaman utama, kanal resmi kelas (Instagram, Email, Lokasi UNISKA MAB Banjarmasin), dan baris kredit pengembang.

---

## 6. Blueprint Seluruh 7 Halaman (Sinkron PRD)

| Halaman & File | CSS & JS Terkait | Susunan Konten Utama |
| :--- | :--- | :--- |
| **Opening** (`index.php`) | `opening.css`, `opening.js` | Layar pembuka super ringan berlatar kanvas putih + garis grid tipis bertitik biru, judul **TI 1D Reg BJM**, tombol pil biru **Masuk ke Beranda**, dan pintasan langsung ke **Jadwal Kuliah** (transisi cepat agar tidak menghambat akses harian). |
| **Beranda** (`pages/home.php`) | `style.css`, `home.css`, `script.js` | 1. Hero 2 kolom (kiri: judul biru + highlight kuning, bio singkat kelas, 2 tombol CTA pil; kanan: kartu/mockup pratinjau **Jadwal Hari Ini** + aksen bingkai kuning di atas kanvas grid bertitik biru).<br>2. **Blok Showcase Gradien Biru–Kuning** berisi panel putih 3 kartu **Akses Cepat & Sorotan Album Terbaru** (tombol pil biru *Buka Album*).<br>3. **Ringkasan Jadwal Hari Ini** dinamis dari `data/jadwal.json`.<br>4. **Profil Singkat & Nilai Kelas** + foto kebersamaan `assets/images/hero/bg-team.webp` (`16:9`, radius `20px`).<br>5. **Blok Gradien Lembut Bawah** untuk pintasan **Portal & Kontak Kelas**. |
| **Profil** (`pages/profil.php`) | `style.css`, `profil.css`, `profil.js` | Header profil di atas grid tipis + foto kelas, Visi & Misi (2 kolom), Struktur Pengurus Inti, dan Direktori Anggota dari `data/anggota.json` lengkap dengan kolom pencarian. |
| **Jadwal** (`pages/jadwal.php`) | `style.css`, `jadwal.css`, `jadwal.js` | Header + penanda tanggal hari ini (WITA), baris tab filter hari (*Semua, Senin–Sabtu*), daftar kartu jadwal dari `data/jadwal.json` dengan highlight kuning **Hari Ini**, serta *empty state* untuk hari libur. |
| **Album** (`pages/album.php`) | `style.css`, `album.css`, `album.js` | Header album + filter kategori kapsul, grid dokumentasi foto WebP dari `data/album.json` dalam bingkai bersih (teks di bawah foto), dan modal *lightbox* layar penuh. |
| **Portal** (`pages/portal.php`) | `style.css`, `portal.css`, `portal.js` | Header portal dan 3 kelompok kartu tautan cepat (*Akademik Kampus*, *Materi & Repositori*, *Media Sosial & Utilitas*) dengan indikator domain & link eksternal aman. |
| **Kontak** (`pages/contact.php`) | `style.css`, `contact.css`, `contact.js` | Layout 2 kolom (bertumpuk di mobile): kiri saluran resmi kelas (Instagram, email, alamat UNISKA MAB Banjarmasin); kanan kartu formulir pesan tervalidasi oleh `controller/contact-controller.php`. |

---

## 7. Foto, Motion, Responsif & Aksesibilitas

* **Format & Optimasi Foto:**
  * Seluruh foto asli disimpan dalam format `.webp` (target `< 200 KB`), wajib memiliki atribut `alt` deskriptif.
  * Terapkan `loading="lazy"` pada seluruh foto di bawah lipatan (Album, Direktori Anggota, galeri Beranda); gunakan `loading="eager"` khusus foto utama di atas lipatan.
  * Folder `assets/images/brand/` khusus menyimpan logo transparan kelas/kampus, `favicon.svg`, `apple-touch-icon.png`, dan `og-image.webp` (`1200 × 630px`).
* **Performa Animasi:**
  * Dilarang menggunakan `transition: all`; tentukan properti secara eksplisit:
    ```css
    transition: transform 200ms cubic-bezier(0.22, 1, 0.36, 1),
                background-color 180ms ease,
                border-color 180ms ease,
                opacity 180ms ease;
    ```
  * Wajib hormati preferensi pengurangan gerak pengguna:
    ```css
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
        scroll-behavior: auto !important;
      }
    }
    ```
* **Responsif & Aksesibilitas:**
  * Wajib lulus uji tanpa *horizontal scroll* pada `360px`, `390px`, `768px`, dan `1440px`.
  * Satu `<h1>` per halaman, landmark semantik (`header`, `nav`, `main`, `footer`), tautan *skip-to-content*, dan navigasi penuh lewat keyboard.

---

## 8. Daftar Periksa Implementasi Sebelum Coding

- [ ] Pasang seluruh variabel `:root` (termasuk token `--grad-showcase` dan `--glass-*`) di `assets/css/style.css`.
- [ ] Muat `Plus Jakarta Sans` dan `JetBrains Mono` di `includes/head.php`, lalu masukkan domain Google Fonts ke whitelist CSP di `config/security.php`.
- [ ] Implementasikan `includes/navbar.php` dengan dua mode responsif: Bilah Atas Desktop (`≥ 768px`) dan **Liquid Glass Bottom Menu** Mobile (`< 768px`) lengkap dengan *fallback* `@supports` dan `safe-area-inset-bottom`.
- [ ] Pastikan `<footer>` memiliki jarak bawah ekstra di mobile agar tidak tertutup *Liquid Glass Bottom Menu*.
- [ ] Konversi seluruh foto hero dan dokumentasi ke `.webp` tanpa menyertakan ilustrasi stok (`Programmer.svg` sudah dihapus).
- [ ] Uji keterbacaan jadwal kuliah, kontras warna kuning lemon/biru, dan uji bebas *horizontal overflow* di `360px`, `390px`, `768px`, dan `1440px`.