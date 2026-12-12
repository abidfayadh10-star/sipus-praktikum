<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog Buku - E-Perpustakaan</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f6fb;
            color: #263247;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            background: #243b64;
            color: white;
            padding: 28px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 8px;
        }

        .header p {
            margin: 0;
            color: #dce6f5;
        }

        .content {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 22px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        h2 {
            font-size: 19px;
            margin-top: 0;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #dce1eb;
            border-radius: 7px;
            outline: none;
        }

        input:focus {
            border-color: #345b98;
        }

        button {
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            color: white;
            font-weight: bold;
        }

        .btn-primary {
            width: 100%;
            margin-top: 20px;
            background: #345b98;
        }

        .btn-primary:hover {
            background: #243f70;
        }

        .btn-delete {
            background: #dc4545;
            font-size: 12px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th, td {
            padding: 13px 10px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 14px;
        }

        th {
            background: #f6f8fc;
            color: #52617a;
        }

        .message {
            margin-top: 15px;
            font-size: 13px;
            line-height: 1.5;
            white-space: pre-line;
        }

        .success {
            color: #16834b;
        }

        .error {
            color: #d12e2e;
        }

        .empty {
            text-align: center;
            color: #8993a5;
            padding: 25px;
        }

        @media(max-width: 750px) {
            .content {
                grid-template-columns: 1fr;
            }

            .container {
                margin: 15px auto;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Katalog Buku</h1>
        <p>Sistem E-Perpustakaan Kampus</p>
    </div>

    <div class="content">

        <div class="card">
            <h2>Tambah Buku</h2>

            <form id="formBuku">
                <label>Kode Buku</label>
                <input type="text" id="kode_buku"
                       placeholder="Contoh: BK001" required>

                <label>Judul Buku</label>
                <input type="text" id="judul_buku"
                       placeholder="Masukkan judul buku" required>

                <label>Penulis</label>
                <input type="text" id="penulis"
                       placeholder="Nama penulis" required>

                <label>Stok</label>
                <input type="number" id="stok" min="0"
                       placeholder="Jumlah stok" required>

                <button type="submit" class="btn-primary">
                    + Simpan Buku
                </button>
            </form>

            <div id="pesan" class="message"></div>
        </div>

        <div class="card">
            <h2>Daftar Buku</h2>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="daftarBuku">
                        <tr>
                            <td colspan="6" class="empty">
                                Memuat data...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
    const API_URL = '/sipus-praktikum/public/api/buku';

    const daftarBuku = document.getElementById('daftarBuku');
    const formBuku = document.getElementById('formBuku');
    const pesan = document.getElementById('pesan');

    // Mengambil token CSRF dari meta tag
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).getAttribute('content');

    // Header untuk request API
    function getHeaders(includeJson = false) {
        const headers = {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        };

        if (includeJson) {
            headers['Content-Type'] = 'application/json';
        }

        return headers;
    }

    // Menampilkan pesan dengan aman
    function tampilkanPesan(teks, jenis) {
        pesan.textContent = teks;
        pesan.className = 'message ' + jenis;
    }

    // Mengambil dan menampilkan data buku
    async function tampilkanBuku() {
        try {
            const response = await fetch(API_URL, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const hasil = await response.json();

            if (!response.ok) {
                throw new Error(
                    hasil.pesan || 'Gagal mengambil data.'
                );
            }

            daftarBuku.innerHTML = '';

            if (!hasil.data || hasil.data.length === 0) {
                const baris = document.createElement('tr');
                const kolom = document.createElement('td');

                kolom.colSpan = 6;
                kolom.className = 'empty';
                kolom.textContent = 'Belum ada data buku.';

                baris.appendChild(kolom);
                daftarBuku.appendChild(baris);
                return;
            }

            hasil.data.forEach((buku, index) => {
                const baris = document.createElement('tr');

                const isi = [
                    index + 1,
                    buku.kode_buku,
                    buku.judul_buku,
                    buku.penulis,
                    buku.stok
                ];

                isi.forEach(nilai => {
                    const td = document.createElement('td');
                    td.textContent = nilai;
                    baris.appendChild(td);
                });

                const aksi = document.createElement('td');
                const tombol = document.createElement('button');

                tombol.textContent = 'Hapus';
                tombol.className = 'btn-delete';

                tombol.addEventListener('click', () => {
                    hapusBuku(buku.id);
                });

                aksi.appendChild(tombol);
                baris.appendChild(aksi);

                daftarBuku.appendChild(baris);
            });

        } catch (error) {
            daftarBuku.innerHTML = '';

            const baris = document.createElement('tr');
            const kolom = document.createElement('td');

            kolom.colSpan = 6;
            kolom.className = 'empty';
            kolom.textContent = error.message;

            baris.appendChild(kolom);
            daftarBuku.appendChild(baris);
        }
    }

    // Menambahkan buku melalui API
    formBuku.addEventListener('submit', async function(event) {
        event.preventDefault();

        const dataBuku = {
            kode_buku: document.getElementById('kode_buku').value.trim(),
            judul_buku: document.getElementById('judul_buku').value.trim(),
            penulis: document.getElementById('penulis').value.trim(),
            stok: document.getElementById('stok').value
        };

        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: getHeaders(true),
                body: JSON.stringify(dataBuku)
            });

            const hasil = await response.json();

            if (!response.ok) {
                const detailError = hasil.errors
                    ? Object.values(hasil.errors).flat().join('\n')
                    : hasil.pesan || 'Gagal menambahkan buku.';

                tampilkanPesan(detailError, 'error');
                return;
            }

            tampilkanPesan(
                hasil.pesan || 'Buku berhasil ditambahkan.',
                'success'
            );

            formBuku.reset();
            tampilkanBuku();

        } catch (error) {
            tampilkanPesan(
                'Terjadi kesalahan: ' + error.message,
                'error'
            );
        }
    });

    // Menghapus buku melalui API
    async function hapusBuku(id) {
        if (!confirm('Apakah kamu yakin ingin menghapus buku ini?')) {
            return;
        }

        try {
            const response = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: getHeaders()
            });

            const hasil = await response.json();

            if (!response.ok) {
                throw new Error(
                    hasil.pesan || 'Gagal menghapus buku.'
                );
            }

            tampilkanPesan(
                hasil.pesan || 'Buku berhasil dihapus.',
                'success'
            );

            tampilkanBuku();

        } catch (error) {
            tampilkanPesan(error.message, 'error');
        }
    }

    // Jalankan saat halaman dibuka
    tampilkanBuku();
</script>

</body>
</html>
