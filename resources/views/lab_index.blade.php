<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori Laboratorium</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #1e293b;
            padding: 35px;
        }

        .container {
            max-width: 1150px;
            margin: auto;
        }

        .header {
            background: linear-gradient(120deg, #17377f, #2563eb);
            color: white;
            padding: 35px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            color: #dbeafe;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 13px;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
        }

        .card p {
            color: #64748b;
            margin-bottom: 10px;
        }

        .card h2 {
            font-size: 28px;
            color: #1d4ed8;
        }

        .content {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .filters {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .filters a {
            padding: 10px 15px;
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
        }

        .filters a:hover {
            background: #1d4ed8;
            color: white;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            text-align: left;
            padding: 15px 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .badge {
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .tersedia {
            background: #dcfce7;
            color: #15803d;
        }

        .maintenance {
            background: #fee2e2;
            color: #dc2626;
        }

        .detail-btn {
            display: inline-block;
            padding: 9px 13px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 12px;
        }

        .detail-btn:hover {
            background: #1e40af;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            padding: 25px;
            font-size: 13px;
        }

        @media(max-width: 700px) {
            body {
                padding: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .header {
                padding: 25px;
            }

            .content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Direktori Laboratorium Komputer</h1>
        <p>Sistem Informasi Direktori dan Inventaris Laboratorium Kampus</p>
    </div>

    <div class="stats">
        <div class="card">
            <p>Total Laboratorium</p>
            <h2>{{ count($laboratorium) }}</h2>
        </div>

        <div class="card">
            <p>Total Kapasitas PC</p>
            <h2>{{ $total_pc }}</h2>
        </div>

        <div class="card">
            <p>Status Tampilan</p>
            <h2 style="font-size:20px">{{ $judul }}</h2>
        </div>
    </div>

    <div class="content">

        <div class="content-header">
            <h2>Daftar Laboratorium</h2>

            <div class="filters">
                <a href="{{ url('/laboratorium') }}">Semua Lab</a>

                <a href="{{ url('/laboratorium/status/Tersedia') }}">
                    Tersedia
                </a>

                <a href="{{ url('/laboratorium/status/Sedang%20Maintenance') }}">
                    Maintenance
                </a>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Lab</th>
                        <th>Nama Laboratorium</th>
                        <th>Penanggung Jawab</th>
                        <th>Kapasitas PC</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($laboratorium as $lab)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $lab['kode_lab'] }}</td>

                            <td>{{ $lab['nama_lab'] }}</td>

                            <td>{{ $lab['penanggung_jawab'] }}</td>

                            <td>{{ $lab['kapasitas_pc'] }} Unit</td>

                            <td>
                                @if ($lab['status'] == 'Tersedia')
                                    <span class="badge tersedia">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="badge maintenance">
                                        Maintenance
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a class="detail-btn"
                                   href="{{ url('/laboratorium/detail/'.$lab['kode_lab']) }}">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center">
                                Tidak ada data laboratorium.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div class="footer">
        &copy; 2026 Sistem Informasi Direktori Laboratorium
    </div>

</div>

</body>
</html>
