# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Redesign Web Portofolio Kelas TI 1D Reg BJM (v3.0)

| Atribut | Keterangan |
| :--- | :--- |
| **Dokumen** | `docs/prd.md` |
| **Tanggal** | 13 Desember 2026 |
| **Arsitektur Acuan** | PHP Native Modular (Pola *Regina Al Barakah Group*) |
| **Status** | Revisi v1.2 (Final — Sinkronisasi Profil, Portal, Kontak, & Aset Animasi Lottie/SVG) |

---

## 1. Background
Web Portofolio Kelas TI 1D Reg BJM (UNISKA MAB Banjarmasin) versi 2.0 telah berjalan sebagai pusat informasi kelas dan identitas digital angkatan. Namun, seiring bertambahnya kebutuhan konten (pembaruan jadwal antar-semester, informasi struktur pengurus, dan dokumentasi kegiatan) serta meningkatnya standar kualitas teknis, arsitektur statis sebelumnya mulai menyulitkan pemeliharaan.

Struktur sebelumnya memiliki folder proyek berlapis (`portofolio-ti-reg-d/web-portfolio-reg-d/`), aset CSS dan JavaScript yang terpisah dari direktori `assets/`, serta pengulangan elemen navigasi dan footer di setiap file HTML. Redesign ke versi 3.0 dilakukan untuk menyelaraskan struktur kode dengan standar modular PHP Native, memperkuat lapisan keamanan web (*HTTP security headers* dan proteksi direktori), sekaligus menaikkan kualitas visual ke arah editorial modern berbasis fotografi asli dan ilustrasi animasi Lottie/SVG terkurasi.

---

## 2. Target Pengguna
* **Mahasiswa Kelas TI 1D Reg BJM:** Pengguna utama yang mengakses jadwal kuliah, portal akademik/media sosial kelas, dan galeri dokumentasi secara rutin melalui smartphone.
* **Pengurus & Pengelola Web Kelas:** Pihak yang memperbarui data jadwal kuliah, struktur pengurus kelas, aset animasi, dan dokumentasi kegiatan tiap semester.
* **Pihak Eksternal (Dosen, Mahasiswa Lintas Kelas, & Pengunjung Portofolio):** Audiens yang melihat profil kelas, struktur organisasi, saluran perizinan/koordinasi dosen, kolaborasi proyek & riset IT, serta kualitas rekayasa web sebagai representasi kelas TI 1D Reg BJM.

---

## 3. Solusi
Melakukan perombakan terstruktur pada tiga aspek utama:

1. **Standardisasi Arsitektur Modular (PHP Native):** Memisahkan konfigurasi (`config/`), logika pemrosesan (`controller/`), komponen UI berulang (`includes/`), halaman konten (`pages/`), data terstruktur (`data/`), dan seluruh file statis dalam satu wadah (`assets/`, termasuk `assets/animations/` untuk aset animasi Lottie/SVG).
2. **Pemisahan Data dari Tampilan:** Mengelola konten yang sering berubah melalui file JSON terstruktur (`jadwal.json`, `album.json`) agar pembaruan tidak lagi membutuhkan pengeditan manual pada struktur HTML.
3. **Penyederhanaan Konten, Peningkatan Visual, & Keamanan:**
   * Menghapus aset ilustrasi stok lama (`Programmer.svg`), mengoptimalkan seluruh fotografi ke format WebP, dan menyediakan direktori khusus `assets/animations/` untuk ilustrasi animasi Lottie/SVG yang ringan dan seragam.
   * Menyederhanakan halaman **Profil** (grafik struktur pengurus inti tanpa NIM/foto dan 2 foto bersama kelas secara universal), **Portal** (khusus Akademik Kampus: SIA UNISKA & E-Learning UNISKA, serta Media Sosial: Instagram & Channel Saluran TI Reg D), dan **Kontak** (3 saluran koordinasi langsung tanpa formulir).
   * Menerapkan *HTTP security headers*, sanitasi output XSS, dan kontrol akses direktori (`.htaccess` / konfigurasi hosting).

---

