<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Makanan - FoodRescue</title>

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
        padding: 30px 16px;
    }

    .container {
        max-width: 720px;
        margin: auto;
    }

    .back-link {
        display: inline-block;
        margin-bottom: 18px;
        color: #237a45;
        text-decoration: none;
        font-weight: bold;
    }

    .card {
        background: white;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
    }

    h1 {
        color: #237a45;
        margin-bottom: 8px;
    }

    h2 {
        color: #237a45;
        font-size: 20px;
        margin-bottom: 15px;
    }

    .subtitle {
        color: #77847b;
        margin-bottom: 28px;
        line-height: 1.5;
    }

    .detail {
        margin-bottom: 20px;
    }

    .detail label {
        display: block;
        color: #849087;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .detail p {
        font-size: 16px;
        font-weight: bold;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        text-transform: capitalize;
    }

    .available {
        background: #e1f3e6;
        color: #237a45;
    }

    .claimed {
        background: #fff1cf;
        color: #916400;
    }

    .expired {
        background: #fde4e4;
        color: #b83232;
    }

    .claim-section {
        margin-top: 30px;
        padding: 22px;
        border-radius: 12px;
        background: #f2f8f3;
        border: 1px solid #e0eee3;
    }

    .claim-section p {
        color: #68766c;
        font-size: 14px;
        line-height: 1.5;
        margin-bottom: 18px;
    }

    .form-group {
        margin-bottom: 17px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 8px;
    }

    input,
    textarea,
    select {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #dce5de;
        border-radius: 8px;
        font-size: 14px;
        background: white;
    }

    textarea {
        min-height: 85px;
        resize: vertical;
    }

    input:focus,
    textarea:focus,
    select:focus {
        outline: none;
        border-color: #237a45;
    }

    .error {
        color: #c62828;
        font-size: 13px;
        margin-top: 6px;
    }

    .actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-block;
        padding: 12px 17px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
        font-weight: bold;
        text-align: center;
    }

    .btn-back {
        background: #edf1ee;
        color: #435148;
    }

    .btn-claim {
        width: 100%;
        background: #237a45;
        color: white;
    }

    .btn-edit {
        background: #fff0ce;
        color: #805800;
    }

    .btn-delete {
        background: #fde5e5;
        color: #bd3030;
    }

    .notice {
        margin-top: 20px;
        padding: 14px;
        background: #fff4dc;
        color: #805800;
        border-radius: 8px;
        font-size: 14px;
        line-height: 1.5;
    }

    .rating-box {
        background: #fff9e9;
        border: 1px solid #f2e6c5;
        border-radius: 10px;
        padding: 18px;
        margin: 20px 0;
    }

    .stars {
        color: #e5a000;
        font-size: 22px;
        margin-bottom: 5px;
    }

    .comment-item {
        border-bottom: 1px solid #edf1ee;
        padding: 15px 0;
    }

    .comment-item:last-child {
        border-bottom: none;
    }

    .comment-name {
        font-weight: bold;
        margin-bottom: 5px;
    }

    .comment-date {
        color: #89948d;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .comment-body {
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .btn-small {
        margin-top: 8px;
        padding: 7px 10px;
        font-size: 12px;
    }

    .success-message {
        background: #e1f3e6;
        color: #237a45;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    @media (max-width: 600px) {
        .card {
            padding: 22px 17px;
        }

        .claim-section {
            padding: 18px 14px;
        }

        .actions>* {
            flex: 1;
        }
    }
    </style>
</head>

<body>

    <div class="container">

        <a href="{{ route('food-surpluses.index') }}" class="back-link">
            ← Kembali ke Food Surplus
        </a>

        @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
        @endif

        @if(session('error'))
        <div class="notice">{{ session('error') }}</div>
        @endif

        <div class="card">

            <h1>{{ $foodSurplus->food_name }}</h1>
            <p class="subtitle">Informasi makanan surplus dari FoodRescue.</p>

            @if($foodSurplus->image)
            <div style="margin-bottom: 22px;">
                <img src="{{ asset('storage/' . $foodSurplus->image) }}" alt="{{ $foodSurplus->food_name }}"
                    style="width: 100%; max-height: 320px; object-fit: cover; border-radius: 10px;">
            </div>
            @endif

            <div class="detail">
                <label>Nama Toko</label>
                <p>{{ $foodSurplus->merchant->merchant_name ?? '-' }}</p>
            </div>

            <div class="detail">
                <label>Deskripsi</label>
                <p>{{ $foodSurplus->description ?: '-' }}</p>
            </div>

            <div class="detail">
                <label>Jumlah Tersedia</label>
                <p>{{ $foodSurplus->quantity }} porsi</p>
            </div>

            <div class="detail">
                <label>Tanggal Kedaluwarsa</label>
                <p>
                    {{ $foodSurplus->expired_at ? $foodSurplus->expired_at->format('d-m-Y H:i') : '-' }}
                </p>
            </div>

            <div class="detail">
                <label>Status</label>
                <span class="badge {{ $foodSurplus->status }}">
                    {{ $foodSurplus->status }}
                </span>
            </div>

            <!-- RATING MAKANAN -->
            <div class="rating-box">
                <h2>Rating Makanan</h2>

                <div class="stars">
                    ★ {{ number_format((float) ($foodSurplus->ratings_avg_rating ?? 0), 1) }}/5
                </div>

                <p>
                    Berdasarkan {{ $foodSurplus->ratings_count ?? 0 }} penilaian pelanggan.
                </p>
            </div>

            <!-- CHAT MERCHANT -->
            @if($foodSurplus->merchant && auth()->check()
            && (int) $foodSurplus->merchant->user_id !== (int) auth()->id())
            <div style="margin-bottom: 20px;">
                <p style="margin-bottom: 10px;">
                    Ada pertanyaan tentang makanan ini?
                </p>
                <button type="button" class="btn btn-claim" onclick="document.getElementById('chat-launcher')?.click()">
                    Chat dengan Merchant
                </button>
            </div>
            @endif

            <!-- FORM CLAIM -->
            @if(
            $foodSurplus->status === 'available' &&
            $foodSurplus->expired_at &&
            $foodSurplus->expired_at->isFuture() &&
            $foodSurplus->quantity > 0
            )
            <div class="claim-section">
                <h2>Ajukan Claim</h2>

                <p>
                    Isi jumlah porsi dan tuliskan permintaan khusus
                    agar merchant bisa menyiapkan pesananmu.
                </p>

                <form action="{{ route('claims.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="food_surplus_id" value="{{ $foodSurplus->id }}">

                    <div class="form-group">
                        <label for="quantity">Jumlah Porsi</label>

                        <input type="number" id="quantity" name="quantity" min="1" max="{{ $foodSurplus->quantity }}"
                            value="{{ old('quantity', 1) }}" required>

                        @error('quantity')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="spice_level">Tingkat Pedas</label>

                        <select name="spice_level" id="spice_level" required>
                            <option value="none" {{ old('spice_level') == 'none' ? 'selected' : '' }}>
                                Tidak pedas
                            </option>
                            <option value="mild" {{ old('spice_level') == 'mild' ? 'selected' : '' }}>
                                Sedikit pedas
                            </option>
                            <option value="normal" {{ old('spice_level', 'normal') == 'normal' ? 'selected' : '' }}>
                                Normal
                            </option>
                            <option value="spicy" {{ old('spice_level') == 'spicy' ? 'selected' : '' }}>
                                Sangat pedas
                            </option>
                        </select>

                        @error('spice_level')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan Khusus Pesanan</label>

                        <textarea id="notes" name="notes"
                            placeholder="Contoh: Sambal dipisah, jangan pakai cabai, gula sedikit, atau pesan lainnya.">{{ old('notes') }}</textarea>

                        @error('notes')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    @error('food_surplus_id')
                    <div class="error">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="btn btn-claim">
                        Kirim Pengajuan Claim
                    </button>
                </form>
            </div>
            @else
            <div class="notice">
                Makanan ini sudah tidak tersedia untuk pengajuan claim.
            </div>
            @endif

            <div class="actions">
                <a href="{{ route('food-surpluses.index') }}" class="btn btn-back">
                    Kembali
                </a>

                @if(
                $foodSurplus->merchant &&
                (int) $foodSurplus->merchant->user_id === (int) auth()->id()
                )
                <a href="{{ route('food-surpluses.edit', $foodSurplus->id) }}" class="btn btn-edit">
                    Edit
                </a>

                <form action="{{ route('food-surpluses.destroy', $foodSurplus->id) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus makanan ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-delete">
                        Hapus
                    </button>
                </form>
                @endif
            </div>

        </div>

        <!-- KOMENTAR MAKANAN -->
        <div class="card">
            <h2>Komentar dan Pertanyaan</h2>

            <p class="subtitle">
                Tanyakan sesuatu atau berikan informasi kepada pelanggan lain.
            </p>

            @auth
            <form action="{{ route('food-surpluses.comments.store', $foodSurplus->id) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="comment-body">Tulis Komentar</label>

                    <textarea id="comment-body" name="body"
                        placeholder="Contoh: Apakah makanan ini bisa dibuat tidak pedas?"
                        required>{{ old('body') }}</textarea>

                    @error('body')
                    <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-claim">
                    Kirim Komentar
                </button>
            </form>
            @else
            <div class="notice">
                Silakan login untuk menulis komentar.
            </div>
            @endauth

            <div style="margin-top: 25px;">
                @forelse($foodSurplus->comments as $comment)
                <div class="comment-item">

                    <div class="comment-name">
                        {{ $comment->user->name ?? 'Pengguna' }}
                    </div>

                    <div class="comment-date">
                        {{ $comment->created_at->format('d-m-Y H:i') }}
                    </div>

                    <div class="comment-body">
                        {{ $comment->body }}
                    </div>

                    @if(auth()->check() && (
                    (int) $comment->user_id === (int) auth()->id() ||
                    (int) ($foodSurplus->merchant->user_id ?? 0) === (int) auth()->id()
                    ))
                    <form action="{{ route('food-comments.destroy', $comment->id) }}" method="POST"
                        onsubmit="return confirm('Hapus komentar ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-delete btn-small">
                            Hapus Komentar
                        </button>
                    </form>
                    @endif

                </div>
                @empty
                <p style="color: #89948d;">
                    Belum ada komentar. Jadilah yang pertama berkomentar.
                </p>
                @endforelse
            </div>
        </div>

    </div>

    @include('partials.chat-widget')

</body>

</html>