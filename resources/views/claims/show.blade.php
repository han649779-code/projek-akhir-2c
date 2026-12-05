<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Claim - FoodRescue</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px;
            background: #f4f7f5;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        h1 { color: #237a45; margin-top: 0; }

        .detail {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .detail strong {
            display: block;
            margin-bottom: 7px;
            color: #666;
        }

        .detail span { font-size: 16px; }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: #e8f4ec;
            color: #237a45;
            font-weight: bold;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .back { background: #e8ece9; color: #333; }
        .edit { background: #237a45; color: white; }

        @media (max-width: 600px) {
            body { padding: 15px; }
            .container { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Detail Claim</h1>
    <p>Informasi lengkap pengajuan makanan surplus.</p>

    <div class="detail">
        <strong>ID Claim</strong>
        <span>#{{ $claim->id }}</span>
    </div>

    <div class="detail">
        <strong>Nama Penerima</strong>
        <span>{{ $claim->user->name ?? '-' }}</span>
    </div>

    <div class="detail">
        <strong>Nama Makanan</strong>
        <span>{{ $claim->foodSurplus->food_name ?? '-' }}</span>
    </div>

    <div class="detail">
        <strong>Nama Merchant</strong>
        <span>{{ $claim->foodSurplus->merchant->merchant_name ?? '-' }}</span>
    </div>

    <div class="detail">
        <strong>Jumlah Klaim</strong>
        <span>{{ $claim->quantity }}</span>
    </div>

    <div class="detail">
        <strong>Status</strong>
        <span class="status">{{ ucfirst($claim->status) }}</span>
    </div>

    <div class="detail">
        <strong>Catatan</strong>
        <span>{{ $claim->notes ?: 'Tidak ada catatan.' }}</span>
    </div>

    <div class="detail">
        <strong>Tanggal Pengajuan</strong>
        <span>{{ $claim->created_at->format('d-m-Y H:i') }}</span>
    </div>

    <div class="actions">
        <a href="{{ route('claims.index') }}" class="btn back">
            Kembali
        </a>

        @if($claim->status === 'pending')
            <a href="{{ route('claims.edit', $claim->id) }}" class="btn edit">
                Edit Claim
            </a>
        @endif
    </div>
</div>

</body>
</html>