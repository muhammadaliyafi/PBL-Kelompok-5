<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BankTopik;

class BankTopikSeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan data dummy TP-01..TP-05 lama agar seragam menggunakan kode A1..A5
        BankTopik::truncate();

        $masterTopiks = [
            [
                'kode_topik' => 'A1',
                'nama_topik' => 'Sistem Informasi Terintegrasi (Sensor API)',
                'deskripsi'  => 'Pengembangan sistem informasi berbasis web/mobile dengan integrasi API pihak ketiga dan basis data relasional.',
                'matkul_prasyarat' => [
                    'Pemrograman Web Lanjut',
                    'Sistem Manajemen Basis Data',
                    'Rekayasa Perangkat Lunak',
                ],
                'batas_minimum' => [
                    'HARUS ada integrasi pihak ketiga (RajaOngkir, Duitku, Midtrans, Email, WA Gateway/Telegram, dll)',
                    'Database minimal 7 tabel (sesuaikan kompleksitas)',
                    'Menggunakan framework terkini (Laravel 13, Golang, CI 4.7)',
                    'Minimal user 3',
                    'Harus dihosting sejak sebelum sidang',
                    'Laporan menyertakan pengujian UAT & pengujian integrasi',
                ],
                'estimasi_biaya' => 2, // Sedang
                'status' => 'Aktif',
            ],
            [
                'kode_topik' => 'A2',
                'nama_topik' => 'Internet of Things (IoT)',
                'deskripsi'  => 'Rancang bangun sistem kendali dan monitoring perangkat keras berbasis mikrokontroler dan sensor.',
                'matkul_prasyarat' => [
                    'Elektronika Dasar dan Sensoring',
                    'Komunikasi Data dan Jaringan',
                    'Sistem Operasi',
                ],
                'batas_minimum' => [
                    'Minimal 2 sensor aktif dan 1 aktuator yang terintegrasi mikrokontroler (ESP32/Arduino)',
                    'Monitoring & kontrol real-time melalui dashboard web/mobile',
                    'Prototipe fisik alat berfungsi stabil saat demonstrasi sidang',
                    'Pengujian akurasi pembacaan sensor & latensi pengiriman data',
                ],
                'estimasi_biaya' => 3, // Tinggi
                'status' => 'Aktif',
            ],
            [
                'kode_topik' => 'A3',
                'nama_topik' => 'Pengembangan Game (Menggunakan Database)',
                'deskripsi'  => 'Pembuatan gim edukasi atau simulasi interaktif 2D/3D dengan penyimpanan progres berbasis database.',
                'matkul_prasyarat' => [
                    'Pemrograman Berorientasi Objek',
                    'Interaksi Manusia dan Komputer',
                    'Basis Data',
                ],
                'batas_minimum' => [
                    'Minimal 3 level/stage dengan tingkat kesulitan bertahap',
                    'Terdapat sistem skor, nyawa/health, penyimpanan progress, dan audio/SFX',
                    'Build playable (Windows/Android/WebGL) siap uji coba',
                    'Pengujian usability & blackbox pada minimal 15 responden',
                ],
                'estimasi_biaya' => 1, // Rendah
                'status' => 'Aktif',
            ],
            [
                'kode_topik' => 'A4',
                'nama_topik' => 'Virtual (VR) / Augmented Reality (AR)',
                'deskripsi'  => 'Aplikasi visualisasi 3D interaktif berbasis Virtual Reality atau Augmented Reality.',
                'matkul_prasyarat' => [
                    'Interaksi Manusia dan Komputer',
                    'UI & UX',
                    'Pemrograman Berorientasi Objek',
                ],
                'batas_minimum' => [
                    'Aset 3D interaktif buatan sendiri atau modifikasi berlisensi legal',
                    'Minimal 5 objek/skenario interaktif dengan animasi & informasi audio/teks',
                    'Aplikasi berjalan lancar minimal 30 FPS di perangkat target',
                    'Pengujian pengalaman pengguna (UEQ/SUS) pada responden',
                ],
                'estimasi_biaya' => 2, // Sedang
                'status' => 'Aktif',
            ],
            [
                'kode_topik' => 'A5',
                'nama_topik' => 'Data Mining / Kecerdasan Buatan / SPK',
                'deskripsi'  => 'Implementasi algoritma pembelajaran mesin, data mining, atau sistem pendukung keputusan.',
                'matkul_prasyarat' => [
                    'Teknik Pengambilan Keputusan',
                    'Statistika dan Probabilitas',
                    'Aljabar Linear',
                ],
                'batas_minimum' => [
                    'Dataset riil minimal 100-500 record dengan sumber valid',
                    'Perhitungan metode (AHP/SAW/TOPSIS/Naive Bayes/dll) diuji validitasnya',
                    'Visualisasi grafik hasil perankingan/prediksi yang informatif',
                    'Export laporan hasil perhitungan ke PDF/Excel',
                ],
                'estimasi_biaya' => 1, // Rendah
                'status' => 'Aktif',
            ],
        ];

        foreach ($masterTopiks as $topik) {
            BankTopik::create($topik);
        }
    }
}
