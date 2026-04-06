<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Chi Tiết</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #c49b63;
            --bg: #fff;
            --text: #222;
            --muted: #666;
        }
        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            padding: 40px 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            gap: 40px;
            align-items: flex-start;
            padding-top: 50px;
            border-top: 1px solid #eee;
        }
        .back-link {
            text-decoration: none;
            color: var(--muted);
            font-size: 0.9rem;
            display: block;
            margin-bottom: 20px;
        }
        .item-image {
            width: 450px;
            height: auto;
            border-radius: 4px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .item-info {
            flex: 1;
        }
        h1 {
            font-size: 1.8rem;
            margin: 0 0 10px;
            letter-spacing: 2px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .description {
            font-size: 1rem;
            color: var(--muted);
            margin-bottom: 30px;
        }
        .ingredients-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .ingredients-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .ingredient {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 0;
            border-bottom: 1px dotted #ccc;
            color: var(--muted);
            font-size: 0.95rem;
        }
        .check-icon {
            color: var(--muted);
            font-size: 0.8rem;
            opacity: 0.7;
        }
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            .item-image {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div style="max-width: 1000px; margin: 0 auto;">
        <a href="{{ route('restaurants.index') }}" class="back-link">← Quay lại thực đơn</a>
    </div>
    <div class="container">
        <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="item-image">
        <div class="item-info">
            <h1>{{ $product->name }}</h1>
            <p class="description">{{ $product->description }}</p>
            
            <h2 class="ingredients-title">Thành phần</h2>
            <ul class="ingredients-list">
                @php
                    $ingredients = explode("\n", $product->ingredients);
                @endphp
                @foreach($ingredients as $ingredient)
                    @if(trim($ingredient))
                    <li class="ingredient">
                        <span class="check-icon">✔</span>
                        {{ trim($ingredient) }}
                    </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</body>
</html>
