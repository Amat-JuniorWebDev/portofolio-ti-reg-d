# AGENTS.md — Standar Teknis, Arsitektur, & Aturan Eksekusi
## Redesign Web Portofolio Kelas TI 1D Reg BJM (v3.0)

**Dokumen:** `docs/agents.md`  
**Sinkronisasi:** `docs/prd.md` (v1.2) & `docs/design.md` (v3.0)  
**Arsitektur Acuan:** PHP Native Modular (Pola *Regina Al Barakah Group*)  
**Target Deploy:** Lokal (XAMPP / Apache) & Produksi (GitHub → Vercel via `vercel.json`)  
**Tanggal:** 13 Desember 2026  

---

## 1. Peran & Aturan Utama Agent / Developer

Setiap perubahan kode pada repositori ini wajib mematuhi dokumen acuan secara berurutan:
1. **`docs/prd.md`** — sumber kebenaran untuk ruang lingkup (*scope*), fitur, halaman, dan struktur direktori.
2. **`docs/design.md`** — sumber kebenaran untuk token warna, tipografi, grid arsitektural, *Liquid Glass Bottom Menu*, dan aturan anti-*AI slop*.
3. **`docs/agents.md`** — panduan teknis implementasi, keamanan PHP Native, kontrak data JSON, dan standar *deployment*.

### Batasan Keras (*Hard Constraints*)
* **Dilarang menambah framework berat** (Laravel, CodeIgniter, React, Vue, Bootstrap, jQuery) atau database MySQL/MariaDB. Stack dikunci pada **PHP Native, HTML5 Semantik, CSS3 Modular, Vanilla JavaScript, dan JSON**.
* **Dilarang mengembalikan fitur yang sudah dihapus dari PRD v1.2:**
  * Tidak ada formulir kontak dan tidak ada `controller/contact-controller.php`.
  * Tidak ada direktori individu mahasiswa dan tidak ada `data/anggota.json`.
  * Tidak ada kategori *Materi & Repositori* pada halaman Portal.
  * Tidak ada sistem login, autentikasi, CMS admin, *live chat*, atau fitur AI.
  * Tidak ada aset lama `Programmer.svg` maupun `bg-team.jpg`.
* **Dilarang memakai pola *AI slop*:** Tidak ada tema gelap neon, *glow orbs* melayang, ilustrasi vektor stok generik, teks putih di atas warna kuning (`#E8F014`), atau *glassmorphism* pada kartu konten biasa (efek *Liquid Glass* eksklusif hanya untuk *Mobile Bottom Menu* dan *backdrop* ringan di Lightbox).
* **Konsistensi identitas kelas:** Selalu gunakan penulisan baku **`TI 1D Reg BJM`** di seluruh judul, navbar, footer, dan metadata.

---

## 2. Peta Struktur Direktori & Pemetaan Aset Aktual

Seluruh nama file dan folder wajib menggunakan **huruf kecil dan tanda hubung (`kebab-case`)** agar tidak memicu error *case-sensitive* saat di-deploy dari macOS ke server Linux/Vercel.

