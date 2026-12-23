# Arsitektur Integrasi Sistem — SIPETA

## 1. Tujuan & Kebutuhan Bisnis

Dokumen ini merancang arsitektur integrasi **SIPETA** (Laravel + Google SSO + SPK AHP-SAW) sebagai acuan implementasi dan pengujian.

## 2. Aktor & Batas Sistem

- **Mahasiswa:** Login via Google SSO, mengisi kuesioner SPK (SAW), memilih topik, mengajukan judul, melihat arsip.
- **Dosen Pembimbing (Dospem):** Login, memverifikasi dan menyetujui/merevisi judul mahasiswa bimbingan.
- **Gugus TA:** Mengelola bank topik, akun mahasiswa/dosen, ploting dospem, verifikasi kelayakan, serta mengatur bobot kriteria **AHP**.
- **Koorprodi:** Melihat dashboard, rekapitulasi, dan ekspor laporan.
- **Sistem Eksternal:** **Google OAuth 2.0 Server** (verifikasi identitas akun kampus).

## 3. Diagram Arsitektur (Konteks & Komponen)

```mermaid
flowchart LR
    subgraph Users["Aktor Pengguna (Web Browser)"]
        M[Mahasiswa]
        D[Dosen / Dospem]
        G[Gugus TA]
        K[Koorprodi]
    end

    subgraph PaaS["SIPETA Web Application (PaaS - Wasmer / Laravel)"]
        MW["Middleware Auth & Role<br/>(CekHakAksesDosen, CekVerifikasiMahasiswa)"]
        AUTH["Auth & GoogleController<br/>(Laravel Socialite)"]
        AHP["GugusAhpController<br/>(Validasi CR < 0.1)"]
        SAW["Modul Kuesioner SAW<br/>(routes/web.php)"]
        APP["Modul Akademik<br/>(Bank Topik, Ploting, Verifikasi, Arsip)"]
    end

    subgraph Data["Database Layer"]
        DB[(MySQL / MariaDB<br/>users, bobot_ahp, bank_topiks,<br/>nilai_prasyarats, pengajuan_topiks,<br/>plotings, pengajuan_juduls)]
    end

    subgraph SaaS["Layanan Eksternal (SaaS)"]
        GOOG["Google OAuth 2.0 API<br/>(accounts.google.com)"]
        GIT["GitLab / GitHub<br/>(Version Control)"]
    end

    Users -->|HTTPS Request| MW
    MW --> AUTH
    MW --> AHP
    MW --> SAW
    MW --> APP

    AUTH <-->|OAuth 2.0 Redirect & Callback| GOOG
    AUTH --> DB
    AHP -->|Simpan Bobot w1, w2, w3| DB
    SAW -->|Ambil Bobot AHP & Simpan Nilai| DB
    APP <--> DB
    GIT -.->|Deploy Kode| PaaS
```
