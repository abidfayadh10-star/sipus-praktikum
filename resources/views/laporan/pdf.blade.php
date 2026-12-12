<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Katalog Buku SIPUS</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #20364f;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin-bottom: 5px;
            color: #20364f;
        }

        .header p {
            margin: 4px;
        }

        .info {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #20364f;
            color: white;
            padding: 10px 6px;
        }

        td {
            border: 1px solid #ccc;
            padding: 8px 6px;
        }

        .center {
            text-align: center;
        }

        .summary {
            margin-top: 20px;
            width: 55%;
            margin-left: auto;
        }

        .summary td {
            padding: 8px;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>LAPORAN KATALOG BUKU</h2>
        <p>SISTEM INFORMASI PERPUSTAKAAN KAMPUS</p>
        <p><b>SIPUS</b></p>
    </div>

    <div class="info">
        <p>
            <b>Filter:</b>
            @if($filter == 'semua')
                Semua Buku
            @elseif($filter == 'tersedia')
                Stok Tersedia
            @else
                Stok Habis
            @endif
        </p>

        <p>
            <b>Tanggal Cetak:</b>
            {{ $tanggalCetak }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="7%">No</th>
                <th width="17%">Kode Buku</th>
                <th>Judul Buku</th>
                <th width="22%">Penulis</th>
                <th width="12%">Stok</th>
            </tr>
        </thead>

        <tbody>
            @forelse($buku as $item)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_buku }}</td>
                    <td>{{ $item->judul_buku }}</td>
                    <td>{{ $item->penulis }}</td>
                    <td class="center">{{ $item->stok }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="center">
                        Tidak ada data buku.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td><b>Total Buku</b></td>
            <td class="center">{{ $totalBuku }}</td>
        </tr>

        <tr>
            <td><b>Total Stok</b></td>
            <td class="center">{{ $totalStok }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>Dicetak melalui Sistem SIPUS</p>
    </div>

</body>
</html>