```text
portofolio-ti-reg-d/
├── docs/
│   ├── prd.md                     # Spesifikasi fitur & scope (v1.2)
│   ├── design.md                  # Sistem desain & token CSS (v3.0)
│   └── agents.md                  # Panduan teknis & aturan eksekusi (file ini)
├── config/                        # [BLOKIR AKSES PUBLIK]
│   ├── config.php                 # BASE_URL dinamis, zona waktu WITA, & meta default
│   └── security.php               # HTTP Security Headers, helper e(), & path guard
├── controller/                    # [BLOKIR AKSES PUBLIK]
│   └── jadwal-controller.php      # Pembacaan, validasi, & filter data/jadwal.json
├── includes/                      # [BLOKIR AKSES PUBLIK]
│   ├── head.php                   # <head>, meta dinamis, OG tags, font, CSS
│   ├── navbar.php                 # Bilah atas desktop & Liquid Glass bottom dock mobile
│   └── footer.php                 # Footer global + bottom safe-area mobile
├── pages/
│   ├── home.php                   # Beranda utama
│   ├── profil.php                 # Visi-misi, grafik struktur (Ketua & Wakil), 2 foto kelas
│   ├── jadwal.php                 # Jadwal kuliah mingguan + filter hari (WITA)
│   ├── album.php                  # Galeri dokumentasi WebP + filter kategori + Lightbox
│   ├── portal.php                 # 2 kategori: Akademik Kampus & Media Sosial
│   └── contact.php                # 3 saluran langsung (Ketua, Dosen, Kolaborasi IT)
├── data/
│   ├── jadwal.json                # Sumber data mata kuliah mingguan
│   └── album.json                 # Metadata galeri dokumentasi (termasuk 4 foto terbaru Beranda)
├── assets/
│   ├── animations/                # Ilustrasi animasi Lottie (.json) & vektor (.svg)
│   ├── css/
│   │   ├── style.css              # Token :root, reset, grid arsitektural, navbar, footer
│   │   ├── opening.css
│   │   ├── home.css
│   │   ├── profil.css
│   │   ├── jadwal.css
│   │   ├── album.css
│   │   ├── portal.css
│   │   └── contact.css
│   ├── js/
│   │   ├── script.js              # Navigasi mobile, sheet "Lainnya", utilitas global
│   │   ├── opening.js
│   │   ├── jadwal.js
│   │   ├── album.js
│   │   ├── profil.js
│   │   ├── portal.js
│   │   └── contact.js
│   └── images/
│       ├── brand/
│       │   ├── logo-kelas.png     # Logo resmi kelas TI 1D Reg BJM (Navbar, Footer, Favicon)
│       │   ├── logo-kampus.png    # Logo resmi UNISKA MAB (Profil, Opening, Footer)
│       │   └── og-image.webp      # Gambar pratinjau tautan 1200x630px (opsional/menyusul)
│       ├── hero/
│       │   ├── profil-1.webp      # Foto bersama kelas universal 1 (Profil & opsional Hero)
│       │   └── profil-2.webp      # Foto bersama kelas universal 2 (Profil)
│       └── album/                 # Seluruh foto kegiatan (.webp < 200 KB)
├── index.php                      # Entry point / halaman pembuka ringan (opening)
├── .htaccess                      # Konfigurasi Apache lokal (XAMPP)
├── vercel.json                    # Konfigurasi produksi Vercel (runtime PHP, routes, headers)
├── .gitignore
└── README.md
```

### Aturan Penempatan Aset Gambar & Animasi
* **`assets/images/brand/`:** Khusus `logo-kelas.png`, `logo-kampus.png`, dan `og-image.webp`. Jangan mencampur foto dokumentasi ke sini.
* **`assets/images/hero/`:** Hanya memuat `profil-1.webp` dan `profil-2.webp` (tanpa `bg-team`).
* **`assets/images/album/`:** Seluruh foto kegiatan dalam format `.webp` (`< 200 KB`). Empat foto pratinjau *Dokumentasi Terbaru* di Beranda (`pages/home.php`) **wajib mengambil 4 entri terbaru dari `data/album.json`** (tidak menduplikasi file ke `hero/`).
* **`assets/animations/`:** Khusus file Lottie `.json` (< 100 KB per file) atau animasi `.svg` ringan. Wajib memberi atribut `aria-hidden="true"` jika dekoratif dan menghormati `@media (prefers-reduced-motion: reduce)`.

---

## 3. Arsitektur PHP Native & Konfigurasi Global

### 3.1 `config/config.php`
* Definisikan konstanta proyek secara terpusat:
  * `APP_NAME` = `'TI 1D Reg BJM'`
  * `APP_TAGLINE` = `'Web Portofolio Kelas Teknik Informatika 1D Reguler Banjarmasin — UNISKA MAB'`
  * `ROOT_PATH` = `dirname(__DIR__)` (basis path filesystem agar aman di XAMPP maupun Vercel)
  * `BASE_URL` = deteksi otomatis (kosong `''` saat di produksi Vercel `https://domain.vercel.app`, atau `'/portofolio-ti-reg-d'` saat di sub-folder XAMPP lokal).
