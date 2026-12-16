<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - FoodRescue</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #26352b;
        }

        header {
            background: #237a45;
            color: white;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        header h2 {
            margin: 0;
            font-size: 23px;
        }

        header a {
            color: white;
            text-decoration: none;
            border: 1px solid white;
            padding: 10px 15px;
            border-radius: 7px;
            font-size: 14px;
            transition: .2s;
        }

        header a:hover {
            background: white;
            color: #237a45;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 0 0 10px;
            font-size: 28px;
            color: #234b35;
        }

        .page-heading p {
            margin: 0;
            color: #718078;
            line-height: 1.6;
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .news-card {
            background: white;
            border: 1px solid #e5ebe6;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
            display: flex;
            flex-direction: column;
            min-width: 0;
            transition: transform .2s, box-shadow .2s;
        }

        .news-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 18px rgba(0, 0, 0, .08);
        }

        .news-card img {
            display: block;
            width: 100%;
            height: 190px;
            object-fit: cover;
            object-position: center;
        }

        .news-no-image {
            height: 150px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #e8f3eb;
            color: #237a45;
            font-size: 42px;
        }

        .news-content {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .news-content h3 {
            font-size: 18px;
            line-height: 1.4;
            color: #234b35;
            margin: 8px 0;
            overflow-wrap: anywhere;
        }

        .news-content p {
            line-height: 1.6;
            color: #647067;
            font-size: 14px;
            margin: 8px 0 18px;
            flex: 1;
        }

        .meta {
            font-size: 12px;
            color: #89958c;
            margin-bottom: 8px;
        }

        .pinned {
            display: inline-block;
            width: fit-content;
            background: #fff0cc;
            color: #856404;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .read {
            display: inline-block;
            width: fit-content;
            background: #237a45;
            color: white;
            padding: 10px 15px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-top: auto;
            transition: .2s;
        }

        .read:hover {
            background: #185d34;
        }

        .empty {
            background: white;
            padding: 40px 20px;
            border-radius: 14px;
            text-align: center;
            color: #718078;
            border: 1px solid #e5ebe6;
        }

        .empty h3 {
            color: #234b35;
        }

        .pagination {
            margin-top: 30px;
            display: flex;
            justify-content: center;
        }

        @media (max-width: 900px) {
            .news-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 16px 20px;
            }

            header h2 {
                font-size: 19px;
            }

            .container {
                margin: 25px auto;
                padding: 0 16px;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .news-grid {
                grid-template-columns: 1fr;
            }

            .news-card img {
                height: 200px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>FoodRescue - Berita</h2>
    <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
</header>

<div class="container">

    <div class="page-heading">
        <h1>Berita Terbaru</h1>
        <p>Informasi, kabar, dan perkembangan terbaru dari FoodRescue.</p>
    </div>

    @if($news->count())
        <div class="news-grid">

            @foreach($news as $item)
                <article class="news-card">

                    @if($item->image_path)
                        <img
                            src="{{ asset('storage/' . $item->image_path) }}"
                            alt="{{ $item->title }}"
                        >
                    @else
                        <div class="news-no-image">📰</div>
                    @endif

                    <div class="news-content">

                        @if($item->is_pinned)
                            <span class="pinned">📌 Disematkan</span>
                        @endif

                        <div class="meta">
                            {{ $item->published_at?->format('d M Y') }}
                        </div>

                        <h3>{{ $item->title }}</h3>

                        <p>
                            {{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 130) }}
                        </p>

                        <a
                            href="{{ route('news.show', $item->slug) }}"
                            class="read"
                        >
                            Baca Selengkapnya →
                        </a>

                    </div>
                </article>
            @endforeach

        </div>

        <div class="pagination">
            {{ $news->links() }}
        </div>

    @else
        <div class="empty">
            <h3>📰 Belum Ada Berita</h3>
            <p>Berita terbaru akan ditampilkan di halaman ini.</p>
        </div>
    @endif

</div>

</body>
</html>