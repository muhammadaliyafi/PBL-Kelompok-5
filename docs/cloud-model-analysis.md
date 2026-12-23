# Analisis Model Layanan Cloud — SIPETA

## 1. Kebutuhan Bisnis

**SIPETA (Sistem Informasi Proposal dan Tugas Akhir)** adalah aplikasi web untuk mengelola pengajuan topik, penentuan rekomendasi topik berbasis SPK **AHP-SAW**, ploting dosen pembimbing, pengajuan judul, dan arsip TA di D3 Teknologi Informasi Politeknik Negeri Tanah Laut. Sistem membutuhkan:

- Autentikasi aman terintegrasi akun kampus (`@mhs.politala.ac.id` / `@politala.ac.id`) tanpa mengelola server identitas sendiri.
- Website dan backend aplikasi Laravel yang mudah di-deploy.
- Basis data relasional terpusat (tabel `users`, `bobot_ahp`, `bank_topiks`, `nilai_prasyarats`, `pengajuan_topiks`, `plotings`, `pengajuan_juduls`, `arsip_juduls`).
- Repositori kode untuk kolaborasi tim mahasiswa tanpa administrator server khusus.

## 2. Komponen Layanan

1. **Aplikasi Web & Backend Laravel (SIPETA):** Mengelola alur bisnis, middleware hak akses, AHP (Gugus TA), dan SAW (Mahasiswa).
2. **Database MySQL / MariaDB:** Menyimpan data pengguna, bobot kriteria AHP, nilai prasyarat, dan riwayat pengajuan.
3. **Autentikasi Google SSO (OAuth 2.0 via Laravel Socialite):** Memverifikasi identitas pengguna menggunakan akun Google kampus.
4. **Repositori Kode & Kolaborasi (GitLab / GitHub):** Version control dan dokumentasi proyek tim.

## 3. Model yang Dipilih

| Komponen Layanan              | Layanan / Teknologi                    | Model Cloud                              |
| :---------------------------- | :------------------------------------- | :--------------------------------------- |
| Aplikasi Web & Backend        | Laravel di **Wasmer**                  | **PaaS**                                 |
| Database Relasional           | MySQL / MariaDB                        | **PaaS** _(Managed DB)_ / Lokal saat dev |
| Autentikasi Identitas (SSO)   | **Google Cloud OAuth 2.0** (Socialite) | **SaaS** _(External Auth API)_           |
| Repositori Kode & Dokumentasi | **GitLab / GitHub**                    | **SaaS**                                 |

## 4. Pembagian Tanggung Jawab

| Lapisan                       | PaaS (Aplikasi Web - Wasmer) | SaaS (Google SSO & GitLab)           |
| :---------------------------- | :--------------------------- | :----------------------------------- |
| **Aplikasi**                  | Tim Pengguna                 | Penyedia                             |
| **Data**                      | Tim Pengguna                 | Penyedia (data akun dikelola Google) |
| **Runtime**                   | Penyedia                     | Penyedia                             |
| **Middleware**                | Penyedia                     | Penyedia                             |
| **Sistem Operasi**            | Penyedia                     | Penyedia                             |
| **Virtualisasi**              | Penyedia                     | Penyedia                             |
| **Server, Storage, Jaringan** | Penyedia                     | Penyedia                             |

- **Tanggung jawab Tim SIPETA:** Menulis kode Laravel, mengelola skema database & data akademik, mengatur variabel lingkungan (`.env` seperti `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`), serta validasi domain kampus dan hak akses role.
- **Tanggung jawab Penyedia:** Infrastruktur fisik, sistem operasi, runtime PHP/web server, ketersediaan endpoint OAuth Google, dan uptime platform repositori.

## 5. Alasan dan Risiko

- **Alasan Pemilihan:**
    - **Kecepatan & Kemampuan Tim:** Tim beranggotakan mahasiswa tanpa administrator server khusus, sehingga **PaaS** (Wasmer) dan **SaaS** (Google SSO & GitLab) mempercepat deployment dan mengurangi beban operasi server dibandingkan IaaS.
    - **Kontrol yang Dibutuhkan:** Tim tetap memegang kontrol penuh pada kode aplikasi dan struktur data (di PaaS), sedangkan urusan autentikasi akun kampus diserahkan ke Google OAuth 2.0 (SaaS).
- **Risiko & Mitigasi:**
    - _Ketergantungan pada layanan eksternal (Google SSO):_ Jika layanan Google atau koneksi internet bermasalah, login SSO gagal. Mitigasi: menyediakan fallback login reguler (`/login`) dan pencatatan pesan error yang jelas.
    - _Batas konfigurasi platform PaaS:_ Konfigurasi runtime mengikuti batasan Wasmer. Mitigasi: menyimpan kredensial di environment variables agar mudah dipindahkan jika perlu migrasi ke platform lain.
    - _Kehilangan data database:_ Mitigasi dengan melakukan backup berkala (export SQL / migration & seeder di Git).
