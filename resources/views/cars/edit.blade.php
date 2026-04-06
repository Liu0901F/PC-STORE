<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa thông tin xe</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; margin: 0; padding: 3rem 1rem; display: flex; justify-content: center; }
        .form-container { background-color: #ffffff; border-radius: 12px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05); padding: 2.5rem; max-width: 500px; width: 100%; }
        h1 { color: #111827; font-size: 1.8rem; margin-top: 0; margin-bottom: 1.5rem; text-align: center; }
        .form-group { margin-bottom: 1.25rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; color: #374151; font-size: 0.9rem; }
        input[type="text"], input[type="date"], textarea, select { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 6px; font-family: inherit; font-size: 1rem; box-sizing: border-box; }
        .btn-submit { background-color: #f59e0b; color: white; font-weight: 600; padding: 0.8rem 1.5rem; border: none; border-radius: 6px; width: 100%; font-size: 1rem; cursor: pointer; margin-top: 1rem; }
        .btn-submit:hover { background-color: #d97706; }
        .btn-back { display: block; text-align: center; margin-top: 1rem; color: #6b7280; text-decoration: none; font-size: 0.9rem; }
        .error-msg { color: #dc2626; font-size: 0.85rem; margin-top: 0.4rem; }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Sửa thông tin xe</h1>
        <form action="{{ route('cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="model">Tên mẫu xe</label>
                <input type="text" id="model" name="model" value="{{ old('model', $car->model) }}" required>
                @error('model')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="mf_id">Hãng xe</label>
                <select id="mf_id" name="mf_id" required>
                    @foreach($manufacturers as $mf)
                        <option value="{{ $mf->id }}" {{ (old('mf_id', $car->mf_id) == $mf->id) ? 'selected' : '' }}>{{ $mf->mf_name }}</option>
                    @endforeach
                </select>
                @error('mf_id')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea id="description" name="description" required>{{ old('description', $car->description) }}</textarea>
                @error('description')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="produced_on">Ngày sản xuất</label>
                <input type="date" id="produced_on" name="produced_on" value="{{ old('produced_on', $car->produced_on) }}" required>
                @error('produced_on')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="image">Ảnh (Để trống nếu không muốn thay đổi)</label>
                @if($car->image)
                    <div style="margin-bottom: 10px;">
                        @php
                            $isUrl = str_starts_with($car->image, 'http');
                            $imgSrc = $isUrl ? $car->image : asset('images/' . $car->image);
                        @endphp
                        <img src="{{ $imgSrc }}" alt="Current car image" style="width: 100px; height: auto; border-radius: 4px;">
                        <p style="font-size: 0.8rem; color: #6b7280;">Ảnh hiện tại</p>
                    </div>
                @endif
                <input type="file" id="image" name="image" accept="image/*">
                @error('image')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn-submit">Cập nhật thông tin</button>
        </form>
        <a href="{{ route('cars.index') }}" class="btn-back">Hủy bỏ</a>
    </div>
</body>
</html>
