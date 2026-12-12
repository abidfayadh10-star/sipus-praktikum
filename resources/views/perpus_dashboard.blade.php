<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard E-Perpustakaan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        .navbar {
            background: #102a43;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 21px;
        }

        .container {
            max-width: 1000px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .welcome h2 {
            color: #102a43;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #64748b;
            line-height: 1.8;
        }

        .badge {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            color: white;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .pustakawan {
            background: #d97706;
        }

        .anggota {
            background: #16a34a;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .menu-card h3 {
            margin-bottom: 12px;
            color: #102a43;
        }

        .menu-card p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #1e40af;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
        }

        .btn:hover {
            background: #1e3a8a;
        }

        .logout {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .logout:hover {
            background: #b91c1c;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 18px 20px;
            }

            .navbar h2 {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <h2>E-Perpustakaan</h2>

    <form action="{{ url('/perpus/logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout">Logout</button>
    </form>
</nav>

<div class="container">

    <div class="welcome">
        <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>

        <p>
            Email: <b>{{ Auth::user()->email }}</b>
            <br>
            Role:
            <span class="badge {{ Auth::user()->role }}">
                {{ Auth::user()->role }}
            </span>
        </p>
    </div>

    <div class="menu">

        <div class="menu-card">
            <h3>Kelola Buku</h3>
            <p>Halaman khusus pustakawan untuk mengelola koleksi buku perpustakaan.</p>
            <a href="{{ url('/perpus/kelola-buku') }}" class="btn">
                Buka Kelola Buku
            </a>
        </div>

        <div class="menu-card">
            <h3>Pinjam Buku</h3>
            <p>Halaman khusus anggota untuk mengakses layanan peminjaman buku.</p>
            <a href="{{ url('/perpus/pinjam-buku') }}" class="btn">
                Buka Pinjam Buku
            </a>
        </div>

    </div>

</div>

</body>
</html>
