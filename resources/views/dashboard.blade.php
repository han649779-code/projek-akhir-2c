<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard FoodRescue</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #333;
        }

        header {
            background: #237a45;
            color: white;
            padding: 22px 7%;
        }

        header h1 {
            margin: 0;
            font-size: 26px;
        }

        header p {
            margin-bottom: 0;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h2 {
            color: #237a45;
            font-size: 28px;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        .card h3 {
            color: #237a45;
            font-size: 21px;
        }

        .card p {
            color: #666;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            margin-top: 12px;
            margin-right: 5px;
            padding: 11px 16px;
            background: #237a45;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn:hover {
            background: #185c32;
        }

        .btn-secondary {
            background: #555;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #777;
        }
    </style>
</head>

<body>

<header>
    <h1>FoodRescue</h1>
    <p>Platform Pengelolaan dan Penyelamatan Makanan</p>
</header>

<div class="container">

    <div class="welcome">
        <h2>Dashboard FoodRescue</h2>
        <p>Selamat datang! Silakan pilih menu yang ingin kamu kelola.</p>
    </div>

    <div class="menu">

        <div class="card">
            <h3>Kelola Merchant</h3>
            <p>
                Kelola data merchant, informasi pemilik,
                alamat, nomor telepon, dan status merchant.
            </p>

            <a href="{{ route('merchants.index') }}" class="btn">
                Lihat Merchant
            </a>

            <a href="{{ route('merchants.create') }}" class="btn btn-secondary">
                + Tambah Merchant
            </a>
        </div>

        <div class="card">
            <h3>Kelola Food Surplus</h3>
            <p>
                Kelola informasi makanan berlebih,
                jumlah makanan, tanggal kedaluwarsa, dan status ketersediaan.
            </p>

            <a href="{{ route('food-surpluses.index') }}" class="btn">
                Lihat Makanan
            </a>

            <a href="{{ route('food-surpluses.create') }}" class="btn btn-secondary">
                + Tambah Makanan
            </a>
        </div>

    </div>
</div>

<footer>
    &copy; 2026 FoodRescue - Save Food, Save the Future
</footer>

</body>
</html>