## 4. Hipotesis
* **Efisiensi Pemeliharaan:** Dengan memecah `head`, `navbar`, dan `footer` ke folder `includes/` serta memisahkan data ke `data/*.json`, waktu pembaruan komponen global atau jadwal semester baru akan berkurang lebih dari 70% dan menekan risiko inkonsistensi antarhalaman.
* **Kenyamanan Akses Mobile:** Navigasi mobile yang terpadu dan tata letak jadwal yang ringkas akan membuat mahasiswa dapat mengecek jadwal mata kuliah dan ruang kelas dalam waktu kurang dari 5 detik sejak membuka halaman.
* **Kredibilitas Portofolio:** Penerapan arsitektur rapi, performa muat cepat, fotografi dokumentasi asli, animasi Lottie/SVG terkurasi, dan skor keamanan tinggi akan menjadikan web kelas layak dijadikan showcase portofolio teknis kelas maupun individu.

---

## 5. Ukuran Keberhasilan

| Aspek | Indikator / Metrik | Target v3.0 |
| :--- | :--- | :--- |
| **Performa** | Google Lighthouse Performance (Mobile & Desktop) | ≥ 90 |
| **Keamanan** | Skor Security Headers & audit sanitasi XSS | Grade A (0 kerentanan XSS / akses direktori terbuka) |
| **Maintainability** | Duplikasi kode navbar / footer antarhalaman | 0 (100% terpusat di `includes/`) |
| **Efisiensi Konten** | Waktu update jadwal kuliah per semester | < 5 menit (cukup edit `data/jadwal.json`) |
| **Integritas Aset** | Error 404 Not Found / broken image / gagal muat Lottie di konsol browser | 0 error di seluruh halaman |
| **Responsivitas** | Tampilan bebas *horizontal overflow* | Lulus uji layar `360px` (mobile), `768px` (tablet), dan `1440px` (desktop) |

---

## 6. Fase Rilis

| Fase | Nama Tahap | Keluaran Utama (Deliverables) |
| :--- | :--- | :--- |
| **Fase 1** | Perapian Struktur & Blueprint | Struktur folder final rapi (termasuk `assets/animations/`), `docs/prd.md`, `docs/design.md`, `docs/agents.md`, dan audit aset versi lama. |
| **Fase 2** | Fondasi PHP Native & Keamanan | Implementasi `config/config.php`, `config/security.php`, `.htaccess`, `.gitignore`, komponen `includes/`, serta perbaikan seluruh path aset dan migrasi halaman ke `pages/*.php`. |
| **Fase 3** | Redesign UI/UX & Integrasi Data | Perombakan desain visual tiap halaman (editorial, *mobile-first*), optimasi foto ke WebP (termasuk 2 foto bersama kelas untuk halaman Profil), penyusunan grafik struktur kelas, integrasi animasi Lottie/SVG (`assets/animations/`), pembaruan Portal & Kontak, serta pengisian `jadwal.json` & `album.json`. |
| **Fase 4** | QA, Deploy & Showcase | Uji lintas perangkat (smartphone, tablet, desktop), audit security headers dan Lighthouse, deploy produksi, serta pembuatan materi demo/rekaman layar showcase. |

---

## 7. Risiko

| Risiko | Dampak | Mitigasi |
| :--- | :--- | :--- |
| Path aset, animasi Lottie/SVG, & JSON rusak pasca-migrasi karena file halaman pindah ke `pages/`. | CSS, JS, gambar, animasi, atau jadwal gagal dimuat. | Gunakan konstanta `BASE_URL` terpusat di `config/config.php` dan lakukan verifikasi Network Tab di setiap halaman. |
| Perbedaan lingkungan lokal (XAMPP) vs produksi (Vercel/Hosting PHP). | Clean URL `.htaccess` atau security headers tidak aktif di produksi. | Siapkan konfigurasi yang sesuai dengan target deploy (`.htaccess` untuk Apache dan `vercel.json` jika menggunakan runtime PHP di Vercel). |
| Ukuran foto album atau file animasi Lottie JSON terlalu besar. | Halaman lambat dimuat di jaringan seluler mahasiswa. | Konversi seluruh foto ke `.webp` (< 200 KB/foto) dengan `loading="lazy"`, dan optimalkan ukuran file animasi Lottie/SVG (< 100 KB/aset) serta muat secara asinkron. |
| Error *case-sensitive* pada server Linux. | Gambar, animasi, atau file gagal ditemukan walau normal di macOS. | Wajibkan seluruh nama file dan folder memakai huruf kecil dan tanda hubung (`kebab-case`). |
| Data jadwal atau dokumentasi foto terlambat terkumpul. | Halaman `jadwal.php` atau `album.php` kosong saat peluncuran. | Gunakan struktur skema JSON baku dengan data placeholder tervalidasi agar UI bisa selesai duluan dan data tinggal diganti. |

