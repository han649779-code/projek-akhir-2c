<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Merchant - FoodRescue</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f5;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #237a45;
        }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            background: #237a45;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e8f4ec;
        }

        .action {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
        }

        .edit {
            background: #d99b20;
        }

        .delete {
            background: #c0392b;
        }

        .detail {
            background: #2878b5;
        }

        .message {
            padding: 12px;
            background: #d9f2df;
            margin: 15px 0;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>FoodRescue - Data Merchant</h1>
    <p>Daftar merchant yang terdaftar pada platform FoodRescue.</p>

    <a href="{{ route('merchants.create') }}" class="btn">
        + Tambah Merchant
    </a>

    @if(session('success'))
        <div class="message">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Username Merchant</th>
                <th>Nama Merchant</th>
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
                    <td>{{ ucfirst($merchant->status) }}</td>
                    <td>
                        <div class="action">
                            <a href="{{ route('merchants.show', $merchant->id) }}"
                               class="btn detail">Detail</a>

                            <a href="{{ route('merchants.edit', $merchant->id) }}"
                               class="btn edit">Edit</a>

                            <form action="{{ route('merchants.destroy', $merchant->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus merchant ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn delete">
                                    Hapus
                                </button>
                            </form>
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

</body>
</html>