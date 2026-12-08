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
            background: #f4f7f5;
            color: #26352b;
        }

        .container {
            width: 92%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .header h1 {
            color: #237a45;
            font-size: 29px;
        }

        .header p {
            margin-top: 8px;
            color: #77847b;
            line-height: 1.5;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
        }

        .btn-add {
            background: #237a45;
            color: white;
        }

        .btn-add:hover { background: #195e34; }

        .btn-reset {
            background: #edf1ee;
            color: #435148;
        }

        .btn-reset:hover { background: #dfe7e1; }

        .alert {
            padding: 14px 17px;
            background: #e1f3e6;
            color: #237a45;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .filter-bar {
            background: white;
            padding: 16px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.04);
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-bar input,
        .filter-bar select {
            padding: 10px 12px;
            border: 1px solid #dce5de;
            border-radius: 8px;
            font-size: 13px;
            background: #fff;
        }

        .filter-bar input {
            flex: 1;
            min-width: 200px;
        }

        .food-thumb {
            width: 64px;
            height: 48px;
            object-fit: cover;
            border-radius: 7px;
            border: 1px solid #e0e8e2;
            display: block;
        }

        .no-thumb {
            width: 64px;
            height: 48px;
            border-radius: 7px;
            background: #eef3ef;
            color: #849087;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .table-wrapper {
            background: white;
            border-radius: 13px;
            overflow-x: auto;
            box-shadow: 0 4px 18px rgba(0,0,0,0.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #edf0ed;
            font-size: 14px;
        }

        th {
            background: #e8f4ec;
            color: #237a45;
            font-size: 13px;
        }

        tbody tr:hover { background: #fafcfb; }

        .badge {
            display: inline-block;
            padding: 6px 11px;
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

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-detail {
            background: #e5efff;
            color: #2361a5;
        }

        .btn-edit {
            background: #fff0ce;
            color: #805800;
        }

        .btn-delete {
            background: #fde5e5;
            color: #bd3030;
        }

        .btn-detail:hover { background: #d2e4ff; }
        .btn-edit:hover { background: #ffe5a5; }
        .btn-delete:hover { background: #ffd1d1; }

        .empty {
            text-align: center;
            padding: 45px 20px;
            color: #849087;
        }

        .empty strong {
            display: block;
            color: #44544a;
            margin-bottom: 8px;
            font-size: 16px;
        }

        .pagination { margin-top: 22px; }

        .owner-label {
            display: inline-block;
            margin-top: 5px;
            color: #237a45;
            font-size: 11px;
        }

        @media (max-width: 600px) {
            .container {
                width: 94%;
                margin: 25px auto;
            }

            .header h1 { font-size: 24px; }
            .btn-add { width: 100%; }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Food Surplus</h1>
            <p>
                Temukan dan kelola makanan berlebih yang masih layak konsumsi.
            </p>
        </div>

        @auth
            <a href="{{ route('food-surpluses.create') }}" class="btn btn-add">
                + Tambah Food Surplus
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-add">
                Login untuk Tambah Makanan
            </a>
        @endauth
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('food-surpluses.index') }}" method="GET" class="filter-bar">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama makanan..."
        >

        <select name="status">
            <option value="">Semua Status</option>
            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
            <option value="claimed" {{ request('status') == 'claimed' ? 'selected' : '' }}>Claimed</option>
            <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
        </select>

        <select name="sort_expired">
            <option value="">Urutkan: Terbaru</option>
            <option value="asc" {{ request('sort_expired') == 'asc' ? 'selected' : '' }}>Kedaluwarsa Terdekat</option>
            <option value="desc" {{ request('sort_expired') == 'desc' ? 'selected' : '' }}>Kedaluwarsa Terlama</option>
        </select>

        <button type="submit" class="btn btn-add">Filter</button>

        @if(request()->hasAny(['search', 'status', 'sort_expired']))
            <a href="{{ route('food-surpluses.index') }}" class="btn btn-reset">Reset</a>
        @endif
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Foto</th>
                    <th>Nama Makanan</th>
                    <th>Nama Toko</th>
                    <th>Jumlah</th>
                    <th>Kedaluwarsa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($foodSurpluses as $food)
                    <tr>
                        <td>
                            {{ $foodSurpluses->firstItem() + $loop->index }}
                        </td>

                        <td>
                            @if($food->image)
                                <img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->food_name }}" class="food-thumb">
                            @else
                                <div class="no-thumb">No Foto</div>
                            @endif
                        </td>

                        <td>
                            <strong>{{ $food->food_name }}</strong>
                        </td>

                        <td>
                            {{ $food->merchant->merchant_name ?? 'Toko tidak tersedia' }}

                            @auth
                                @if($food->merchant && (int) $food->merchant->user_id === (int) auth()->id())
                                    <div class="owner-label">Toko Saya</div>
                                @endif
                            @endauth
                        </td>

                        <td>{{ $food->quantity }} porsi</td>

                        <td>
                            {{ $food->expired_at ? $food->expired_at->format('d-m-Y H:i') : '-' }}
                        </td>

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

                                @auth
                                    @if($food->merchant && (int) $food->merchant->user_id === (int) auth()->id())

                                        <a href="{{ route('food-surpluses.edit', $food->id) }}"
                                           class="btn btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('food-surpluses.destroy', $food->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus makanan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-delete">
                                                Hapus
                                            </button>
                                        </form>

                                    @endif
                                @endauth

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            <strong>Belum Ada Food Surplus</strong>
                            Makanan yang ditambahkan akan muncul di sini.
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