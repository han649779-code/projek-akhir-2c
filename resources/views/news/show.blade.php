<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news->title }} - FoodRescue</title>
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
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }
        .article {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
        }
        .article h1 {
            font-size: 32px;
            line-height: 1.3;
            margin-bottom: 12px;
        }
        .meta {
            color: #718078;
            font-size: 14px;
            margin-bottom: 22px;
        }
        .pinned {
            display: inline-block;
            background: #fff0cc;
            color: #856404;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 15px;
        }
        .cover {
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        .excerpt {
            font-size: 18px;
            color: #526258;
            font-weight: bold;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        .content {
            line-height: 1.9;
            font-size: 16px;
            white-space: normal;
            overflow-wrap: anywhere;
        }
        .content p { margin-bottom: 16px; }
        .back {
            display: inline-block;
            margin-top: 22px;
            background: #237a45;
            color: white;
            padding: 11px 16px;
            border-radius: 7px;
            text-decoration: none;
        }
        @media (max-width: 600px) {
            .article { padding: 20px; }
            .article h1 { font-size: 25px; }
        }
    </style>
</head>
<body>

<header>
    <h2>FoodRescue - Berita</h2>
    <a href="{{ route('news.index') }}">Kembali ke Daftar Berita</a>
</header>

<div class="container">
    <article class="article">

        @if($news->is_pinned)
            <span class="pinned">📌 Berita Disematkan</span>
        @endif

        <h1>{{ $news->title }}</h1>

        <div class="meta">
            Dipublikasikan pada
            {{ $news->published_at?->format('d F Y') }}
        </div>

        @if($news->image_path)
            <img
                src="{{ asset('storage/' . $news->image_path) }}"
                alt="{{ $news->title }}"
                class="cover"
            >
        @endif

        @if($news->excerpt)
            <div class="excerpt">
                {{ $news->excerpt }}
            </div>
        @endif

        <div class="content">
            {!! nl2br(e($news->content)) !!}
        </div>

        <a href="{{ route('news.index') }}" class="back">
            ← Kembali ke Berita
        </a>

    </article>
</div>

</body>
</html>