* Set zona waktu server secara eksplisit:
  ```php
  date_default_timezone_set('Asia/Makassar'); // WITA
  ```
* Sediakan helper URL standar:
  ```php
  function asset_url(string $path): string {
      return rtrim(BASE_URL, '/') . '/assets/' . ltrim($path, '/');
  }

  function page_url(string $slug = ''): string {
      $clean = ltrim($slug, '/');
      return rtrim(BASE_URL, '/') . '/' . $clean;
  }
  ```

### 3.2 `config/security.php`
Dipanggil paling awal di setiap entry point (`index.php` dan semua `pages/*.php`) sebelum ada output HTML:

1. **HTTP Security Headers wajib:**
   * `X-Content-Type-Options: nosniff`
   * `X-Frame-Options: SAMEORIGIN`
   * `Referrer-Policy: strict-origin-when-cross-origin`
   * `Permissions-Policy: camera=(), microphone=(), geolocation=()`
   * `Content-Security-Policy` (ketat, izinkan Google Fonts & pemutar Lottie bila perlu):
     ```text
     default-src 'self';
     script-src 'self' [https://unpkg.com](https://unpkg.com) [https://cdnjs.cloudflare.com](https://cdnjs.cloudflare.com);
     style-src 'self' [https://fonts.googleapis.com](https://fonts.googleapis.com) 'unsafe-inline';
     font-src 'self' [https://fonts.gstatic.com](https://fonts.gstatic.com);
     img-src 'self' data:;
     connect-src 'self';
     frame-ancestors 'self';
     base-uri 'self';
     form-action 'self';
     ```
     *(Catatan: Hapus `'unsafe-inline'` pada `style-src` jika tidak ada inline style; hapus domain CDN di `script-src` jika library Lottie di-host lokal di `assets/js/`.)*
2. **Helper Sanitasi Output XSS (`e()`):**
   ```php
   function e(string $value): string {
       return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
   }
   ```
   Seluruh teks yang dibaca dari file JSON (`jadwal.json`, `album.json`) atau variabel PHP **wajib** dicetak menggunakan `<?= e($var) ?>`.
3. **Pembacaan JSON Aman (`read_json_file()` + `realpath` guard):**
   * Pastikan file berada di dalam `ROOT_PATH . '/data/'` menggunakan `realpath()`.
   * Kembalikan array kosong `[]` dengan penanganan error bersih jika file hilang atau JSON tidak valid (tidak boleh menampilkan *PHP fatal error/stack trace* ke pengguna).
4. **Validasi Metode HTTP:**
   * Karena seluruh halaman bersifat *read-only* (tanpa formulir POST), batasi halaman agar hanya menerima metode `GET` dan `HEAD` (balas HTTP `405 Method Not Allowed` untuk metode lain).

### 3.3 Komponen Global (`includes/`)
* **`includes/head.php`:** Menerima variabel per halaman (`$pageTitle`, `$pageDescription`, `$pageCss`, `$activePage`), memuat `Plus Jakarta Sans` (Google Fonts), `style.css`, file CSS khusus halaman, favicon (`logo-kelas.png`), dan meta Open Graph (`og:title`, `og:description`, `og:image`).
* **`includes/navbar.php`:**
  * **Desktop (`>= 768px`):** Bilah atas *sticky* dengan logo kelas (`logo-kelas.png` + `TI 1D Reg BJM`) dan 6 tautan (**Beranda**, **Profil**, **Jadwal**, **Album**, **Portal**, **Kontak**). Menu aktif otomatis berdasarkan `$activePage` mendapat kelas aktif (pil kuning `#E8F014`, teks `#161A1E`, `aria-current="page"`).
  * **Mobile (`< 768px`):** Top bar ringkas berisi identitas kelas + **Floating Liquid Glass Bottom Menu** dengan 5 slot (**Beranda**, **Jadwal**, **Profil**, **Album**, **Lainnya** → membuka lembaran *Liquid Glass* berisi **Portal** dan **Kontak**).
