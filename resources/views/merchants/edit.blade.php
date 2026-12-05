<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Merchant - FoodRescue</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f5;
            padding: 30px 15px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #237a45;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            background: #237a45;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .back {
            background: #666;
        }

        .error {
            color: #c0392b;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Edit Merchant</h1>
    <p>Perbarui informasi merchant FoodRescue.</p>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('merchants.update', $merchant->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="username">Username Merchant</label>
        <input
            type="text"
            id="username"
            name="username"
            value="{{ old('username', $merchant->username) }}"
            placeholder="Contoh: warung_bahagia"
            maxlength="50"
            required
        >

        <label for="merchant_name">Nama Merchant</label>
        <input
            type="text"
            id="merchant_name"
            name="merchant_name"
            value="{{ old('merchant_name', $merchant->merchant_name) }}"
            required
        >

        <label for="address">Alamat</label>
        <textarea
            id="address"
            name="address"
            rows="4"
            required
        >{{ old('address', $merchant->address) }}</textarea>

        <label for="phone">Nomor Telepon</label>
        <input
            type="text"
            id="phone"
            name="phone"
            value="{{ old('phone', $merchant->phone) }}"
        >

        <label for="description">Deskripsi</label>
        <textarea
            id="description"
            name="description"
            rows="3"
        >{{ old('description', $merchant->description) }}</textarea>

        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="active"
                {{ old('status', $merchant->status) == 'active' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="inactive"
                {{ old('status', $merchant->status) == 'inactive' ? 'selected' : '' }}>
                Tidak Aktif
            </option>
        </select>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('merchants.index') }}" class="back">Kembali</a>

    </form>
</div>
</body>
</html>