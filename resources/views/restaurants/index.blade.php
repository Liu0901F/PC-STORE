<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Nhà Hàng</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #c49b63;
            --bg: #fff;
            --text: #222;
            --muted: #888;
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
        }
        .category-header {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 60px 0 30px;
        }
        .category-header::before,
        .category-header::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }
        .category-header span {
            padding: 0 20px;
            font-size: 2.5rem;
            font-weight: 300;
            color: #333;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        .menu-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            text-decoration: none;
            color: inherit;
            transition: transform 0.2s;
        }
        .menu-item:hover {
            transform: translateY(-2px);
        }
        .item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .item-content {
            flex: 1;
            border-bottom: 1px dotted #ccc;
            padding-bottom: 10px;
            position: relative;
        }
        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }
        .item-header h3 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: #111;
        }
        .item-price {
            font-weight: 700;
            font-size: 1.1rem;
            color: #111;
        }
        .item-description {
            font-size: 0.9rem;
            color: var(--muted);
            margin-top: 8px;
        }
        .actions {
            margin-bottom: 40px;
            text-align: right;
        }
        .btn {
            background: var(--text);
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
        }
        @media (max-width: 768px) {
            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="actions">
            <a href="{{ route('restaurants.create') }}" class="btn">+ Thêm Món Mới</a>
        </div>

        @foreach($grouped as $category => $items)
            <div class="category-header">
                <span>{{ $category }}</span>
            </div>
            <div class="menu-grid">
                @foreach($items as $item)
                    <a href="{{ route('restaurants.show', $item->id) }}" class="menu-item">
                        <img src="{{ asset('images/' . $item->image) }}" alt="{{ $item->name }}" class="item-image">
                        <div class="item-content">
                            <div class="item-header">
                                <h3>{{ $item->name }}</h3>
                                <div class="item-price">{{ number_format($item->price) }} đ</div>
                            </div>
                            <p class="item-description">{{ $item->description }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endforeach
    </div>
</body>
</html>