* **`includes/footer.php`:** Memuat identitas kelas & kampus, tautan 6 halaman, informasi ringkas UNISKA MAB Banjarmasin, serta `padding-bottom: 104px` di layar mobile agar tidak tertutup *bottom dock*.

---

## 4. Kontrak Skema Data JSON (`data/`)

### 4.1 `data/jadwal.json`
```json
{
  "semester": "Ganjil 2026/2027",
  "timezone": "Asia/Makassar",
  "jadwal": [
    {
      "hari": "Senin",
      "jam_mulai": "08.00",
      "jam_selesai": "10.30",
      "mata_kuliah": "Algoritma & Pemrograman I",
      "sks": 3,
      "ruang": "Lab Komputer 2",
      "dosen": "Nama Dosen Pengampu"
    }
  ]
}
```
* `controller/jadwal-controller.php` membaca file ini, menentukan hari ini berdasarkan `date('N')` (WITA), mengembalikan daftar jadwal per hari, daftar jadwal hari ini untuk Beranda (`pages/home.php`), dan data hari kuliah terdekat untuk *empty state*.

### 4.2 `data/album.json`
```json
{
  "kategori": ["Semua", "Kuliah", "Kebersamaan", "Acara Kampus"],
  "items": [
    {
      "id": "alb-001",
      "judul": "Praktikum Basis Data",
      "kategori": "Kuliah",
      "tanggal": "2026-10-14",
      "tanggal_tampil": "14 Oktober 2026",
      "file": "praktikum-basis-data.webp",
      "alt": "Mahasiswa kelas TI 1D Reg BJM mengikuti praktikum basis data di laboratorium komputer"
    }
  ]
}
```
* Urutkan berdasarkan `tanggal` terbaru (`descending`).
* `pages/home.php` mengambil maksimal **4 item terbaru** untuk seksi *Dokumentasi Terbaru*.
* `pages/album.php` menampilkan seluruh item lengkap dengan filter kategori dan modal *Lightbox*.

---

## 5. Spesifikasi Fungsional per Halaman (Sinkron PRD v1.2)

| Halaman | Aturan Implementasi Wajib |
| :--- | :--- |
| **`index.php`** (Opening) | Layar pembuka ringan di atas kanvas grid `#F9FBFD`, mendukung 1 animasi ringan dari `assets/animations/`, tombol **Masuk ke Beranda** dan pintasan langsung **Lihat Jadwal** agar tidak memperlambat akses harian. |
| **`pages/home.php`** (Beranda) | Hero 2 kolom (kiri: judul biru + sorotan kuning, bio singkat, 2 CTA pil; kanan: visual utama menggunakan animasi Lottie/SVG, `profil-1.webp`, atau pratinjau jadwal sesuai keputusan final), **Jadwal Hari Ini** dalam bingkai gradien terstruktur, 3 kartu akses cepat, 4 foto terbaru dari `data/album.json`, dan footer. |
| **`pages/profil.php`** (Profil) | Identitas kelas + `logo-kampus.png` & `logo-kelas.png`, Visi & Misi (2 kolom), **Grafik Struktur Pengurus Kelas** yang hanya memuat **nama Ketua Kelas** dan **nama Wakil Ketua Kelas** (**tanpa NIM dan tanpa foto**), serta **2 foto bersama kelas secara universal** (`assets/images/hero/profil-1.webp` & `profil-2.webp`). **Dilarang membuat direktori individu atau kolom pencarian mahasiswa.** |
| **`pages/jadwal.php`** (Jadwal) | Header + tanggal WITA otomatis, filter hari (*Semua, Senin–Sabtu*), kartu jadwal dengan garis kiri `#1085F5` + badge kuning **Hari Ini** untuk hari aktif, dan *empty state* (boleh menyertakan animasi ringan dari `assets/animations/`) untuk hari tanpa kuliah. |
| **`pages/album.php`** (Album) | Filter kategori (*Semua, Kuliah, Kebersamaan, Acara Kampus*), grid 3–4 kolom desktop / 2 kolom mobile, teks keterangan & tanggal diletakkan **di bawah foto** (tanpa overlay di atas wajah), serta modal **Lightbox** mendukung keyboard (`Escape`, `ArrowLeft`, `ArrowRight`) dan `loading="lazy"`. |
| **`pages/portal.php`** (Portal) | Tepat **2 kategori**:<br>1. **Akademik Kampus** → hanya 2 tombol/kartu utama: **SIA UNISKA** dan **E-Learning UNISKA**.<br>2. **Media Sosial** → hanya **Instagram (IG)** dan **Channel Saluran TI Reg D**.<br>Semua tautan eksternal wajib memakai `target="_blank" rel="noopener noreferrer"`. |
| **`pages/contact.php`** (Kontak) | **Tanpa formulir kontak.** Menampilkan tepat **3 kartu saluran koordinasi langsung**:<br>1. **No Ketua Kelas**<br>2. **Perizinan & Koordinasi Dosen**<br>3. **Kolaborasi Proyek & Riset IT**<br>Lengkapi dengan tombol aksi langsung (tautan WhatsApp `https://wa.me/...` terformat rapi dan/atau tombol salin nomor dengan umpan balik teks singkat). |

