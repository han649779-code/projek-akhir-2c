<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buka Toko - FoodRescue</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f3f7f3;
            color: #26352b;
        }

        .container {
            max-width: 700px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.07);
        }

        h1 {
            color: #237a45;
            margin-top: 0;
        }

        .subtitle {
            color: #666;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 17px 0 7px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd8ce;
            border-radius: 7px;
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error {
            color: #c62828;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button, .back {
            border: none;
            padding: 12px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        button {
            background: #237a45;
            color: white;
        }

        .back {
            background: #666;
            color: white;
        }

        button:hover {
            background: #174d35;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Buka Toko FoodRescue</h1>
    <p class="subtitle">
        Daftarkan tokomu agar bisa membagikan makanan berlebih.
    </p>

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        <div class="error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('merchants.store') }}" method="POST">
        @csrf

        <label for="username">Username Toko</label>
        <input
            type="text"
            name="username"
            id="username"
            value="{{ old('username') }}"
            placeholder="Contoh: warungberkah"
            required
        >

        <label for="merchant_name">Nama Toko</label>
        <input
            type="text"
            name="merchant_name"
            id="merchant_name"
            value="{{ old('merchant_name') }}"
            placeholder="Masukkan nama toko"
            required
        >

        <label for="address">Alamat Toko</label>
        <textarea
            name="address"
            id="address"
            placeholder="Masukkan alamat lengkap"
            required
        >{{ old('address') }}</textarea>

        <label for="phone">Nomor Telepon</label>
        <input
            type="text"
            name="phone"
            id="phone"
            value="{{ old('phone') }}"
            placeholder="Contoh: 081234567890"
        >

        <label for="description">Deskripsi Toko</label>
        <textarea
            name="description"
            id="description"
            placeholder="Ceritakan sedikit tentang tokomu"
        >{{ old('description') }}</textarea>

        <label for="status">Status Toko</label>
        <select name="status" id="status" required>
            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                Aktif
            </option>
            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                Tidak Aktif
            </option>
        </select>

        <div class="buttons">
            <a href="{{ route('merchants.index') }}" class="back">
                Kembali
            </a>

            <button type="submit">
                Simpan Toko
            </button>
        </div>
    </form>

</div>

</body>
</html>