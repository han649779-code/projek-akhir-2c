<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Merchant - FoodRescue</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f5;
            padding: 30px 15px;
            margin: 0;
            color: #333;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        h1 {
            color: #237a45;
        }

        .item {
            padding: 12px 0;
            border-bottom: 1px solid #ddd;
        }

        .label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            background: #237a45;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        .back {
            background: #666;
        }

        .notice {
            margin-top: 18px;
            padding: 12px;
            background: #e8f4ec;
            color: #237a45;
            border-radius: 6px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Detail Merchant</h1>

    <div class="item">
        <span class="label">Username Merchant</span>
        {{ $merchant->username }}
    </div>

    <div class="item">
        <span class="label">Nama Merchant</span>
        {{ $merchant->merchant_name }}
    </div>

    <div class="item">
        <span class="label">Alamat</span>
        {{ $merchant->address }}
    </div>

    <div class="item">
        <span class="label">Nomor Telepon</span>
        {{ $merchant->phone ?? '-' }}
    </div>

    <div class="item">
        <span class="label">Deskripsi</span>
        {{ $merchant->description ?? '-' }}
    </div>

    <div class="item">
        <span class="label">Status</span>
        {{ ucfirst($merchant->status) }}
    </div>

    <div class="item">
        <span class="label">Tanggal Dibuat</span>
        {{ $merchant->created_at->format('d-m-Y H:i') }}
    </div>

    <a href="{{ route('merchants.index') }}" class="btn back">
        Kembali
    </a>

    @auth
        @if((int) $merchant->user_id === (int) auth()->id())
            <a href="{{ route('merchants.edit', $merchant->id) }}" class="btn">
                Edit Merchant
            </a>
        @else
            <div class="notice">
                Kamu hanya dapat melihat detail toko ini.
            </div>
        @endif
    @else
        <div class="notice">
            Login terlebih dahulu jika ingin membuka dan mengelola toko sendiri.
        </div>
    @endauth

</div>

</body>
</html>