---

## 8. Sumber Daya
* **Teknologi & Stack:** PHP Native (tanpa framework berat), HTML5 Semantik, CSS3 (kustom modular), Vanilla JavaScript, penyimpanan data berbasis JSON (`data/`), serta pemutar animasi Lottie ringan (lokal atau CDN terverifikasi).
* **Perangkat & Lingkungan Kerja:** Visual Studio Code, XAMPP (Apache lokal), Git & GitHub, browser DevTools untuk pengujian responsif dan performa.
* **Aset & Konten:** Foto dokumentasi kelas (termasuk 2 foto bersama kelas secara universal, dikonversi ke WebP), aset ilustrasi animasi Lottie/SVG di `assets/animations/`, logo kelas/kampus transparan (SVG/PNG), data jadwal kuliah terbaru, nama pengurus inti (Ketua Kelas & Wakil Ketua Kelas), tautan resmi Portal (SIA UNISKA, E-Learning UNISKA, Instagram, Channel Saluran TI Reg D), serta detail 3 saluran Kontak kelas.
* **Peran Pelaksana:** Web Developer & UI/UX Designer (implementasi kode, sistem desain, keamanan, deploy) dibantu Pengurus Kelas TI 1D Reg BJM (verifikasi data jadwal, struktur kelas, kontak, dan dokumentasi foto).

---

## 9. Problem Statement
Web Portofolio Kelas TI 1D Reg BJM versi sebelumnya menghadapi beberapa kendala struktural dan fungsional:

1. **Struktur proyek tidak efisien:** Root folder ganda (`portofolio-ti-reg-d/web-portfolio-reg-d/`) dan penempatan folder `css/` serta `js/` di luar `assets/` menyulitkan navigasi kode.
2. **Pemeliharaan rentan error:** Setiap perubahan pada navigasi, meta tag, atau footer harus diedit satu per satu pada 7 file HTML terpisah (`index`, `home`, `profil`, `jadwal`, `album`, `portal`, `contact`).
3. **Belum ada lapisan keamanan standar produksi:** Belum tersedianya *HTTP security headers*, pembatasan akses direktori internal, serta sanitasi output dinamis yang konsisten.
4. **Inkonsistensi gaya visual & fitur tidak terpakai:** Pencampuran foto tim asli (`bg-team.jpg`) dengan aset ilustrasi stok lama (`Programmer.svg`) menurunkan keseriusan visual web, sementara beberapa elemen seperti formulir kontak dan tautan repositori tidak efektif digunakan dalam operasional kelas sehari-hari.

---

## 10. Goals
* **Arsitektur:** Menghasilkan basis kode PHP Native yang bersih, modular, dan sejajar dengan standar proyek profesional (*Regina Al Barakah Group*).
* **Visual & UX:** Menghadirkan tampilan editorial modern yang konsisten, cepat, didukung animasi Lottie/SVG yang rapi dan terukur, serta nyaman digunakan layaknya aplikasi mobile di layar smartphone.
* **Utilitas:** Memastikan jadwal kuliah, profil & grafik struktur kelas, galeri kegiatan, portal akademik/media sosial, dan saluran kontak kelas selalu mudah ditemukan dan cepat diperbarui.
* **Keamanan:** Memenuhi standar perlindungan web dasar (*security headers*, anti-XSS, sanitasi output, dan proteksi folder internal).

---

## 11. Target Users

| Persona | Karakteristik | Kebutuhan Utama | Hambatan Saat Ini |
| :--- | :--- | :--- | :--- |
| **Mahasiswa TI 1D** | Usia 18–20 tahun, mayoritas mengakses lewat HP di sela jam kuliah. | Cek jadwal hari ini, ruang kuliah, dosen, akses SIA/E-Learning UNISKA, IG & Channel Saluran kelas, serta unduh foto kegiatan. | Harus menggulir chat WhatsApp lama untuk mencari jadwal atau tautan akademik. |
| **Pengurus / Pengelola Web** | Mahasiswa TI yang mengelola pembaruan data kelas tiap semester. | Memperbarui jadwal, struktur kelas, atau foto album dengan cepat tanpa merusak layout. | Struktur file lama menyulitkan pembaruan global karena banyak duplikasi kode. |
| **Dosen / Pengunjung Eksternal** | Mengakses dari desktop maupun HP lewat tautan bio Instagram atau WhatsApp. | Melihat profil resmi kelas, grafik struktur pengurus, dokumentasi kebersamaan, serta kontak langsung untuk perizinan/koordinasi dosen dan kolaborasi proyek IT. | Informasi saluran koordinasi belum terkelompok rapi dan pratinjau tautan (OG Image) belum konsisten. |

