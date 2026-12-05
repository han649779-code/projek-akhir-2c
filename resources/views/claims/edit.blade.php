<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Claim - FoodRescue</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px 16px;
            background: #f4f7f5;
            font-family: Arial, sans-serif;
            color: #26352b;
        }

        .container {
            max-width: 720px;
            margin: auto;
            padding: 30px;
            background: white;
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
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce5de;
            border-radius: 8px;
            font-size: 14px;
            font-family: Arial, sans-serif;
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

        button, .back {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
        }

        button { background: #237a45; color: white; }
        .back { background: #edf1ee; color: #435148; }

        @media(max-width: 600px) {
            .container { padding: 21px 17px; }
            .actions { flex-direction: column; }
            .actions > * { width: 100%; }
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Edit Claim</h1>
    <p class="subtitle">
        Perbarui jumlah makanan atau catatan pengajuanmu.
    </p>

    <div class="account">
        Penerima:
        <strong>{{ auth()->user()->name }}</strong>
    </div>

    @if($errors->any())
        <div class="error-box">
            <strong>Periksa kembali data:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('claims.update', $claim->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="food_surplus_id">Pilih Makanan</label>

        <select name="food_surplus_id" id="food_surplus_id" required>
            @foreach($foodSurpluses as $food)
                <option value="{{ $food->id }}"
                    {{ old('food_surplus_id', $claim->food_surplus_id) == $food->id ? 'selected' : '' }}>
                    {{ $food->food_name }}
                    - {{ $food->merchant->merchant_name ?? 'Toko' }}
                    (Stok: {{ $food->quantity }})
                </option>
            @endforeach
        </select>

        @error('food_surplus_id')
            <div class="field-error">{{ $message }}</div>
        @enderror

        <label for="quantity">Jumlah Klaim (Porsi)</label>

        <input
            type="number"
            name="quantity"
            id="quantity"
            min="1"
            value="{{ old('quantity', $claim->quantity) }}"
            required
        >

        @error('quantity')
            <div class="field-error">{{ $message }}</div>
        @enderror

        <label for="notes">Catatan</label>

        <textarea
            name="notes"
            id="notes"
            placeholder="Tuliskan catatan jika diperlukan..."
        >{{ old('notes', $claim->notes) }}</textarea>

        @error('notes')
            <div class="field-error">{{ $message }}</div>
        @enderror

        <div class="actions">
            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('claims.index') }}" class="back">Batal</a>
        </div>
    </form>

</div>
</body>
</html>