<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Món Ăn Mới</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #c49b63;
            --bg: #f9f9f9;
            --card: #fff;
            --text: #222;
            --error: #e74c3c;
        }
        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            padding: 40px 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
        .card {
            background: var(--card);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        }
        h1 {
            margin: 0 0 30px;
            font-size: 1.5rem;
            text-align: center;
        }
        .alert-error {
            background: #fdf2f2;
            border-left: 4px solid var(--error);
            color: var(--error);
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 4px;
        }
        .alert-error ul {
            margin: 10px 0 0;
            padding-left: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        .form-control:focus {
            border-color: var(--primary);
        }
        .form-control.is-invalid {
            border-color: var(--error);
        }
        .error-message {
            color: var(--error);
            font-size: 0.85rem;
            margin-top: 5px;
        }
        .btn {
            background: var(--text);
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
            font-weight: 700;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #444;
        }
        .back-link {
            text-decoration: none;
            color: #888;
            font-size: 0.9rem;
            display: block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('restaurants.index') }}" class="back-link">← Quay lại danh sách</a>
        
        <div class="card">
            <h1>Thêm Món Mới</h1>

            @if ($errors->any())
                <div class="alert-error">
                    <strong>Đã xảy ra lỗi!</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('restaurants.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="name">Tên món ăn</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                    @error('name') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="category">Danh mục</label>
                    <select name="category" id="category" class="form-control @error('category') is-invalid @enderror">
                        <option value="">Chọn danh mục</option>
                        <option value="Cơm Dĩa" {{ old('category') == 'Cơm Dĩa' ? 'selected' : '' }}>Cơm Dĩa</option>
                        <option value="Bánh mỳ" {{ old('category') == 'Bánh mỳ' ? 'selected' : '' }}>Bánh mỳ</option>
                        <option value="Bún phở" {{ old('category') == 'Bún phở' ? 'selected' : '' }}>Bún phở</option>
                    </select>
                    @error('category') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="price">Giá (VNĐ)</label>
                    <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}">
                    @error('price') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Mô tả ngắn</label>
                    <input type="text" name="description" id="description" class="form-control @error('description') is-invalid @enderror" value="{{ old('description') }}">
                    @error('description') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="ingredients">Thành phần (Mỗi dòng một thành phần)</label>
                    <textarea name="ingredients" id="ingredients" class="form-control @error('ingredients') is-invalid @enderror" rows="5">{{ old('ingredients') }}</textarea>
                    @error('ingredients') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="image_file">Ảnh món ăn</label>
                    <input type="file" name="image_file" id="image_file" class="form-control @error('image_file') is-invalid @enderror">
                    @error('image_file') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn">Lưu Món Ăn</button>
            </form>
        </div>
    </div>
</body>
</html>
