<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - FoodRescue</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7f5;
            color: #26352b;
            padding: 32px 16px;
        }

        .container {
            max-width: 560px;
            margin: auto;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 18px;
            color: #237a45;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
        }

        h1 {
            color: #174d35;
            font-size: 24px;
            margin-bottom: 6px;
        }

        .subtitle {
            color: #77847b;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .alert-success {
            background: #e1f3e6;
            color: #1e6b3b;
            border: 1px solid #bfe3ca;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .avatar-preview-box {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 16px;
            background: #f1f6f1;
            border-radius: 12px;
            margin-bottom: 22px;
        }

        .avatar-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #237a45;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: bold;
            overflow: hidden;
            flex-shrink: 0;
            border: 3px solid #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .avatar-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-meta strong {
            display: block;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .avatar-meta span {
            font-size: 13px;
            color: #6c7a70;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #26352b;
        }

        input[type="text"],
        input[type="email"],
        input[type="file"] {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #dce5de;
            border-radius: 8px;
            font-size: 14px;
            background: #ffffff;
        }

        input[readonly] {
            background: #f3f5f4;
            color: #77847b;
            cursor: not-allowed;
        }

        input:focus {
            outline: none;
            border-color: #237a45;
        }

        .hint {
            font-size: 12px;
            color: #77847b;
            margin-top: 6px;
        }

        .error {
            color: #c62828;
            font-size: 13px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 24px;
        }

        .btn {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }

        .btn-save {
            flex: 1;
            background: #237a45;
            color: #ffffff;
        }

        .btn-save:hover {
            background: #174d35;
        }

        .btn-cancel {
            background: #edf1ee;
            color: #435148;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="{{ route('dashboard') }}" class="back-link">← Kembali ke Dashboard</a>

    <div class="card">
        <h1>Edit Profil</h1>
        <p class="subtitle">Perbarui nama tampilan dan foto profil akun FoodRescue kamu.</p>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="avatar-preview-box">
            <div class="avatar-circle" id="avatarPreview">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}">
                @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                @endif
            </div>
            <div class="avatar-meta">
                <strong>{{ $user->name }}</strong>
                <span>{{ $user->email }}</span>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Akun</label>
                <input type="email" id="email" value="{{ $user->email }}" readonly>
                <div class="hint">Email tidak dapat diubah.</div>
            </div>

            <div class="form-group">
                <label for="avatar">Foto Profil (Opsional)</label>
                <input type="file" id="avatar" name="avatar" accept="image/png, image/jpeg, image/webp" onchange="previewImage(event)">
                <div class="hint">Format JPG, PNG, atau WEBP. Maksimal ukuran 2MB.</div>
                @error('avatar')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <a href="{{ route('dashboard') }}" class="btn btn-cancel">Batal</a>
                <button type="submit" class="btn btn-save">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            const preview = document.getElementById('avatarPreview');
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview Foto Profil">`;
        };
        reader.readAsDataURL(file);
    }
</script>

</body>
</html>