<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Baru - Kasir</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f0f0f0;
        }
        .header {
            background-color: #3d3df1ff;
            color: white;
            padding: 15px;
            text-align: center;
            margin-bottom: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .transaction-form {
            max-width: 1000px;
            margin: 0 auto;
            padding: 30px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .form-header {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }
        select {
            background-color: white;
        }
        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .product-table th,
        .product-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .product-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        .product-row input,
        .product-row select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: white;
        }
        .product-row input[readonly] {
            background-color: #f8f9fa;
            border: 1px solid #eee;
        }
        .total-section {
            margin-top: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            text-align: right;
        }
        .total-section p {
            font-size: 1.2em;
            margin: 0;
            color: #333;
        }
        .total-amount {
            font-size: 1.5em;
            font-weight: bold;
            color: #4CAF50;
        }
        .button-group {
            margin-top: 30px;
            text-align: center;
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        .button {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .button-primary {
            background-color: #394ae6ff;
            color: white;
        }
        .button-secondary {
            background-color: #666;
            color: white;
        }
        .button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Transaksi Baru</h1>
    </div>

    <form class="transaction-form" action="mainpage.html" method="post">
        <div class="form-header">
            <div class="form-group">
                <label for="tanggal">Tanggal:</label>
                <input type="date" id="tanggal" name="tanggal" required>
            </div>
            <div class="form-group">
                <label for="nomor">Nomor Transaksi:</label>
                <input type="text" id="nomor" name="nomor" value="TRX-001" readonly>
            </div>
        </div>

        <table class="product-table">
            <thead>
                <tr>
                    <th style="width: 40%">Produk</th>
                    <th style="width: 20%">Jumlah</th>
                    <th style="width: 20%">Harga</th>
                    <th style="width: 20%">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr class="product-row">
                    <td>
                        <select name="produk1" required>
                            <option value="">Pilih Produk</option>
                            <option value="air_mineral">Air Mineral (Rp 5.000)</option>
                            <option value="mini_ciki">Mini Ciki (Rp 2.000)</option>
                            <option value="pop_mie">Pop Mie (Rp 7.000)</option>
                            <option value="matcha_latte">Matcha Latte (Rp 12.000)</option>
                            <option value="pocky">Pocky (Rp 8.000)</option>
                            <option value="silverqueen">Silverqueen (Rp 15.000)</option>
                            <option value="cimory">Cimory (Rp 10.000)</option>
                            <option value="yupi">Yupi (Rp 5.000)</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" name="jumlah1" min="1" value="1" required>
                    </td>
                    <td>
                        <input type="text" value="Rp 0" readonly>
                    </td>
                    <td>
                        <input type="text" value="Rp 0" readonly>
                    </td>
                </tr>
                <tr class="product-row">
                    <td>
                        <select name="produk2">
                            <option value="">Pilih Produk</option>
                            <option value="air_mineral">Air Mineral (Rp 5.000)</option>
                            <option value="mini_ciki">Mini Ciki (Rp 2.000)</option>
                            <option value="pop_mie">Pop Mie (Rp 7.000)</option>
                            <option value="matcha_latte">Matcha Latte (Rp 12.000)</option>
                            <option value="pocky">Pocky (Rp 8.000)</option>
                            <option value="silverqueen">Silverqueen (Rp 15.000)</option>
                            <option value="cimory">Cimory (Rp 10.000)</option>
                            <option value="yupi">Yupi (Rp 5.000)</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" name="jumlah2" min="1" value="1">
                    </td>
                    <td>
                        <input type="text" value="Rp 0" readonly>
                    </td>
                    <td>
                        <input type="text" value="Rp 0" readonly>
                    </td>
                </tr>
                <tr class="product-row">
                    <td>
                        <select name="produk3">
                            <option value="">Pilih Produk</option>
                            <option value="air_mineral">Air Mineral (Rp 5.000)</option>
                            <option value="mini_ciki">Mini Ciki (Rp 2.000)</option>
                            <option value="pop_mie">Pop Mie (Rp 7.000)</option>
                            <option value="matcha_latte">Matcha Latte (Rp 12.000)</option>
                            <option value="pocky">Pocky (Rp 8.000)</option>
                            <option value="silverqueen">Silverqueen (Rp 15.000)</option>
                            <option value="cimory">Cimory (Rp 10.000)</option>
                            <option value="yupi">Yupi (Rp 5.000)</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" name="jumlah3" min="1" value="1">
                    </td>
                    <td>
                        <input type="text" value="Rp 0" readonly>
                    </td>
                    <td>
                        <input type="text" value="Rp 0" readonly>
                    </td>
                </tr>
                <tr class="product-row">
                    <td>
                        <select name="produk4">
                            <option value="">Pilih Produk</option>
                            <option value="air_mineral">Air Mineral (Rp 5.000)</option>
                            <option value="mini_ciki">Mini Ciki (Rp 2.000)</option>
                            <option value="pop_mie">Pop Mie (Rp 7.000)</option>
                            <option value="matcha_latte">Matcha Latte (Rp 12.000)</option>
                            <option value="pocky">Pocky (Rp 8.000)</option>
                            <option value="silverqueen">Silverqueen (Rp 15.000)</option>
                            <option value="cimory">Cimory (Rp 10.000)</option>
                            <option value="yupi">Yupi (Rp 5.000)</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" name="jumlah4" min="1" value="1">
                    </td>
                    <td>
                        <input type="text" value="Rp 0" readonly>
                    </td>
                    <td>
                        <input type="text" value="Rp 0" readonly>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="total-section">
            <p>Total: <span class="total-amount">Rp 0</span></p>
        </div>

        <div class="button-group">
            <button type="submit" class="button button-primary" onclick="location.href='laporan.php'">Simpan Transaksi</button>
            <a href="mainpage.html" class="button button-secondary">Batal</a>
        </div>
    </form>


</body>
</html>