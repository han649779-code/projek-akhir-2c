<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita | FoodRescue</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #26352b;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
        }

        h2 { color: #237a45; }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5ded7;
            border-radius: 7px;
            font-size: 14px;
            font-family: inherit;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        button, .back {
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        button {
            background: #237a45;
            color: white;
        }

        .back {
            background: #e5e7eb;
            color: #333;
        }

        .note {
            color: #777;
            font-size: 12px;
            margin-top: 6px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Berita</h2>
    <p>Buat berita baru untuk ditampilkan di FoodRescue.</p>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.news.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Judul Berita</label>
        <input type="text"
               name="title"
               value="{{ old('title') }}"
               placeholder="Masukkan judul berita"
               required>

        <label>Ringkasan Berita</label>
        <textarea name="excerpt"
                  placeholder="Tuliskan ringkasan singkat berita">{{ old('excerpt') }}</textarea>

        <label>Isi Berita</label>
        <textarea name="content"
                  placeholder="Tuliskan isi berita secara lengkap"
                  required>{{ old('content') }}</textarea>

        <label>Gambar Berita</label>
        <input type="file"
               name="image"
               accept="image/*">

        <div class="note">Format gambar: JPG, PNG, atau WebP. Maksimal 2 MB.</div>

        <label>Status Publikasi</label>
        <select name="status" required>
            <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>
                Draft
            </option>
            <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>
                Publikasikan
            </option>
        </select>

        <div class="buttons">
            <button type="submit">Simpan Berita</button>

            <a href="{{ route('admin.news.index') }}" class="back">
                Kembali
            </a>
        </div>

    </form>

</div>

</body>
</html>