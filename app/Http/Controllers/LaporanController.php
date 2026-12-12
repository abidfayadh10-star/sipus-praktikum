<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class LaporanController extends Controller
{
    // Menampilkan laporan buku
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'semua');

        $query = Buku::query();

        if ($filter === 'tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($filter === 'habis') {
            $query->where('stok', '=', 0);
        }

        $buku = $query->orderBy('judul_buku')->get();

        $totalBuku = $buku->count();
        $totalStok = $buku->sum('stok');

        return view('laporan.index', compact(
            'buku',
            'filter',
            'totalBuku',
            'totalStok'
        ));
    }

    // Export PDF
    public function exportPdf(Request $request)
    {
        $filter = $request->query('filter', 'semua');

        $query = Buku::query();

        if ($filter === 'tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($filter === 'habis') {
            $query->where('stok', '=', 0);
        }

        $buku = $query->orderBy('judul_buku')->get();

        $pdf = Pdf::loadView('laporan.pdf', [
            'buku' => $buku,
            'filter' => $filter,
            'totalBuku' => $buku->count(),
            'totalStok' => $buku->sum('stok'),
            'tanggalCetak' => now()->format('d-m-Y')
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-buku.pdf');
    }

    // Export CSV
    public function exportExcel(Request $request)
    {
        $filter = $request->query('filter', 'semua');

        $query = Buku::query();

        if ($filter === 'tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($filter === 'habis') {
            $query->where('stok', '=', 0);
        }

        $buku = $query->orderBy('judul_buku')->get();

        $namaFile = 'laporan-buku-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$namaFile\"",
        ];

        return response()->streamDownload(function () use ($buku) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Kode Buku',
                'Judul Buku',
                'Penulis',
                'Stok'
            ], ';');

            foreach ($buku as $index => $item) {
                fputcsv($handle, [
                    $index + 1,
                    $item->kode_buku,
                    $item->judul_buku,
                    $item->penulis,
                    $item->stok
                ], ';');
            }

            fputcsv($handle, []);
            fputcsv($handle, [
                '',
                '',
                '',
                'TOTAL BUKU',
                $buku->count()
            ], ';');

            fputcsv($handle, [
                '',
                '',
                '',
                'TOTAL STOK',
                $buku->sum('stok')
            ], ';');

            fclose($handle);
        }, $namaFile, $headers);
    }
}
