<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk Jajanan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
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
        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .produk {
            background-color: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .produk img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 4px;
        }
        .produk h3 {
            margin: 10px 0;
            color: #333;
        }
        .harga {
            color: #e44d26;
            font-weight: bold;
            font-size: 1.2em;
            margin-bottom: 10px;
        }
        .beli-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        .beli-btn:hover {
            background-color: #45a049;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
                .button-container {
            text-align: center;
            margin: 20px 0;
            padding: 20px;
        }
        .button-container input[type="button"] {
            padding: 10px 20px;
            margin: 0 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            background-color: #4CAF50;
            color: white;
        }
        .button-container input[type="button"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="mainpage.html"><i class="fas fa-arrow-left back-arrow"></i> Kembali</a>
    </div>
    <h1>Daftar Jajanan</h1>
    <div class="menu">
        <div class="produk">
            <img src="https://parto.id/asset/foto_produk/9UwtN3qZEW0UyvkjTWuWaoSTmfGQrkWZ9fdYW8OP.jpg" alt="Air Mineral">
            <h3>Air Mineral</h3>
            <div class="harga">Rp 5.000</div>
            <button class="beli-btn">Beli</button>
        </div>
        <div class="produk">
            <img src="https://cf.shopee.co.id/file/id-11134207-7r98q-lssf8nzjze6503" alt="Mini Ciki">
            <h3>Mini Ciki</h3>
            <div class="harga">Rp 2.000</div>
            <button class="beli-btn">Beli</button>
        </div>
        <div class="produk">
            <img src="https://id-test-11.slatic.net/p/29db0dcdd6d9f73be70ce6a98431d719.jpg" alt="Pop Mie">
            <h3>Pop Mie</h3>
            <div class="harga">Rp 7.000</div>
            <button class="beli-btn">Beli</button>
        </div>
        <div class="produk">
            <img src="https://img.freepik.com/premium-photo/iced-matcha-green-tea-latte-plastic-cup-with-ice-isolated-white-background_641503-300299.jpg" alt="Matcha Latte">
            <h3>Matcha Latte</h3>
            <div class="harga">Rp 12.000</div>
            <button class="beli-btn">Beli</button>
        </div>
        <div class="produk">
            <img src="https://images-cdn.ubuy.co.id/66fd049c2bd2d8369b4d4020-pocky-biscuit-stick-6-flavors-variety.jpg" alt="Pocky">
            <h3>Pocky</h3>
            <div class="harga">Rp 8.000</div>
            <button class="beli-btn">Beli</button>
        </div>
        <div class="produk">
            <img src="https://id-test-11.slatic.net/p/71b15c83a0b3f4124560291a0eb75c7f.jpg" alt="Silverqueen">
            <h3>Silverqueen</h3>
            <div class="harga">Rp 15.000</div>
            <button class="beli-btn">Beli</button>
        </div>
        <div class="produk">
            <img src="https://img.lazcdn.com/g/p/7152734d16d244071c470484d9c1ba03.jpg_960x960q80.jpg_.webp" alt="Cimory">
            <h3>Cimory</h3>
            <div class="harga">Rp 10.000</div>
            <button class="beli-btn">Beli</button>
        </div>
        <div class="produk">
            <img src="https://p16-oec-va.ibyteimg.com/tos-maliva-i-o3syd03w52-us/8fbcc1cc5a8f414bbbd6dc1205d6225b~tplv-o3syd03w52-resize-webp:800:800.webp?dr=15584&t=555f072d&ps=933b5bde&shp=6ce186a1&shcp=e1be8f53&idc=my&from=1826719393" alt="Yupi">
            <h3>Yupi</h3>
            <div class="harga">Rp 5.000</div>
            <button class="beli-btn">Beli</button>
        </div>

    </div>
</body>
</html>