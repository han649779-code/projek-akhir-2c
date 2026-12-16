<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman - FoodRescue</title>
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
        header a {
            color: white;
            text-decoration: none;
            border: 1px solid white;
            padding: 9px 14px;
            border-radius: 7px;
        }
        .container {
            max-width: 950px;
            margin: 35px auto;
            padding: 0 20px;
        }
        .announcement-list {
            display: grid;
            gap: 18px;
            margin-top: 25px;
        }
        .announcement-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
            border-left: 5px solid #237a45;
        }
        .announcement-card h3 {
            margin: 8px 0 12px;
        }
        .announcement-card p {
            color: #647067;
            line-height: 1.7;
        }
        .meta {
            color: #718078;
            font-size: 13px;
        }
        .pinned {
            display: inline-block;
            background: #fff0cc;
            color: #856404;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
        }
        .read {
            display: inline-block;
            background: #237a45;
            color: white;
            padding: 9px 13px;
            border-radius: 7px;
            text-decoration: none;
            margin-top: 8px;
        }
        .empty {
            background: white;
            padding: 35px;
            border-radius: 12px;
            text-align: center;
            color: #718078;
        }
        .pagination { margin-top: 25px; }
    </style>
</head>
<body>

<header>
    <h2>FoodRescue - Pengumuman</h2>
    <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
</header>

<div class="container">
    <h1>Pengumuman</h1>
    <p>Informasi penting dan pemberitahuan resmi dari FoodRescue.</p>

    @if($announcements->count())
        <div class="announcement-list">
            @foreach($announcements as $announcement)
                <article class="announcement-card">

                    @if($announcement->is_pinned)
                        <span class="pinned">📌 Disematkan</span>
                    @endif

                    <h3>{{ $announcement->title }}</h3>

                    <div class="meta">
                        Dipublikasikan pada
                        {{ $announcement->published_at?->format('d M Y') }}
                    </div>

                    <p>
                        {{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 180) }}
                    </p>

                    <a href="{{ route('announcements.show', $announcement->slug) }}" class="read">
                        Baca Pengumuman
                    </a>

                </article>
            @endforeach
        </div>

        <div class="pagination">
            {{ $announcements->links() }}
        </div>
    @else
        <div class="empty">
            <h3>Belum Ada Pengumuman</h3>
            <p>Pengumuman terbaru akan ditampilkan di halaman ini.</p>
        </div>
    @endif
</div>

</body>
</html>