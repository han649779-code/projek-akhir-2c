<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Food Surplus - FoodRescue</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7f2;
            color: #333;
        }

        .container {
            width: 90%;
            max-width: 700px;
            margin: 40px auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        h1 {
            color: #2e7d32;
            margin-bottom: 25px;
        }

        .detail {
            margin-bottom: 18px;
        }

        .detail label {
            display: block;
            color: #777;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .detail p {
            font-size: 16px;
            font-weight: bold;
        }

        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            text-transform: capitalize;
        }

        .available {
            background: #d4edda;
            color: #155724;
        }

        .claimed {
            background: #fff3cd;
            color: #856404;
        }

        .expired {
            background: #f8d7da;
            color: #721c24;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-back {
            background: #e0e0e0;
            color: #333;
        }

        .btn-edit {
            background: #f9a825;
            color: #222;
        }

        .btn-delete {
            background: #d32f2f;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">

        <h1>Detail Food Surplus</h1>

        <div class="detail">
            <label>Nama Makanan</label>
            <p>{{ $foodSurplus->food_name }}</p>
        </div>

        <div class="detail">
            <label>Merchant</label>
            <p>{{ $foodSurplus->merchant->merchant_name ?? '-' }}</p>
        </div>

        <div class="detail">
            <label>Deskripsi</label>
            <p>{{ $foodSurplus->description ?? '-' }}</p>
        </div>

        <div class="detail">
            <label>Jumlah</label>
            <p>{{ $foodSurplus->quantity }}</p>
        </div>

        <div class="detail">
            <label>Tanggal Kedaluwarsa</label>
            <p>{{ $foodSurplus->expired_at->format('d-m-Y H:i') }}</p>
        </div>

        <div class="detail">
            <label>Status</label>
            <span class="badge {{ $foodSurplus->status }}">
                {{ $foodSurplus->status }}
            </span>
        </div>

        <div class="actions">
            <a href="{{ route('food-surpluses.index') }}" class="btn btn-back">
                Kembali
            </a>

            <a href="{{ route('food-surpluses.edit', $foodSurplus->id) }}" class="btn btn-edit">
                Edit
            </a>

            <form action="{{ route('food-surpluses.destroy', $foodSurplus->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-delete">
                    Hapus
                </button>
            </form>
        </div>

    </div>
</div>

</body>
</html>