---

## 6. Standar CSS, JavaScript, & Aksesibilitas

### CSS (`assets/css/`)
* Deklarasikan seluruh variabel warna, tipografi, grid arsitektural, dan token *Liquid Glass* **hanya di `assets/css/style.css`**. File CSS halaman (`home.css`, `profil.css`, dll.) hanya boleh mengatur tata letak spesifik halaman tersebut.
* Dilarang memakai `transition: all`; tuliskan properti secara eksplisit (`transform`, `background-color`, `border-color`, `opacity`).
* Wajib sertakan `@supports not (backdrop-filter: blur(1px))` sebagai *fallback* padat untuk *Liquid Glass Bottom Menu*.
* Wajib sertakan `@media (prefers-reduced-motion: reduce)` di `style.css` untuk mematikan animasi bagi pengguna yang sensitif gerak.
* Pastikan `z-index` berjenjang rapi: Konten (`1`) < Sticky Navbar (`40`) < Mobile Liquid Glass Dock (`50`) < Sheet "Lainnya" (`55`) < Modal Lightbox (`100`).

### JavaScript (`assets/js/`)
* Gunakan **Vanilla ES6+** dengan IIFE atau `DOMContentLoaded` agar tidak mencemari *global scope*.
* Muat seluruh skrip dengan atribut `defer` di akhir dokumen.
* Dilarang menulis event handler inline (`onclick="..."`) di HTML agar selaras dengan CSP ketat.
* Dilarang menggunakan `innerHTML` untuk menyisipkan data eksternal/dinamis; gunakan `textContent` atau pembuatan node DOM yang aman.

### Aksesibilitas & Performa
* Tepat satu `<h1>` per halaman dan urutan heading berjenjang (`h1` → `h2` → `h3`).
* Sediakan tautan *skip-to-content* (`Lewati ke isi utama`) di awal `<body>` dan `:focus-visible` berwarna `--brand-blue` (`#1085F5`).
* Semua elemen interaktif (tombol, tab hari, slot bottom menu, kontrol lightbox) memiliki area sentuh minimal **`44 × 44px`**.
* Semua foto di bawah lipatan memakai `loading="lazy"` dan atribut `width`/`height` atau `aspect-ratio` untuk mencegah *Cumulative Layout Shift (CLS)*.

---

## 7. Konfigurasi Dual-Environment (`.htaccess` & `vercel.json`)

Kedua file disimpan bersamaan di root proyek dan tidak saling mengganggu:

### 7.1 `.htaccess` (XAMPP Lokal / Apache)
* Aktifkan `RewriteEngine On`.
* Matikan *directory listing* (`Options -Indexes`).
* Blokir akses HTTP langsung ke `config/`, `includes/`, `controller/`, `docs/` (balas `403 Forbidden`).
* Petakan Clean URL:
  * `/home` → `pages/home.php`
  * `/profil` → `pages/profil.php`
  * `/jadwal` → `pages/jadwal.php`
  * `/album` → `pages/album.php`
  * `/portal` → `pages/portal.php`
  * `/contact` → `pages/contact.php`

