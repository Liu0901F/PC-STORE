<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Car</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 3rem 1rem;
            display: flex;
            justify-content: center;
        }

        .form-container {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 2.5rem;
            max-width: 500px;
            width: 100%;
        }

        h1 {
            color: #111827;
            font-size: 1.8rem;
            margin-top: 0;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #374151;
            font-size: 0.9rem;
        }

        input[type="text"], input[type="date"], textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: inherit;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }

        input[type="text"]:focus, input[type="date"]:focus, textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn-submit {
            background-color: #2563eb;
            color: white;
            font-weight: 600;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 6px;
            width: 100%;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 1rem;
        }

        .btn-submit:hover {
            background-color: #1d4ed8;
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 1rem;
            color: #6b7280;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-back:hover {
            color: #374151;
            text-decoration: underline;
        }

        .error-msg {
            color: #dc2626;
            font-size: 0.85rem;
            margin-top: 0.4rem;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Add New Car</h1>
        <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="model">Tên mẫu xe</label>
                <input type="text" id="model" name="model" value="{{ old('model') }}" required placeholder="Ví dụ: Toyota Camry">
                @error('model')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="mf_id">Hãng xe</label>
                <select id="mf_id" name="mf_id" required style="width:100%; padding:0.75rem; border:1px solid #d1d5db; border-radius:6px; font-family:inherit;">
                    <option value="">-- Chọn hãng xe --</option>
                    @foreach($manufacturers as $mf)
                        <option value="{{ $mf->id }}" {{ old('mf_id') == $mf->id ? 'selected' : '' }}>{{ $mf->mf_name }}</option>
                    @endforeach
                </select>
                @error('mf_id')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea id="description" name="description" required placeholder="Nhập mô tả xe...">{{ old('description') }}</textarea>
                @error('description')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="produced_on">Ngày sản xuất</label>
                <input type="date" id="produced_on" name="produced_on" value="{{ old('produced_on') }}" required>
                @error('produced_on')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="image">Chọn ảnh từ máy tính</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                @error('image')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn-submit">Lưu xe mới</button>
        </form>
        <a href="{{ route('cars.index') }}" class="btn-back">Cancel & Go Back</a>
    </div>
</body>
</html>
