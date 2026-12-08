# SIM Ekstrakurikuler Sekolah (Kelompok 6)

Sistem Informasi Manajemen (SIM) Ekstrakurikuler Sekolah berbasis web yang dikembangkan untuk memenuhi tugas UAS mata kuliah **Administrasi Digital**, Program Studi Pendidikan Teknologi Informasi (PTI) Kelas B 2025, Universitas Lampung.

## Fitur Utama
* **Autentikasi Pengguna:** Login, Registrasi akun baru (`daftar.php`), dan Logout berbasis sesi PHP.
* **Dashboard Ringkasan:** Menampilkan statistik pendaftaran serta ringkasan data sesuai peran pengguna.
* **Manajemen Pendaftaran Ekskul (CRUD):** Tambah data pendaftaran, ubah data, hapus data, serta unggah berkas surat izin orang tua.
* **Pembatasan Hak Akses (Sesuai SRS):**
  * **Siswa:** Mengisi formulir pendaftaran milik sendiri (status otomatis `Menunggu`) dan memantau status penerimaan.
  * **Pengurus:** Mengelola seluruh data pendaftaran serta memverifikasi status pendaftaran (`Diterima` atau `Ditolak`).
  * **Staf Kesiswaan:** Memantau dan merekapitulasi seluruh data pendaftaran secara *read-only*.

## Teknologi yang Digunakan
* **Backend:** PHP 8
* **Database:** MySQL / MariaDB
* **Frontend:** Bootstrap 5.3, Bootstrap Icons, CSS Kustom (`style.css`)
* **Server Lokal:** XAMPP

## Struktur Folder Proyek
```text
Login_UAS/
├── uploads/                             # Folder penyimpanan surat izin orang tua
├── screenshots/                         # Tangkapan layar antarmuka aplikasi
├── sistem_manajemen_ekstrakurikuler.sql # File struktur dan data awal database
├── koneksi.php                          # Konfigurasi koneksi MySQL
├── login.php                            # Halaman login pengguna
├── daftar.php                           # Halaman registrasi akun
├── logout.php                           # Proses keluar sesi
├── index.php                            # Halaman Dashboard
├── pendaftaran.php                      # Halaman CRUD Pendaftaran Ekskul
├── layout_top.php                       # Template navigasi dan header
├── layout_bottom.php                    # Template footer
└── style.css                            # Pengaturan gaya tambahan