### 7.2 `vercel.json` (Produksi Vercel)
* Gunakan runtime PHP (contoh: `vercel-php`) untuk `index.php` dan `pages/*.php`.
* Konfigurasikan *routes/rewrites* agar `/home`, `/profil`, `/jadwal`, `/album`, `/portal`, dan `/contact` mengarah ke `pages/*.php`, sementara `/assets/(.*)` disajikan langsung sebagai file statis.
* Blokir rute langsung ke `/config/(.*)`, `/includes/(.*)`, `/controller/(.*)`, dan `/docs/(.*)` (status `403` atau `404`).
* Terapkan *HTTP Security Headers* yang sama persis dengan `config/security.php` agar aset statis dan respons server Vercel sama-sama meraih **Grade A**.

---

## 8. Alur Eksekusi Pengembangan Bertahap

Agent/developer wajib mengerjakan proyek secara berurutan per fase dan memverifikasi hasil tiap fase sebelum lanjut:

1. **Fase 1 — Blueprint & Aset (Selesai):** `docs/prd.md`, `docs/design.md`, `docs/agents.md`, serta struktur folder `assets/images/brand/`, `assets/images/hero/`, `assets/images/album/`, dan `assets/animations/`.
2. **Fase 2 — Fondasi PHP, Keamanan, & Routing:**
   * Buat `config/config.php`, `config/security.php`, `.htaccess`, `vercel.json`, dan `.gitignore`.
   * Buat `includes/head.php`, `includes/navbar.php`, `includes/footer.php`, serta fondasi `assets/css/style.css` dan `assets/js/script.js`.
3. **Fase 3 — Data & Implementasi 7 Halaman:**
   * Susun `data/jadwal.json`, `data/album.json`, dan `controller/jadwal-controller.php`.
   * Implementasikan `index.php` dan 6 halaman di `pages/` beserta CSS & JS masing-masing sesuai `docs/design.md`.
   * Integrasikan aset animasi Lottie/SVG dari `assets/animations/` dengan *fallback* rapi.
4. **Fase 4 — QA, Audit Keamanan, & Deploy:**
   * Verifikasi *Network Tab* & *Console* (0 error 404, 0 error CSP, 0 error JS).
   * Uji responsif tanpa *horizontal overflow* di `360px`, `390px`, `768px`, dan `1440px`.
   * Uji navigasi *Liquid Glass Bottom Menu* & sheet *Lainnya* di perangkat mobile / DevTools Safari & Chrome.
   * Uji Lighthouse Performance `≥ 90`, audit Security Headers Grade A, lalu *push* ke GitHub & *deploy* ke Vercel.

---

## 9. Definition of Done (Checklist Sebelum Commit / Deploy)

- [ ] Seluruh nama file dan folder memakai huruf kecil (`kebab-case`).
- [ ] Tidak ada file tidak terpakai (`Programmer.svg`, `bg-team.jpg`, `anggota.json`, `contact-controller.php`).
- [ ] Seluruh output dari JSON melewati helper sanitasi `e()`.
- [ ] Akses langsung ke `/config/`, `/includes/`, `/controller/`, dan `/docs/` ditolak baik di XAMPP (`.htaccess`) maupun Vercel (`vercel.json`).
- [ ] Halaman **Profil** hanya menampilkan grafik struktur Ketua & Wakil (tanpa NIM & foto) + 2 foto universal (`profil-1.webp`, `profil-2.webp`).
- [ ] Halaman **Portal** hanya memuat Akademik Kampus (SIA UNISKA & E-Learning UNISKA) dan Media Sosial (IG & Channel Saluran TI Reg D).
- [ ] Halaman **Kontak** tidak memiliki formulir dan hanya memuat 3 saluran resmi (No Ketua Kelas, Perizinan & Koordinasi Dosen, Kolaborasi Proyek & Riset IT).
- [ ] Seluruh tautan eksternal memakai `target="_blank" rel="noopener noreferrer"`.
- [ ] Lulus uji bebas *horizontal overflow* pada `360px`, `390px`, `768px`, dan `1440px` serta footer tidak tertutup *Liquid Glass Bottom Menu*.