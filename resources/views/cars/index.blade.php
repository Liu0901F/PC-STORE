<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách xe</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; margin: 0; padding: 2rem; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        h1 { margin: 0; color: #1e293b; font-size: 1.875rem; }
        .btn { padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.875rem; cursor: pointer; border: none; transition: all 0.2s; }
        .btn-add { background-color: #2563eb; color: white; }
        .btn-add:hover { background-color: #1d4ed8; }
        .btn-edit { background-color: #f59e0b; color: white; margin-right: 0.5rem; }
        .btn-delete { background-color: #ef4444; color: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th { text-align: left; padding: 1rem; background-color: #f1f5f9; color: #475569; font-weight: 600; border-bottom: 2px solid #e2e8f0; }
        td { padding: 1rem; border-bottom: 1px solid #e2e8f0; color: #334155; }
        tr:hover { background-color: #f8fafc; }
        .img-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        .alert { padding: 1rem; margin-bottom: 1.5rem; border-radius: 6px; background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Danh sách xe</h1>
            <a href="{{ route('cars.create') }}" class="btn btn-add">+ Thêm xe mới</a>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên xe</th>
                    <th>Hãng xe</th>
                    <th>Mô tả</th>
                    <th>Ngày sản xuất</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cars as $car)
                <tr>
                    <td>
                        @php
                            $isUrl = str_starts_with($car->image, 'http');
                            $imgSrc = $isUrl ? $car->image : asset('images/' . $car->image);
                        @endphp
                        @if($car->image)
                            <img src="{{ $imgSrc }}" class="img-thumb" alt="{{ $car->model }}">
                        @else
                            <div style="background:#e2e8f0; width:50px; height:50px; border-radius:4px;"></div>
                        @endif
                    </td>
                    <td><a href="{{ route('cars.show', $car->id) }}" style="color:#2563eb; font-weight:600; text-decoration:none;">{{ $car->model }}</a></td>
                    <td><strong>{{ $car->manufacturer->mf_name ?? 'N/A' }}</strong></td>
                    <td>{{ Str::limit($car->description, 50) }}</td>
                    <td>{{ $car->produced_on }}</td>
                    <td style="display:flex;">
                        <a href="{{ route('cars.edit', $car->id) }}" class="btn btn-edit">Sửa</a>
                        <form action="{{ route('cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Xóa</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:2rem;">Chưa có xe nào trong hệ thống.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
