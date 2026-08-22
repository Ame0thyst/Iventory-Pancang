# SurvApp (Iventory-Pancang)

## Deskripsi
**SurvApp** (disebut juga sebagai *Iventory-Pancang*) adalah portal aplikasi berbasis web yang berfungsi sebagai wadah manajemen, penyimpanan, dan verifikasi data survei proyek (mencakup Survei Lapangan, Pemancangan/Pancang, dan Data Alat Leica). Aplikasi ini dirancang untuk memfasilitasi kolaborasi tiga peran utama:
1. **Surveyor**: Mengunggah berkas/foto survei dari lapangan secara terorganisasi berdasarkan pemilik atau kategori.
2. **Quality Control (QC)**: Meninjau berkas yang dikirimkan, menyetujui (*verify*), atau menolak (*reject*) disertai *reason codes* dan catatan khusus.
3. **Supervisor**: Memantau ringkasan proyek (*overview*), mengunduh seluruh data dalam format ZIP, serta mengelola akun tim (menambah pengguna baru, memperbarui informasi, dan mengatur ulang kata sandi).

---

## Tech Stack
Teknologi yang digunakan dalam pengembangan proyek ini meliputi:
- **Backend / Core**: PHP (v8.2+) dengan Framework **CodeIgniter 4 (v4.7+)**
- **Frontend Style & Layout**: Vanilla CSS (dengan desain Glassmorphism modern, CSS Variables, dan Font Outfit dari Google Fonts)
- **Frontend Interactivity**: jQuery (v3.7.0)
- **UI Components**:
  - **SweetAlert2**: Untuk dialog modal interaktif dan notifikasi toast
  - **Select2**: Untuk elemen dropdown pencarian yang dinamis dan modern
  - **SVG Icons**: Ikon vektor inline untuk performa tinggi dan tampilan tajam
- **Database**: MySQL (diakses melalui Query Builder & Model Active Record bawaan CodeIgniter 4)
- **Dependensi Pendukung**: PHP ZipArchive (untuk fitur unduh bundel proyek)

---

## Arsitektur
Proyek ini mengadopsi pola arsitektur **Model-View-Controller (MVC)** standar CodeIgniter 4, dengan susunan direktori utama sebagai berikut:

- **`app/`** - Berisi seluruh logika dan kode inti aplikasi.
  - [Config/](file:///c:/laragon/www/Iventory/app/Config) : Berisi file konfigurasi aplikasi seperti routing (`Routes.php`), registrasi filter, dan database.
  - [Controllers/](file:///c:/laragon/www/Iventory/app/Controllers) : Mengelola logika request dan kontrol alur bisnis (misalnya `SurveyController`, `AuthController`, `ProjectController`, `SupervisorController`, dan `OwnerController`).
  - [Models/](file:///c:/laragon/www/Iventory/app/Models) : Menangani interaksi database melalui Active Record (misalnya `SurveyModel`, `ProjectModel`, `UserModel`, `OwnerModel`, dan `SurveyImageModel`).
  - [Filters/](file:///c:/laragon/www/Iventory/app/Filters) : Berisi middleware keamanan/akses rute (seperti `AuthFilter` untuk validasi sesi dan `ThrottleFilter` untuk pembatasan laju request).
  - [Views/](file:///c:/laragon/www/Iventory/app/Views) : Menyimpan layout halaman (`layout/main`) dan potongan UI (views untuk survei, proyek, akun, login, dll.).
- **`public/`** - Berisi dokumen publik (webroot) yang dapat diakses langsung oleh browser.
  - `index.php` : Pintu masuk utama aplikasi.
  - [css/style.css](file:///c:/laragon/www/Iventory/public/css/style.css) : File CSS utama yang mengatur seluruh sistem desain, komponen, warna, dan tata letak responsif.
  - `uploads/` : Direktori penyimpanan berkas gambar/laporan survei yang diunggah dari lapangan.
- **`tests/`** - Direktori pengujian unit (unit testing) menggunakan PHPUnit.
- **`writable/`** - Direktori kerja framework untuk menampung cache, berkas sesi, logs, serta unggahan sementara.
- **`vendor/`** - Folder dependensi PHP yang dikelola via Composer.

---

## Solusi Teknis

1. **Tantangan**: Kebutuhan pengunggahan multi-file dinamis yang kompleks dari lapangan, di mana surveyor harus melabeli setiap berkas dan mengelompokkannya ke kategori atau pemilik gambar yang berbeda sebelum dikirimkan.
   - **Penyelesaian**: Mengembangkan UI form dinamis berbasis JavaScript yang memproses berkas masukan secara lokal, menghasilkan pratinjau instan (gambar atau jenis dokumen), dan memungkinkan surveyor mengelompokkannya di dalam frontend sebelum dikirimkan sebagai array multi-part form data ke backend.
2. **Tantangan**: Risiko penyalahgunaan server (spamming/brute-force) saat surveyor mengunggah file media berukuran besar atau memproses perubahan data secara terus-menerus.
   - **Penyelesaian**: Mengimplementasikan `ThrottleFilter` kustom yang terintegrasi pada rute sensitif (store/update). Filter ini menggunakan mekanisme throttler bawaan framework berbasis cache IP Address pengguna (misalnya dibatasi maksimal 10 request per 60 detik) dan mengembalikan respons HTTP 429 (Too Many Requests) yang informatif.
3. **Tantangan**: Manajemen akses yang terperinci untuk tiga tingkat peran pengguna (Multi-role Authorization).
   - **Penyelesaian**: Menerapkan validasi peran di dalam routing group menggunakan filter autentikasi global (`AuthFilter`) serta pengecekan peran di tingkat controller dan view untuk memastikan alur kerja data survei (Draft -> QC Pending -> Approved/Rejected) aman dan konsisten.

---

## Durasi
Durasi pengerjaan proyek ini adalah sekitar **2 - 3 minggu** (pengembangan utama, integrasi database, styling antarmuka premium, dan penyempurnaan alur verifikasi).

---

## Tingkat Kompleksitas
Skala: **7 / 10**  
*(Kompleksitas menengah-tinggi karena melibatkan manajemen peran berlapis, manipulasi formulir dinamis via JS, manajemen penyimpanan file multi-kategori, throttling request kustom, dan pembuatan arsip ZIP dinamis).*

---

## Status
**Completed** *(Fitur utama telah selesai dikembangkan dan dapat dijalankan).*

---

## Tipe Pengerjaan Project
**Solo**
