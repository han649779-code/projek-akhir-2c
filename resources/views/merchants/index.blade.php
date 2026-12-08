<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Merchant - FoodRescue</title>

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f5;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        h1 { color: #237a45; }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            background: #237a45;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover { opacity: 0.85; }
        .edit { background: #d99b20; }
        .delete { background: #c0392b; }
        .detail { background: #2878b5; }
        .back { background: #555; }
        .login { background: #237a45; }

        .action {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
        }

        .action form { margin: 0; }

        .message {
            padding: 12px;
            background: #d9f2df;
            margin: 15px 0;
            border-radius: 5px;
            color: #185c32;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th { background: #e8f4ec; }

        .owner-label {
            display: inline-block;
            padding: 5px 8px;
            background: #e8f4ec;
            color: #237a45;
            border-radius: 5px;
            font-size: 12px;
        }

        .not-owner {
            color: #777;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            body { padding: 12px; }
            .container { padding: 16px; }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>FoodRescue - Data Merchant</h1>
    <p>Daftar toko yang terdaftar pada platform FoodRescue.</p>

    <a href="{{ route('dashboard') }}" class="btn back">
        Kembali ke Dashboard
    </a>

    @auth
        <a href="{{ route('merchants.create') }}" class="btn">
            + Buka Toko
        </a>
    @else
        <a href="{{ route('login') }}" class="btn login">
            Login untuk Buka Toko
        </a>
    @endauth

    @if(session('success'))
        <div class="message">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="message">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Nama Toko</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($merchants as $merchant)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $merchant->username }}</td>
                        <td>{{ $merchant->merchant_name }}</td>
                        <td>{{ $merchant->address }}</td>
                        <td>{{ $merchant->phone ?? '-' }}</td>

                        <td>
                            {{ $merchant->status == 'active' ? 'Aktif' : 'Tidak Aktif' }}
                        </td>

                        <td>
                            <div class="action">

                                <a href="{{ route('merchants.show', $merchant->id) }}"
                                   class="btn detail">
                                    Detail
                                </a>

                                @auth
                                    @if((int) $merchant->user_id === (int) auth()->id())

                                        <span class="owner-label">Toko Saya</span>

                                        <a href="{{ route('merchants.edit', $merchant->id) }}"
                                           class="btn edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('merchants.destroy', $merchant->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus toko ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn delete">
                                                Hapus
                                            </button>
                                        </form>

                                    @else
                                        <span class="not-owner">
                                            Toko pengguna lain
                                        </span>
                                    @endif
                                @else
                                    <span class="not-owner">
                                        Login untuk mengelola toko
                                    </span>
                                @endauth

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;">
                            Belum ada data merchant.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>