<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // Menampilkan seluruh data laboratorium
    public function index()
    {
        $laboratorium = Laboratorium::ambilSemuaLab();

        $total_pc = 0;

        foreach ($laboratorium as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'laboratorium' => $laboratorium,
            'total_pc' => $total_pc,
            'judul' => 'Semua Laboratorium'
        ]);
    }

    // Menampilkan detail laboratorium
    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404);
        }

        return view('lab_detail', [
            'lab' => $lab
        ]);
    }

    // Memfilter berdasarkan status
    public function statusLab($status = 'Tersedia')
    {
        if ($status === 'Semua') {
            return $this->index();
        }

        if (!in_array($status, ['Tersedia', 'Sedang Maintenance'])) {
            abort(404);
        }

        $laboratorium = Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;

        foreach ($laboratorium as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'laboratorium' => $laboratorium,
            'total_pc' => $total_pc,
            'judul' => $status
        ]);
    }
}
