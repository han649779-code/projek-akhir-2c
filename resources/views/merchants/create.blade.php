<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Merchant - FoodRescue</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f5f4;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 32px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        h1 {
            color: #267b4c;
            margin-top: 0;
        }

        p {
            color: #555;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 18px 0 8px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        button {
            margin-top: 24px;
            background: #267b4c;
            color: white;
            padding: 13px 22px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #1c603a;
        }

        .back {
            display: inline-block;
            margin-left: 10px;
            color: #267b4c;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Tambah Merchant</h1>
    <p>Masukkan informasi merchant FoodRescue.</p>

    @if ($errors->any())
        <div style="color: #dc2626;">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('merchants.store') }}" method="POST">
        @csrf

        <label>Username Merchant</label>
        <input
            type="text"
            name="username"
            value="{{ old('username') }}"
            placeholder="Contoh: warung_bahagia"
            required
        >
        <small>Username dibuat sendiri oleh pemilik dan harus unik.</small>
        @error('username')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Nama Merchant</label>
        <input
            type="text"
            name="merchant_name"
            value="{{ old('merchant_name') }}"
            placeholder="Contoh: Warung Bahagia"
            required
        >
        @error('merchant_name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Alamat</label>
        <textarea
            name="address"
            placeholder="Masukkan alamat merchant"
            required
        >{{ old('address') }}</textarea>
        @error('address')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Nomor Telepon</label>
        <input
            type="text"
            name="phone"
            value="{{ old('phone') }}"
            placeholder="Contoh: 081234567890"
        >

        <label>Deskripsi</label>
        <textarea
            name="description"
            placeholder="Ceritakan tentang merchant"
        >{{ old('description') }}</textarea>

        <label>Status Merchant</label>
        <select name="status" required>
            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                Aktif
            </option>
            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                Tidak Aktif
            </option>
        </select>

        <button type="submit">Simpan Merchant</button>
        <a href="{{ route('merchants.index') }}" class="back">Kembali</a>
    </form>
</div>

</body>
</html>