<?php
require_once 'koneksi.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

$sql = "SELECT * FROM produk WHERE 1=1";
if (!empty($search)) {
    $sql .= " AND (nama_produk LIKE '%$search%' OR kode_produk LIKE '%$search%')";
}
if (!empty($kategori)) {
    $sql .= " AND kategori = '$kategori'";
}
$sql .= " ORDER BY kategori, nama_produk";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Barang - Sistem Kasir</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background-color: #1a237e;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .filter-section form {
            display: flex;
            gap: 10px;
        }

        input[type="text"], select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            flex: 1;
        }

        button {
            padding: 8px 20px;
            background-color: #1a237e;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #283593;
        }

        .stock-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .stock-table th, .stock-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .stock-table th {
            background-color: #1a237e;
            color: white;
        }

        .stock-table tr:hover {
            background-color: #f5f5f5;
        }

        .stock-warning {
            color: #ff3d00;
            font-weight: bold;
        }

        .back-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #666;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }

        .back-button:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Stock Barang</h1>
        </div>

        <div class="filter-section">
            <form method="GET">
                <input type="text" name="search" placeholder="Cari produk..." value="<?php echo htmlspecialchars($search); ?>">
                <select name="kategori">
                    <option value="">Semua Kategori</option>
                    <option value="Snack" <?php echo $kategori == 'Snack' ? 'selected' : ''; ?>>Snack</option>
                    <option value="Minuman" <?php echo $kategori == 'Minuman' ? 'selected' : ''; ?>>Minuman</option>
                </select>
                <button type="submit">Cari</button>
            </form>
        </div>

        <table class="stock-table">
            <thead>
                <tr>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['kode_produk']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                            <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                            <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td class="<?php echo $row['stok'] < 10 ? 'stock-warning' : ''; ?>">
                                <?php echo $row['stok']; ?>
                                <?php if($row['stok'] < 10) echo " (Stok Menipis!)"; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Tidak ada data produk</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="mainpage.html" class="back-button">Kembali ke Menu Utama</a>
    </div>
</body>
</html>
<?php $conn->close(); ?>