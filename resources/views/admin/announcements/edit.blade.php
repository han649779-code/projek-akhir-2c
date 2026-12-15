<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengumuman - FoodRescue</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #26352b;
        }
        header {
            background: #237a45;
            color: white;
            padding: 22px 5%;
        }
        .container {
            max-width: 800px;
            margin: 35px auto;
            padding: 0 20px;
        }
        .form-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
        }
        label {
            display: block;
            font-weight: bold;
            margin: 18px 0 8px;
        }
        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5ded7;
            border-radius: 7px;
            font: inherit;
        }
        textarea {
            min-height: 200px;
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
            border: 0;
            padding: 12px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }
        button {
            background: #237a45;
            color: white;
        }
        .back {
            background: #e9eeea;
            color: #26352b;
        }
    </style>
</head>
<body>

<header>
    <h2>FoodRescue - Edit Pengumuman</h2>
</header>

<div class="container">
    <div class="form-card">
        <h2>Edit Pengumuman</h2>
        <p>Perbarui informasi pengumuman di bawah ini.</p>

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

        <form action="{{ route('admin.announcements.update', $announcement->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="title">Judul Pengumuman</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $announcement->title) }}"
                required
            >

            <label for="content">Isi Pengumuman</label>
            <textarea
                id="content"
                name="content"
                required
            >{{ old('content', $announcement->content) }}</textarea>

            <label for="status">Status</label>
            <select name="status" id="status" required>
                <option value="draft" {{ old('status', $announcement->status) === 'draft' ? 'selected' : '' }}>
                    Draft
                </option>
                <option value="published" {{ old('status', $announcement->status) === 'published' ? 'selected' : '' }}>
                    Publikasikan
                </option>
            </select>

            <div class="buttons">
                <button type="submit">Simpan Perubahan</button>
                <a href="{{ route('admin.announcements.index') }}" class="back">Batal</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>