---

## 12. User Stories
* **Opening & Beranda:** Sebagai pengunjung baru, saya ingin melihat halaman pembuka dan beranda yang cepat dimuat serta langsung menjelaskan identitas kelas TI 1D Reg BJM, agar saya langsung paham isi situs.
* **Jadwal Kuliah:** Sebagai mahasiswa TI 1D, saya ingin memfilter jadwal kuliah berdasarkan hari atau langsung melihat jadwal hari ini, agar saya tidak salah ruang atau jam kuliah.
* **Profil Kelas:** Sebagai pengunjung atau mahasiswa, saya ingin melihat visi, misi, grafik struktur pengurus kelas (nama Ketua Kelas dan Wakil Ketua Kelas secara ringkas tanpa NIM dan foto), serta 2 foto bersama kelas secara universal, agar saya mengenal identitas dan kebersamaan kelas TI 1D.
* **Album Dokumentasi:** Sebagai mahasiswa TI 1D, saya ingin melihat foto-foto kegiatan kelas berdasarkan kategori/momen dengan pratinjau layar penuh (*lightbox*), agar kenangan kelas terdokumentasi rapi.
* **Portal Tautan:** Sebagai mahasiswa TI 1D, saya ingin mengakses tautan akademik kampus (**SIA UNISKA** dan **E-Learning UNISKA**) serta media sosial kelas (**Instagram** dan **Channel Saluran TI Reg D**) dari satu halaman ringkas, agar tidak perlu mencari link secara manual.
* **Kontak:** Sebagai dosen, mitra proyek, atau mahasiswa, saya ingin langsung menghubungi saluran yang tepat (**No Ketua Kelas**, **Perizinan & Koordinasi Dosen**, atau **Kolaborasi Proyek & Riset IT**) tanpa harus mengisi formulir panjang, agar koordinasi berlangsung cepat.
* **Pemeliharaan (Admin/Dev):** Sebagai pengelola web, saya ingin mengubah navbar cukup di satu file (`includes/navbar.php`) dan memperbarui jadwal cukup di `data/jadwal.json`, agar maintenance cepat dan minim bug.

---

## 13. Functional Requirements

| Kode | Modul / Halaman | Kebutuhan Fungsional |
| :--- | :--- | :--- |
| **FR-01** | Opening (`index.php`) | Menampilkan layar pembuka/sambutan ringan dengan animasi halus (termasuk dukungan aset animasi Lottie/SVG dari `assets/animations/`) dan tombol/transisi langsung menuju `pages/home.php` tanpa menghambat akses harian. |
| **FR-02** | Beranda (`pages/home.php`) | Menampilkan hero section berbasis fotografi kelas (`bg-team.webp` / foto terbaru), ringkasan profil kelas, nilai/highlight kelas, cuplikan jadwal hari ini, aksen animasi Lottie/SVG ringan (bila diperlukan), dan pintasan ke halaman utama. |
| **FR-03** | Profil (`pages/profil.php`) | Menampilkan identitas kelas, visi & misi, **section pengurus kelas dalam bentuk grafik struktur kelas** yang hanya memuat **nama Ketua Kelas** dan **nama Wakil Ketua Kelas** (tanpa NIM dan tanpa foto), serta mengganti direktori anggota dengan **2 foto bersama di kelas secara universal**. |
| **FR-04** | Jadwal (`pages/jadwal.php`) | Menampilkan jadwal mata kuliah mingguan dari `data/jadwal.json` (melalui `jadwal-controller.php` / `jadwal.js`), dilengkapi filter hari, penanda otomatis hari ini (WITA), jam, ruang, dan nama dosen. |
| **FR-05** | Album (`pages/album.php`) | Menampilkan grid galeri dokumentasi kelas dari `data/album.json` dan `assets/images/album/`, dilengkapi filter kategori/kegiatan dan fitur pratinjau gambar (*lightbox*). |
| **FR-06** | Portal (`pages/portal.php`) | Menampilkan daftar tautan cepat (*quick links*) yang dikelompokkan menjadi **2 kategori utama** dengan tautan eksternal aman (`target="_blank" rel="noopener noreferrer"`):<br>1. **Akademik Kampus:** hanya memuat 2 tombol utama, yaitu **SIA UNISKA** dan **E-Learning UNISKA**.<br>2. **Media Sosial:** hanya memuat **Instagram (IG)** dan **Channel Saluran TI Reg D**.<br>*(Kategori Materi & Repositori dihapus.)* |
| **FR-07** | Kontak (`pages/contact.php`) | Menampilkan saluran koordinasi resmi kelas secara langsung dalam **3 item utama**:<br>1. **No Ketua Kelas**<br>2. **Perizinan & Koordinasi Dosen**<br>3. **Kolaborasi Proyek & Riset IT**<br>*(Formulir pesan/saran dihapus karena tidak digunakan.)* |
| **FR-08** | Komponen Global (`includes/`) | Menyediakan `head.php` (meta tag dinamis per halaman, OG tags, favicon), `navbar.php` (indikator menu aktif otomatis + navigasi mobile), dan `footer.php` (hak cipta & tautan cepat). |
| **FR-09** | Konfigurasi & Keamanan (`config/`) | Menyediakan `config.php` (`BASE_URL`, zona waktu `Asia/Makassar`, konstanta situs) dan `security.php` (pengaturan *HTTP security headers*, helper sanitasi `e()`, validasi metode HTTP, dan `realpath` guard). |

