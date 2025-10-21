<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f8f8;
        }
        .navbar {
            background-color: #333;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .navbar a:hover {
            color: #ddd;
        }
        .back-arrow {
            font-size: 20px;
        }
        .header {
            background-color: #3478edff;
            color: white;
            padding: 10px;
            text-align: center;
        }
        .menu {
            margin-top: 20px;
            text-align: center;
        }
        .menu-item {
            display: inline-block;
            width: 250px;
            height: 100px;
            margin: 10px;
            padding: 15px;
            background-color: #f0f0f0;
            border: 1px solid #ddd;
            border-radius: 5px;
            color: #1b1b1b;
            vertical-align: top;
        }
        .menu-item h3 {
            margin: 0 0 10px 0;
        }
        .menu-item p {
            margin: 0;
            font-size: 14px;
        }
        .menu-item:hover {
            background-color: #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="Login.php"><i class="fas fa-arrow-left back-arrow"></i> Kembali</a>
        <a href="mainpage.php"><i class="fas fa-home"></i> Home</a>
    </div>

    <div class="header">
        <h1>Kasir</h1>
        <p>Selamat Datang di Aplikasi Kasir</p>
    </div>

    <div class="menu">
        <a href="transaksi.php" class="menu-item">
            <h3>Transaksi Baru</h3>
            <p>transaksi penjualan baru</p>
        </a>
        <a href="produk.html" class="menu-item">
            <h3>Daftar Produk</h3>
            <p>data produk</p>
        </a>
        <a href="laporan.php" class="menu-item">
            <h3>Laporan</h3>
            <p>laporan penjualan</p>
        </a>
    </div>
</body>
</html>