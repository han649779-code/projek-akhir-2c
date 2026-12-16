<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengumuman - FoodRescue</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        header h2 { margin: 0; }
        a { text-decoration: none; }
        .back {
            color: white;
            border: 1px solid white;
            padding: 9px 14px;
            border-radius: 7px;
        }
        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }
        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .add {
            background: #237a45;
            color: white;
            padding: 11px 16px;
            border-radius: 7px;
        }
        .table-wrap {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 3px 12px #0000000d;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }
        th, td {
            padding: 15px;
            border-bottom: 1px solid #edf0ed;
            text-align: left;
        }
        th { background: #eaf3ed; }
        .status {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            background: #eee;
        }
        .published { background: #d9f4e2; color: #176b35; }
        .draft { background: #fff0cc; color: #856404; }
        .actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }
        .btn {
            border: 0;
            padding: 7px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }
        .edit { background: #e5efff; color: #2455a4; }
        .pin { background: #fff0cc; color: #856404; }
        .delete { background: #ffe3e3; color: #b42318; }
        .empty { padding: 30px; text-align: center; color: #777; }
        .pagination { margin-top: 20px; }
        form { margin: 0; }
    </style>
</head>
<body>

<header>
    <h2>FoodRescue - Kelola Pengumuman</h2>
    <a href="{{ route('dashboard') }}" class="back">Kembali ke Dashboard</a>
</header>

<div class="container">
    <div class="top">
        <div>
            <h2>Daftar Pengumuman</h2>
            <p>Kelola informasi dan pengumuman untuk seluruh pengguna.</p>
        </div>

        <a href="{{ route('admin.announcements.create') }}" class="add">
            + Tambah Pengumuman
        </a>
    </div>

    @if(session('success'))
        <p style="color: #237a45;">{{ session('success') }}</p>
    @endif

    <div class="table-wrap">
        @if($announcements->count())
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Sematan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($announcements as $announcement)
                        <tr>
                            <td>
                                <strong>{{ $announcement->title }}</strong>
                            </td>
                            <td>
                                <span class="status {{ $announcement->status === 'published' ? 'published' : 'draft' }}">
                                    {{ $announcement->status === 'published' ? 'Dipublikasikan' : 'Draft' }}
                                </span>
                            </td>
                            <td>
                                {{ $announcement->is_pinned ? '📌 Disematkan' : 'Tidak' }}
                            </td>
                            <td>
                                {{ $announcement->created_at->format('d/m/Y') }}
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.announcements.edit', $announcement->id) }}"
                                       class="btn edit">Edit</a>

                                    <form action="{{ route('admin.announcements.pin', $announcement->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn pin">
                                            {{ $announcement->is_pinned ? 'Lepas Sematan' : 'Sematkan' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.announcements.destroy', $announcement->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                Belum ada pengumuman.
            </div>
        @endif
    </div>

    <div class="pagination">
        {{ $announcements->links() }}
    </div>
</div>

</body>
</html>