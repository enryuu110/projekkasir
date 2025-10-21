<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Kasir</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f1f5f9;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: #2563eb;
      color: white;
      text-align: center;
      padding: 20px 0;
    }

    h1 {
      margin: 0;
      font-size: 24px;
    }

    main {
      padding: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    th, td {
      padding: 12px 15px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #3b82f6;
      color: white;
    }

    tr:hover {
      background-color: #f1f5f9;
    }

    .total {
      font-weight: bold;
      background-color: #e2e8f0;
    }

    .btn-cetak {
      display: inline-block;
      background-color: #3b82f6;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      margin-bottom: 15px;
      cursor: pointer;
      transition: 0.2s;
    }

    .btn-cetak:hover {
      background-color: #1d4ed8;
    }
  </style>
</head>
<body>
  <header>
    <h1>Laporan Transaksi Kasir</h1>
  </header>

  <main>
    <a href="#" class="btn-cetak" onclick="window.print()">🖨 Cetak Laporan</a>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Tanggal</th>
          <th>Nama Kasir</th>
          <th>Nama Barang</th>
          <th>Jumlah</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>21-10-2025</td>
          <td>Rina</td>
          <td>Indomie Goreng</td>
          <td>10</td>
          <td>Rp 150.000</td>
        </tr>
        <tr>
          <td>2</td>
          <td>21-10-2025</td>
          <td>Doni</td>
          <td>Aqua 600ml</td>
          <td>20</td>
          <td>Rp 100.000</td>
        </tr>
        <tr>
          <td>3</td>
          <td>21-10-2025</td>
          <td>Rina</td>
          <td>Snack Ring</td>
          <td>15</td>
          <td>Rp 75.000</td>
        </tr>
        <tr class="total">
          <td colspan="5">Total Penjualan</td>
          <td>Rp 325.000</td>
        </tr>
      </tbody>
    </table>
  </main>

</body>
</html>
