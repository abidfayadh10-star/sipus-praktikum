<?php

namespace App\Models;

class Laboratorium
{
    private static $data_lab = [
        [
            'kode_lab' => 'LAB001',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Bapak Andi Saputra',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => '30 Komputer, LCD Proyektor, AC, Whiteboard'
        ],
        [
            'kode_lab' => 'LAB002',
            'nama_lab' => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Ibu Siti Rahma',
            'kapasitas_pc' => 25,
            'status' => 'Tersedia',
            'fasilitas' => '25 Komputer, Router, Switch, Kabel LAN'
        ],
        [
            'kode_lab' => 'LAB003',
            'nama_lab' => 'Lab Multimedia',
            'penanggung_jawab' => 'Bapak Budi Santoso',
            'kapasitas_pc' => 20,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '20 Komputer, Kamera, Headset, LCD'
        ],
        [
            'kode_lab' => 'LAB004',
            'nama_lab' => 'Lab Sistem Informasi',
            'penanggung_jawab' => 'Ibu Dewi Lestari',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => '35 Komputer, AC, LCD Proyektor'
        ],
        [
            'kode_lab' => 'LAB005',
            'nama_lab' => 'Lab Komputer Terpadu',
            'penanggung_jawab' => 'Bapak Rizky Pratama',
            'kapasitas_pc' => 15,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '15 Komputer, Printer, Scanner'
        ],
    ];

    // Mengambil seluruh data laboratorium
    public static function ambilSemuaLab()
    {
        return self::$data_lab;
    }

    // Mencari laboratorium berdasarkan kode
    public static function cariKodeLab($kode)
    {
        foreach (self::$data_lab as $lab) {
            if ($lab['kode_lab'] === $kode) {
                return $lab;
            }
        }

        return null;
    }

    // Memfilter laboratorium berdasarkan status
    public static function filterBerdasarkanStatus($status)
    {
        return array_filter(self::$data_lab, function ($lab) use ($status) {
            return $lab['status'] === $status;
        });
    }
}
