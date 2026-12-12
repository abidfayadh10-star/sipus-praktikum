<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Katalog Buku - SIPUS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6f9;
            color: #263445;
            padding: 30px;
        }

        .container {
            max-width: 1150px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .header h2 {
            font-size: 24px;
            color: #20364f;
        }

        .header p {
            color: #7b8794;
            margin-top: 6px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-back { background: #64748b; }
        .btn-filter { background: #34495e; }
        .btn-pdf { background: #dc3545; }
        .btn-excel { background: #198754; }
        .btn-print { background: #2563eb; }

        .summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            padding: 20px;
            border-radius: 9px;
            background: #edf4fc;
            border-left: 5px solid #3478b9;
        }

        .summary-card h3 {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 10px;
        }

        .summary-card strong {
            font-size: 25px;
            color: #20364f;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        select {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: white;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #20364f;
            color: white;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .stok {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .tersedia {
            background: #dcfce7;
            color: #166534;
        }

        .habis {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #94a3b8;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            color: #64748b;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            body { padding: 12px; }
            .container { padding: 18px; }
            .summary { grid-template-columns: 1fr; }
            .header h2 { font-size: 20px; }
            .toolbar { align-items: stretch; }
            .actions { width: 100%; }
            .actions .btn { flex: 1; text-align: center; }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }

            .no-print {
                display: none !important;
            }

            table {
                min-width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h2>Laporan Katalog Buku</h2>
            <p>Sistem Informasi Perpustakaan Kampus (SIPUS)</p>
        </div>

        <a href="{{ url('/perpus/dashboard') }}"
           class="btn btn-back no-print">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="summary">
        <div class="summary-card">
            <h3>Jumlah Buku</h3>
            <strong>{{ $totalBuku }}</strong>
        </div>

        <div class="summary-card">
            <h3>Total Stok Buku</h3>
            <strong>{{ number_format($totalStok, 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="toolbar no-print">

        <form method="GET" action="{{ route('perpus.laporan') }}">
            <label for="filter"><b>Filter Stok:</b></label>

            <select name="filter" id="filter">
                <option value="semua"
                    {{ $filter == 'semua' ? 'selected' : '' }}>
                    Semua Buku
                </option>

                <option value="tersedia"
                    {{ $filter == 'tersedia' ? 'selected' : '' }}>
                    Stok Tersedia
                </option>

                <option value="habis"
                    {{ $filter == 'habis' ? 'selected' : '' }}>
                    Stok Habis
                </option>
            </select>

            <button type="submit" class="btn btn-filter">
                Terapkan Filter
            </button>
        </form>

        <div class="actions">
            <a href="{{ route('perpus.laporan.pdf', ['filter' => $filter]) }}"
               class="btn btn-pdf">
                Export PDF
            </a>

            <a href="{{ route('perpus.laporan.excel', ['filter' => $filter]) }}"
               class="btn btn-excel">
                Export Excel
            </a>

            <button onclick="window.print()"
                    class="btn btn-print">
                Cetak
            </button>
        </div>

    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($buku as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_buku }}</td>
                        <td>{{ $item->judul_buku }}</td>
                        <td>{{ $item->penulis }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>
                            @if ($item->stok > 0)
                                <span class="stok tersedia">
                                    Tersedia
                                </span>
                            @else
                                <span class="stok habis">
                                    Habis
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data buku untuk ditampilkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        Laporan dibuat oleh Sistem SIPUS
    </div>

</div>

</body>
</html>
