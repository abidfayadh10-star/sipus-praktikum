<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laboratorium</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            padding: 30px;
            color: #1e293b;
        }

        .container {
            max-width: 750px;
            margin: 40px auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        h1 {
            color: #1e40af;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }

        .item {
            padding: 17px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .item strong {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .item span {
            font-size: 16px;
        }

        .badge {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 13px;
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

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Detail Laboratorium</h1>

    <p class="subtitle">
        Informasi lengkap laboratorium komputer kampus.
    </p>

    <div class="item">
        <strong>Kode Laboratorium</strong>
        <span>{{ $lab['kode_lab'] }}</span>
    </div>

    <div class="item">
        <strong>Nama Laboratorium</strong>
        <span>{{ $lab['nama_lab'] }}</span>
    </div>

    <div class="item">
        <strong>Penanggung Jawab</strong>
        <span>{{ $lab['penanggung_jawab'] }}</span>
    </div>

    <div class="item">
        <strong>Kapasitas Komputer</strong>
        <span>{{ $lab['kapasitas_pc'] }} Unit PC</span>
    </div>

    <div class="item">
        <strong>Status Laboratorium</strong>

        @if ($lab['status'] == 'Tersedia')
            <span class="badge tersedia">Tersedia</span>
        @else
            <span class="badge maintenance">
                Sedang Maintenance
            </span>
        @endif
    </div>

    <div class="item">
        <strong>Fasilitas</strong>
        <span>{{ $lab['fasilitas'] }}</span>
    </div>

    <a href="{{ url('/laboratorium') }}" class="btn">
        &larr; Kembali ke Daftar Laboratorium
    </a>

</div>

</body>
</html>
