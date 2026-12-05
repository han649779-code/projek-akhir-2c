<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Claim - FoodRescue</title>

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            margin: 0;
            padding: 30px 16px;
            color: #26352b;
        }

        .container {
            max-width: 720px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        h1 { color: #237a45; margin-top: 0; }
        .subtitle { color: #77847b; line-height: 1.5; margin-bottom: 25px; }

        .account {
            padding: 14px;
            background: #e8f4ec;
            color: #237a45;
            border-radius: 9px;
            margin-bottom: 22px;
            line-height: 1.5;
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce5de;
            border-radius: 8px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        textarea { resize: vertical; min-height: 100px; }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #237a45;
        }

        .error-box {
            background: #fdeaea;
            color: #b42318;
            padding: 13px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .field-error {
            color: #b42318;
            font-size: 13px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
        }

        .btn-primary { background: #237a45; color: white; }
        .btn-secondary { background: #edf1ee; color: #435148; }

        .empty-note {
            background: #fff4dc;
            color: #805800;
            padding: 15px;
            border-radius: 8px;
            line-height: 1.5;
        }

        @media(max-width: 600px) {
            .container { padding: 21px 17px; }
            .actions { flex-direction: column; }
            .actions .btn { width: 100%; }
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Buat Claim</h1>
    <p class="subtitle">
        Ajukan permintaan makanan surplus yang tersedia di FoodRescue.
    </p>

    <div class="account">
        Pengajuan ini akan dibuat menggunakan akun:
        <strong>{{ auth()->user()->name }}</strong>
        ({{ auth()->user()->email }})
    </div>

    @if($errors->any())
        <div class="error-box">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($foodSurpluses->isEmpty())
        <div class="empty-note">
            Saat ini belum ada makanan yang tersedia untuk diklaim.
        </div>

        <div class="actions">
            <a href="{{ route('food-surpluses.index') }}" class="btn btn-secondary">
                Lihat Food Surplus
            </a>
            <a href="{{ route('claims.index') }}" class="btn btn-secondary">
                Kembali ke Claim
            </a>
        </div>
    @else

        <form action="{{ route('claims.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="food_surplus_id">Pilih Makanan</label>

                <select name="food_surplus_id" id="food_surplus_id" required>
                    <option value="">-- Pilih Makanan --</option>

                    @foreach($foodSurpluses as $food)
                        <option value="{{ $food->id }}"
                            {{ old('food_surplus_id') == $food->id ? 'selected' : '' }}>
                            {{ $food->food_name }}
                            - Stok: {{ $food->quantity }} porsi
                            - {{ $food->merchant->merchant_name ?? 'Toko' }}
                        </option>
                    @endforeach
                </select>

                @error('food_surplus_id')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="quantity">Jumlah yang Diminta (Porsi)</label>

                <input
                    type="number"
                    name="quantity"
                    id="quantity"
                    min="1"
                    value="{{ old('quantity', 1) }}"
                    required
                >

                @error('quantity')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="notes">Catatan (Opsional)</label>

                <textarea
                    name="notes"
                    id="notes"
                    placeholder="Tuliskan catatan untuk pemilik toko..."
                >{{ old('notes') }}</textarea>

                @error('notes')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">
                    Kirim Pengajuan Claim
                </button>

                <a href="{{ route('food-surpluses.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    @endif

</div>
</body>
</html>