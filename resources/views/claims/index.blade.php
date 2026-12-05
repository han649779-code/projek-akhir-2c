<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Claim - FoodRescue</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px;
            background: #f4f7f5;
            font-family: Arial, sans-serif;
            color: #26352b;
        }

        .container {
            max-width: 1300px;
            margin: auto;
            padding: 28px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        h1 { color: #237a45; margin-top: 0; }
        .description { color: #77847b; margin-bottom: 25px; }

        .top-actions {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .btn {
            display: inline-block;
            padding: 9px 12px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-add { background: #237a45; color: white; }
        .btn-back { background: #e8ece9; color: #333; }
        .btn-detail { background: #e8f0fe; color: #2458a6; }
        .btn-edit { background: #fff3cd; color: #856404; }
        .btn-delete, .btn-reject { background: #dc3545; color: white; }
        .btn-approve { background: #237a45; color: white; }
        .btn-complete { background: #0d6efd; color: white; }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .success { background: #e8f5e9; color: #237a45; }
        .error { background: #fdeaea; color: #b42318; }

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #edf0ed;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
            font-size: 14px;
        }

        th {
            background: #e8f4ec;
            color: #237a45;
            font-size: 13px;
        }

        tr:hover { background: #fafcfb; }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pending { background: #fff3cd; color: #856404; }
        .approved { background: #d1e7dd; color: #0f5132; }
        .rejected { background: #f8d7da; color: #842029; }
        .completed { background: #cfe2ff; color: #084298; }

        .action-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: center;
        }

        .action-buttons form { margin: 0; }

        .empty {
            text-align: center;
            padding: 35px;
            color: #77847b;
        }

        .role-note {
            display: inline-block;
            margin-top: 5px;
            color: #237a45;
            font-size: 11px;
        }

        .pagination { margin-top: 20px; }

        @media(max-width: 600px) {
            body { padding: 12px; }
            .container { padding: 16px; }
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Data Claim</h1>
    <p class="description">
        Pantau pengajuan makanan milikmu dan klaim yang masuk ke tokomu.
    </p>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="top-actions">
        <a href="{{ route('dashboard') }}" class="btn btn-back">
            Kembali ke Dashboard
        </a>

        <a href="{{ route('claims.create') }}" class="btn btn-add">
            + Buat Claim
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Penerima</th>
                    <th>Makanan</th>
                    <th>Merchant</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($claims as $claim)
                    @php
                        $isBuyer = (int) $claim->user_id === (int) auth()->id();

                        $isMerchantOwner =
                            $claim->foodSurplus &&
                            $claim->foodSurplus->merchant &&
                            (int) $claim->foodSurplus->merchant->user_id === (int) auth()->id();
                    @endphp

                    <tr>
                        <td>{{ $claims->firstItem() + $loop->index }}</td>

                        <td>
                            {{ $claim->user->name ?? '-' }}
                            @if($isBuyer)
                                <div class="role-note">Klaim Saya</div>
                            @endif
                        </td>

                        <td>{{ $claim->foodSurplus->food_name ?? '-' }}</td>

                        <td>{{ $claim->foodSurplus->merchant->merchant_name ?? '-' }}</td>

                        <td>{{ $claim->quantity }} porsi</td>

                        <td>
                            <span class="status {{ $claim->status }}">
                                {{ ucfirst($claim->status) }}
                            </span>
                        </td>

                        <td>{{ $claim->created_at->format('d-m-Y') }}</td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('claims.show', $claim->id) }}"
                                   class="btn btn-detail">
                                    Detail
                                </a>

                                {{-- Pembeli hanya mengedit klaim miliknya --}}
                                @if($isBuyer && $claim->status === 'pending')
                                    <a href="{{ route('claims.edit', $claim->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>
                                @endif

                                {{-- Pemilik toko mengelola klaim yang masuk --}}
                                @if($isMerchantOwner && $claim->status === 'pending')
                                    <form action="{{ route('claims.updateStatus', $claim->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Setujui pengajuan claim ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="approved">

                                        <button type="submit" class="btn btn-approve">
                                            Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('claims.updateStatus', $claim->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Tolak pengajuan claim ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">

                                        <button type="submit" class="btn btn-reject">
                                            Tolak
                                        </button>
                                    </form>
                                @endif

                                @if($isMerchantOwner && $claim->status === 'approved')
                                    <form action="{{ route('claims.updateStatus', $claim->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Tandai claim ini sudah selesai?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">

                                        <button type="submit" class="btn btn-complete">
                                            Selesai
                                        </button>
                                    </form>
                                @endif

                                {{-- Pembeli hanya menghapus klaim miliknya yang belum disetujui --}}
                                @if($isBuyer && in_array($claim->status, ['pending', 'rejected']))
                                    <form action="{{ route('claims.destroy', $claim->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus claim ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada pengajuan Claim untuk akun ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $claims->links() }}
    </div>

</div>
</body>
</html>