---

## 14. Non-Functional Requirements
* **Keamanan (Security):**
  * Wajib menerapkan *HTTP Security Headers* (`Content-Security-Policy`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`).
  * Seluruh output dinamis dari JSON wajib disanitasi (`htmlspecialchars` dengan `ENT_QUOTES, 'UTF-8'`) untuk mencegah XSS.
  * Folder sensitif (`config/`, `includes/`, `docs/`, `controller/`) diblokir dari akses langsung browser melalui `.htaccess`.
  * Aset eksternal (CDN font, ikon, atau pemutar Lottie bila tidak di-host lokal) wajib memakai HTTPS, terdaftar di *whitelist* CSP, dan disarankan memakai *Subresource Integrity* (SRI) bila tersedia.
* **Performa (Performance):** Seluruh gambar fotografi dikonversi ke format `.webp` (< 200 KB) dengan atribut `loading="lazy"` (kecuali gambar utama *above-the-fold*). Aset ilustrasi animasi di `assets/animations/` (Lottie `.json` / animasi `.svg`) wajib berukuran ringan, tidak memblokir *rendering* awal, serta menghormati `@media (prefers-reduced-motion: reduce)`. CSS dan JS tetap terpisah rapi per halaman di `assets/css/` dan `assets/js/`.
* **Responsivitas & Kompatibilitas:** Pendekatan *mobile-first* tanpa *horizontal scroll* pada lebar layar `360px` hingga `1920px`, serta kompatibel penuh pada Safari (iOS/macOS), Chrome, dan Firefox versi terbaru.
* **Aksesibilitas & SEO Dasar:** Penggunaan struktur heading berurutan (`<h1>` satu kali per halaman), kontras warna memenuhi standar keterbacaan WCAG AA, seluruh gambar memiliki atribut `alt` (serta `aria-hidden="true"` untuk animasi Lottie/SVG yang bersifat dekoratif), serta tersedia `og:title`, `og:description`, dan `og:image`.
* **Maintainability:** Konvensi penamaan seluruh file dan folder menggunakan huruf kecil (`kebab-case`), serta tidak menyimpan file backup atau aset tidak terpakai di dalam repositori aktif.

---

## 15. Scope

### In-Scope (Masuk dalam v3.0)
* Migrasi struktur proyek ke arsitektur PHP Native modular (`config/`, `controller/`, `includes/`, `pages/`, `data/`, `assets/`, `docs/`).
* Redesign visual menyeluruh pada seluruh 7 halaman (`index`, `home`, `profil`, `jadwal`, `album`, `portal`, `contact`).
* Pembaruan halaman **Profil** dengan grafik struktur kelas (khusus nama Ketua Kelas dan Wakil Ketua Kelas tanpa NIM dan tanpa foto) serta 2 foto bersama di kelas secara universal.
* Pembaruan halaman **Portal** menjadi 2 kategori ringkas: Akademik Kampus (**SIA UNISKA** & **E-Learning UNISKA**) dan Media Sosial (**Instagram** & **Channel Saluran TI Reg D**).
* Pembaruan halaman **Kontak** menjadi 3 saluran langsung (**No Ketua Kelas**, **Perizinan & Koordinasi Dosen**, **Kolaborasi Proyek & Riset IT**) tanpa formulir.
* Penambahan folder khusus ilustrasi animasi Lottie/SVG di `assets/animations/`.
* Pengelolaan data jadwal dan album melalui file JSON terstruktur (`data/jadwal.json`, `data/album.json`).
* Penghapusan aset ilustrasi stok lama (`Programmer.svg`) dan standarisasi aset fotografi ke WebP.
* Implementasi *HTTP Security Headers*, sanitasi XSS, proteksi `.htaccess`, dan metadata Open Graph.
* Penyusunan dokumen pendukung di folder `docs/` (`prd.md`, `design.md`, `agents.md`).

### Out-of-Scope (Tidak Masuk dalam v3.0)
* Formulir kontak/pesan dan pemrosesan backend formulir (`controller/contact-controller.php` dihapus).
* Kategori tautan **Materi & Repositori** pada halaman Portal.
* Direktori individu mahasiswa (daftar foto & NIM per anggota kelas).
* Sistem autentikasi pengguna (login mahasiswa/admin) dan manajemen sesi.
* Panel Admin CMS berbasis database MySQL/MariaDB untuk CRUD jadwal atau unggah foto langsung dari browser.
* Fitur manajemen tugas atau arsip terenkripsi (ditangani terpisah pada proyek *Tugas Ku*).
* Integrasi fitur berbasis AI/Machine Learning atau *live chat real-time*.

---

## 16. Isi Web Untuk Tampilan Sebelumnya
*Catatan Sinkronisasi: Tabel ini merangkum arsitektur halaman dan aset pada versi sebelumnya (`portofolio-ti-reg-d.vercel.app`). Detail copywriting spesifik per bagian dapat dilengkapi dari hasil audit tampilan versi lama sebelum masuk ke tahap implementasi.*

| Halaman / Berkas Lama | Peran & Isi pada Versi Sebelumnya | Aset Terkait | Rencana Perubahan di v3.0 |
| :--- | :--- | :--- | :--- |
| `index.html` | Halaman pembuka (*opening screen*) sebelum masuk ke beranda utama. | `opening.css`, `opening.js` | Dipindah ke `index.php` (root), dipercepat waktu transisinya, dapat memanfaatkan animasi ringan dari `assets/animations/`. |
| `home.html` | Beranda utama: hero section dengan foto tim, profil singkat kelas, nilai keutamaan, dan pratinjau jadwal. | `home.css`, `style.css`, `script.js`, `bg-team.jpg` | Dipindah ke `pages/home.php`, memakai `includes/` global, hero editorial berbasis foto asli (`bg-team.webp`). |
| `profil.html` | Halaman profil kelas: visi, misi, dan struktur organisasi kelas TI 1D Reg BJM. | `profil.css`, `profil.js` | Dipindah ke `pages/profil.php`, menampilkan visi & misi, **grafik struktur kelas** (nama Ketua & Wakil Ketua Kelas tanpa NIM dan tanpa foto), serta **2 foto bersama kelas secara universal**. |
| `jadwal.html` | Halaman jadwal kuliah mingguan interaktif kelas TI 1D Reg BJM. | `jadwal.css`, `jadwal.js`, `data/jadwal.json` | Dipindah ke `pages/jadwal.php`, tetap membaca `data/jadwal.json` via `controller/jadwal-controller.php` dengan path baru & tampilan mobile lebih ringkas. |
| `album.html` | Galeri dokumentasi foto kebersamaan dan kegiatan kelas. | `album.css`, `album.js` | Dipindah ke `pages/album.php`, foto disimpan di `assets/images/album/` (WebP) dan diindeks via `data/album.json`. |
| `portal.html` | Halaman kumpulan tautan penting kelas (akses cepat sumber daya/tautan akademik). | `portal.css`, `portal.js` | Dipindah ke `pages/portal.php`, diringkas menjadi 2 kategori: **Akademik Kampus** (SIA UNISKA & E-Learning UNISKA) dan **Media Sosial** (IG & Channel Saluran TI Reg D); kategori Materi & Repositori dihapus. |
| `contact.html` | Halaman kontak & komunikasi resmi kelas TI 1D Reg BJM. | `contact.css`, `contact.js` | Dipindah ke `pages/contact.php`, formulir kontak dihapus dan diganti 3 saluran utama (**No Ketua Kelas**, **Perizinan & Koordinasi Dosen**, **Kolaborasi Proyek & Riset IT**). |
| Aset dihapus (`Programmer.svg`) | Ilustrasi vektor bawaan pada tampilan lama. | `assets/images/Programmer.svg` | Dihapus permanen; diganti dengan fotografi asli kelas (`.webp`) serta ilustrasi animasi Lottie/SVG terkurasi di `assets/animations/`. |

---

## 17. Struktur Folder Proyek
Struktur direktori berikut mengadopsi arsitektur PHP Native modular (pola *Regina Al Barakah Group*) dengan pemisahan penuh antara dokumentasi, konfigurasi keamanan, logika controller, komponen UI global, halaman konten, data JSON, serta aset statis (termasuk direktori khusus ilustrasi animasi Lottie/SVG).

```text
portofolio-ti-reg-d/
├── docs/                          # Dokumentasi perencanaan & blueprint
│   ├── prd.md                     # Product Requirements Document
│   ├── design.md                  # Panduan sistem desain (warna, tipografi, UI)
│   └── agents.md                  # Aturan teknis, penamaan, & standar coding
├── config/                        # Pengaturan global & lapisan keamanan
│   ├── config.php                 # Konstanta BASE_URL, zona waktu WITA, & meta default
│   └── security.php               # HTTP security headers, sanitasi XSS, & guard
├── controller/                    # Pemrosesan logika data
│   └── jadwal-controller.php      # Pembacaan & filter data jadwal.json
├── includes/                      # Komponen UI lintas halaman
│   ├── head.php                   # Template <head>, meta OG, favicon, CSS global
│   ├── navbar.php                 # Navigasi desktop & mobile (Liquid Glass bottom dock)
│   └── footer.php                 # Footer & tautan resmi kelas
├── pages/                         # Halaman konten utama
│   ├── home.php                   # Beranda utama
│   ├── profil.php                 # Profil, visi-misi, grafik struktur kelas, & 2 foto bersama
│   ├── jadwal.php                 # Jadwal kuliah mingguan interaktif
│   ├── album.php                  # Galeri dokumentasi kegiatan
│   ├── portal.php                 # Tautan Akademik Kampus (SIA, E-Learning) & Media Sosial
│   └── contact.php                # 3 saluran kontak kelas (Ketua, Dosen, Kolaborasi IT)
├── data/                          # Sumber data dinamis terstruktur
│   ├── jadwal.json                # Data mata kuliah, jam, ruang, & dosen
│   └── album.json                 # Metadata galeri foto kegiatan
├── assets/                        # Seluruh aset statis browser
│   ├── animations/                # Ilustrasi animasi Lottie (.json) & animasi vektor (.svg)
│   │   ├── opening-loader.json    # Contoh animasi ringan halaman pembuka
│   │   └── empty-schedule.json    # Contoh animasi empty state jadwal libur
│   ├── css/
│   │   ├── style.css              # Gaya global, variabel warna, & tipografi
│   │   ├── opening.css
│   │   ├── home.css
│   │   ├── profil.css
│   │   ├── jadwal.css
│   │   ├── album.css
│   │   ├── portal.css
│   │   └── contact.css
│   ├── js/
│   │   ├── script.js              # Interaksi global (navbar & utilitas)
│   │   ├── opening.js
│   │   ├── jadwal.js
│   │   ├── album.js
│   │   ├── profil.js
│   │   ├── portal.js
│   │   └── contact.js
│   └── images/
│       ├── brand/                 # Logo kelas, logo kampus, favicon, & og-image
│       ├── hero/
│       │   ├── bg-team.webp       # Foto latar utama beranda
│       │   ├── class-group-1.webp # Foto bersama kelas universal 1 (halaman Profil)
│       │   └── class-group-2.webp # Foto bersama kelas universal 2 (halaman Profil)
│       └── album/                 # Foto dokumentasi kegiatan (format .webp)
├── index.php                      # Entry point / halaman pembuka (opening)
├── .htaccess                      # Clean URL & blokir akses direktori internal
├── .gitignore                     # Daftar file/folder yang diabaikan Git
└── README.md                      # Ringkasan proyek & panduan setup lokal
```