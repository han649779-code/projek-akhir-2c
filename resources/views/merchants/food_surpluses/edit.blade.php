<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Food Surplus - FoodRescue</title>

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
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .error {
            color: #d32f2f;
            font-size: 13px;
            margin-top: 5px;
        }

        .btn {
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-submit {
            background: #2e7d32;
            color: white;
        }

        .btn-back {
            background: #e0e0e0;
            color: #333;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        @media (max-width: 600px) {
            .card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">

        <h1>Edit Food Surplus</h1>
        <p class="subtitle">Perbarui informasi makanan yang tersedia.</p>

        <form action="{{ route('food-surpluses.update', $foodSurplus->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="merchant_id">Merchant</label>

                <select name="merchant_id" id="merchant_id" required>
                    <option value="">-- Pilih Merchant --</option>

                    @foreach($merchants as $merchant)
                        <option value="{{ $merchant->id }}"
                            {{ old('merchant_id', $foodSurplus->merchant_id) == $merchant->id ? 'selected' : '' }}>
                            {{ $merchant->merchant_name }}
                        </option>
                    @endforeach
                </select>

                @error('merchant_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="food_name">Nama Makanan</label>

                <input type="text"
                       name="food_name"
                       id="food_name"
                       value="{{ old('food_name', $foodSurplus->food_name) }}"
                       required>

                @error('food_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>

                <textarea name="description"
                          id="description">{{ old('description', $foodSurplus->description) }}</textarea>

                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="quantity">Jumlah</label>

                <input type="number"
                       name="quantity"
                       id="quantity"
                       value="{{ old('quantity', $foodSurplus->quantity) }}"
                       min="1"
                       required>

                @error('quantity')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="expired_at">Tanggal Kedaluwarsa</label>

                <input type="datetime-local"
                       name="expired_at"
                       id="expired_at"
                       value="{{ old('expired_at', $foodSurplus->expired_at->format('Y-m-d\TH:i')) }}"
                       required>

                @error('expired_at')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>

                <select name="status" id="status" required>
                    <option value="available" {{ old('status', $foodSurplus->status) == 'available' ? 'selected' : '' }}>
                        Available
                    </option>

                    <option value="claimed" {{ old('status', $foodSurplus->status) == 'claimed' ? 'selected' : '' }}>
                        Claimed
                    </option>

                    <option value="expired" {{ old('status', $foodSurplus->status) == 'expired' ? 'selected' : '' }}>
                        Expired
                    </option>
                </select>

                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <a href="{{ route('food-surpluses.index') }}" class="btn btn-back">
                    Kembali
                </a>

                <button type="submit" class="btn btn-submit">
                    Update Food Surplus
                </button>
            </div>

        </form>
    </div>
</div>

</body>
</html>