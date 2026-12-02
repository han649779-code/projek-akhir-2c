<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Surplus - FoodRescue</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7f2;
            color: #333;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            color: #2e7d32;
            font-size: 28px;
        }

        .header p {
            margin-top: 8px;
            color: #777;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            background: #2e7d32;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn:hover {
            background: #256628;
        }

        .alert {
            padding: 14px;
            background: #d4edda;
            color: #155724;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            background: white;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            text-transform: capitalize;
        }

        .available {
            background: #d4edda;
            color: #155724;
        }

        .claimed {
            background: #fff3cd;
            color: #856404;
        }

        .expired {
            background: #f8d7da;
            color: #721c24;
        }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .btn-detail {
            background: #1976d2;
        }

        .btn-edit {
            background: #f9a825;
            color: #222;
        }

        .btn-delete {
            background: #d32f2f;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #777;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .container {
                width: 95%;
            }

            .header h1 {
                font-size: 22px;
            }

            th, td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Food Surplus</h1>
            <p>Kelola data makanan berlebih yang masih layak konsumsi.</p>
        </div>

        <a href="{{ route('food-surpluses.create') }}" class="btn">
            + Tambah Food Surplus
        </a>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Makanan</th>
                    <th>Merchant</th>
                    <th>Jumlah</th>
                    <th>Kedaluwarsa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($foodSurpluses as $food)
                    <tr>
                        <td>{{ $foodSurpluses->firstItem() + $loop->index }}</td>

                        <td>{{ $food->food_name }}</td>

                        <td>{{ $food->merchant->merchant_name ?? '-' }}</td>

                        <td>{{ $food->quantity }}</td>

                        <td>{{ $food->expired_at->format('d-m-Y H:i') }}</td>

                        <td>
                            <span class="badge {{ $food->status }}">
                                {{ $food->status }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('food-surpluses.show', $food->id) }}"
                                   class="btn btn-detail">
                                    Detail
                                </a>

                                <a href="{{ route('food-surpluses.edit', $food->id) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('food-surpluses.destroy', $food->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada data Food Surplus.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $foodSurpluses->links() }}
    </div>

</div>

</body>
</html>