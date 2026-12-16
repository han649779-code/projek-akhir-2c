<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita | FoodRescue</title>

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
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        header h2 { margin: 0; }

        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        main {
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
            margin-bottom: 22px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .green { background: #237a45; color: white; }
        .blue { background: #2563eb; color: white; }
        .orange { background: #f0a52b; color: #222; }
        .red { background: #dc3545; color: white; }
        .gray { background: #e5e7eb; color: #333; }

        .alert {
            background: #d9f5e2;
            color: #176536;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .table-wrap {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #edf5ef;
            color: #237a45;
        }

        .status {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .published { background: #d9f5e2; color: #176536; }
        .draft { background: #eee; color: #555; }

        .pinned {
            color: #b77905;
            font-weight: bold;
        }

        .actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .actions form { margin: 0; }

        .empty {
            text-align: center;
            padding: 35px;
            color: #777;
        }

        .pagination { padding: 20px; }

        @media(max-width: 600px) {
            header { padding: 18px 20px; }
            main { margin-top: 22px; }
        }
    </style>
</head>

<body>

<header>
    <h2>FoodRescue | Kelola Berita</h2>
    <a href="{{ route('dashboard') }}">← Kembali ke Dashboard</a>
</header>

<main>

    <div class="top">
        <div>
            <h2>Daftar Berita</h2>
            <p>Kelola berita dan sematkan informasi penting.</p>
        </div>

        <a href="{{ route('admin.news.create') }}" class="btn green">
            + Tambah Berita
        </a>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul Berita</th>
                    <th>Status</th>
                    <th>Sematan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($news as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($news->currentPage() - 1) * $news->perPage() }}</td>

                        <td>
                            <strong>{{ $item->title }}</strong>
                        </td>

                        <td>
                            <span class="status {{ $item->status === 'published' ? 'published' : 'draft' }}">
                                {{ $item->status === 'published' ? 'Dipublikasikan' : 'Draft' }}
                            </span>
                        </td>

                        <td>
                            @if($item->is_pinned)
                                <span class="pinned">📌 Disematkan</span>
                            @else
                                Tidak
                            @endif
                        </td>

                        <td>
                            {{ $item->created_at->format('d/m/Y') }}
                        </td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('admin.news.edit', $item) }}"
                                   class="btn blue">
                                    Edit
                                </a>

                                <form action="{{ route('admin.news.pin', $item) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn orange">
                                        {{ $item->is_pinned ? 'Lepas Pin' : 'Sematkan' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.news.destroy', $item) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn red">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada berita. Silakan tambahkan berita pertama.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $news->links() }}
        </div>
    </div>

</main>

</body>
</html>