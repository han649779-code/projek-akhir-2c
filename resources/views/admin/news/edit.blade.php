<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita | FoodRescue</title>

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

        .preview {
            max-width: 250px;
            max-height: 180px;
            object-fit: cover;
            border-radius: 8px;
            display: block;
            margin-top: 10px;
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

    <h2>Edit Berita</h2>
    <p>Perbarui informasi berita FoodRescue.</p>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.news.update', $news) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Judul Berita</label>
        <input type="text"
               name="title"
               value="{{ old('title', $news->title) }}"
               required>

        <label>Ringkasan Berita</label>
        <textarea name="excerpt">{{ old('excerpt', $news->excerpt) }}</textarea>

        <label>Isi Berita</label>
        <textarea name="content" required>{{ old('content', $news->content) }}</textarea>

        <label>Gambar Saat Ini</label>

        @if($news->image_path)
            <img src="{{ asset('storage/' . $news->image_path) }}"
                 alt="Gambar berita"
                 class="preview">
        @else
            <p class="note">Belum ada gambar.</p>
        @endif

        <label>Ganti Gambar</label>
        <input type="file" name="image" accept="image/*">
        <div class="note">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.</div>

        <label>Status Publikasi</label>
        <select name="status" required>
            <option value="draft"
                {{ old('status', $news->status) === 'draft' ? 'selected' : '' }}>
                Draft
            </option>

            <option value="published"
                {{ old('status', $news->status) === 'published' ? 'selected' : '' }}>
                Publikasikan
            </option>
        </select>

        <div class="buttons">
            <button type="submit">Simpan Perubahan</button>

            <a href="{{ route('admin.news.index') }}" class="back">
                Kembali
            </a>
        </div>

    </form>

</div>

</body>
</html>