<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodRescue - Dashboard</title>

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
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .brand h1 {
            margin: 0;
            font-size: 26px;
        }

        .brand p {
            margin: 7px 0 0;
            font-size: 14px;
        }

        .account {
            position: relative;
        }

        .account summary {
            list-style: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 15px;
            border-radius: 8px;
            background: rgba(255,255,255,.15);
            font-weight: bold;
        }

        .account summary::-webkit-details-marker {
            display: none;
        }

        .account summary:hover {
            background: rgba(255,255,255,.25);
        }

        .avatar {
            width: 34px;
            height: 34px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: white;
            color: #237a45;
            border-radius: 50%;
            font-weight: bold;
        }

        .account-menu {
            position: absolute;
            top: 55px;
            right: 0;
            width: 230px;
            background: white;
            color: #333;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,.15);
            z-index: 10;
        }

        .account-info {
            padding-bottom: 12px;
            border-bottom: 1px solid #eee;
            margin-bottom: 12px;
        }

        .account-info strong {
            display: block;
            margin-bottom: 5px;
        }

        .account-info small {
            color: #777;
            word-break: break-word;
        }

        .logout-button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 6px;
            background: #fff0f0;
            color: #c62828;
            font-weight: bold;
            cursor: pointer;
            text-align: left;
        }

        .logout-button:hover {
            background: #ffdddd;
        }

        .auth-buttons {
            display: flex;
            gap: 10px;
        }

        .auth-buttons a {
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .login-button {
            color: white;
            border: 1px solid white;
        }

        .register-button {
            background: white;
            color: #237a45;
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

        .welcome p {
            line-height: 1.6;
        }

        .success-message {
            padding: 13px 16px;
            margin-bottom: 20px;
            border-radius: 8px;
            color: #237a45;
            background: #e8f4ec;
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
            box-shadow: 0 3px 12px rgba(0,0,0,.07);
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

        @media (max-width: 600px) {
            header {
                padding: 18px 5%;
            }

            .brand h1 {
                font-size: 23px;
            }

            .container {
                margin: 25px auto;
            }

            .account-menu {
                right: 0;
            }
        }
    </style>
</head>

<body>

<header>

    <div class="brand">
        <h1>FoodRescue</h1>
        <p>Platform Pengelolaan dan Penyelamatan Makanan</p>
    </div>

    @auth
        <details class="account">
            <summary>
                <span class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>

                <span>
                    {{ auth()->user()->name }}
                </span>

                <span>⌄</span>
            </summary>

            <div class="account-menu">

                <div class="account-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ auth()->user()->email }}</small>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-button">
                        ↪ Logout
                    </button>
                </form>

            </div>
        </details>
    @else
        <div class="auth-buttons">
            <a href="{{ route('login') }}" class="login-button">
                Login
            </a>

            <a href="{{ route('register') }}" class="register-button">
                Daftar
            </a>
        </div>
    @endauth

</header>

<div class="container">

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="welcome">
        <h2>Dashboard FoodRescue</h2>

        @auth
            <p>
                Halo, {{ auth()->user()->name }}!
                Selamat datang kembali di FoodRescue.
            </p>
        @else
            <p>
                Selamat datang di FoodRescue!
                Platform untuk mengelola dan menyelamatkan makanan.
            </p>
        @endauth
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
                jumlah makanan, tanggal kedaluwarsa,
                dan status ketersediaan.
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