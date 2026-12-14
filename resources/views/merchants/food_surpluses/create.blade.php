<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Makanan - FoodRescue</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px 20px;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #26352b;
        }

        .container {
            max-width: 720px;
            margin: auto;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #237a45;
            text-decoration: none;
            font-weight: bold;
        }

        .card {
            background: white;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
        }

        .header {
            margin-bottom: 28px;
        }

        .header h1 {
            margin: 0 0 10px;
            font-size: 27px;
            color: #237a45;
        }

        .header p {
            margin: 0;
            color: #77847b;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 14px;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce5de;
            border-radius: 9px;
            font-size: 14px;
            font-family: inherit;
            background: #fff;
            outline: none;
            transition: 0.2s;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #237a45;
            box-shadow: 0 0 0 3px rgba(35,122,69,0.1);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error {
            margin-top: 7px;
            color: #dc3545;
            font-size: 13px;
        }

        .alert {
            padding: 13px 15px;
            margin-bottom: 20px;
            border-radius: 9px;
            background: #fff0f0;
            color: #bd3030;
            font-size: 14px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .btn {
            display: inline-block;
            padding: 13px 22px;
            border: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            text-align: center;
        }

        .btn-primary {
            flex: 1;
            background: #237a45;
            color: white;
        }

        .btn-primary:hover {
            background: #195e34;
        }

        .btn-secondary {
            background: #edf1ee;
            color: #435148;
        }

        .btn-secondary:hover {
            background: #dfe7e1;
        }

        .required {
            color: #dc3545;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .card {
                padding: 22px 17px;
            }

            .header h1 {
                font-size: 23px;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('food-surpluses.index') }}" class="back-link">
        ← Kembali ke Food Surplus
    </a>

    <div class="card">

        <div class="header">
            <h1>Tambah Makanan</h1>
            <p>
                Bagikan makanan berlebih dari tokomu agar bisa
                dimanfaatkan oleh orang yang membutuhkan.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert">
                Ada data yang belum benar. Silakan periksa kembali form kamu.
            </div>
        @endif

        <form action="{{ route('food-surpluses.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="merchant_id">
                    Pilih Toko <span class="required">*</span>
                </label>

                <select name="merchant_id" id="merchant_id" required>
                    <option value="">-- Pilih Toko Saya --</option>

                    @foreach($merchants as $merchant)
                        <option value="{{ $merchant->id }}"
                            {{ old('merchant_id') == $merchant->id ? 'selected' : '' }}>
                            {{ $merchant->merchant_name }}
                        </option>
                    @endforeach
                </select>

                @error('merchant_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="food_name">
                    Nama Makanan <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="food_name"
                    name="food_name"
                    value="{{ old('food_name') }}"
                    placeholder="Contoh: Nasi kotak ayam"
                    required
                >

                @error('food_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="image">Foto Makanan (Opsional)</label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                >
                <small style="color: #77847b; display: block; margin-top: 5px;">
                    Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2MB.
                </small>

                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Makanan</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Jelaskan kondisi makanan, isi, atau informasi lainnya..."
                >{{ old('description') }}</textarea>

                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="quantity">
                    Jumlah Porsi <span class="required">*</span>
                </label>

                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    value="{{ old('quantity') }}"
                    min="1"
                    placeholder="Contoh: 20"
                    required
                >

                @error('quantity')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="expired_at">
                    Tanggal Kedaluwarsa <span class="required">*</span>
                </label>

                <input
                    type="datetime-local"
                    id="expired_at"
                    name="expired_at"
                    value="{{ old('expired_at') }}"
                    min="{{ now()->format('Y-m-d\TH:i') }}"
                    required
                >

                @error('expired_at')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <input type="hidden" name="status" value="available">

            <div class="button-group">
                <a href="{{ route('food-surpluses.index') }}" class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Makanan
                </button>
            </div>

        </form>
    </div>
</div>

</body>
</html>