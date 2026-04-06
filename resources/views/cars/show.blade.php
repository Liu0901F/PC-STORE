<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Details - {{ $car['model'] ?? 'Unknown' }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 3rem 1rem;
            display: flex;
            justify-content: center;
        }

        .car-card {
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            display: flex;
            max-width: 900px;
            width: 100%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
        }

        .car-image-container {
            flex: 1.2;
            background-color: #d1d5db;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 400px;
        }

        .car-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .car-details {
            flex: 1;
            padding: 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .car-title {
            font-size: 2.25rem;
            font-weight: 700;
            color: #111827;
            margin-top: 0;
            margin-bottom: 0.25rem;
        }

        .car-id {
            font-size: 1rem;
            color: #6b7280;
            margin-bottom: 2.5rem;
            font-weight: 600;
        }

        .detail-item {
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 0.85rem;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .detail-value {
            font-size: 1.25rem;
            color: #374151;
            font-weight: 400;
        }

        @media (max-width: 768px) {
            .car-card {
                flex-direction: column;
            }
            .car-image-container {
                min-height: 300px;
            }
            .car-details {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>

@if($car)
<div class="car-card">
    <div class="car-image-container">
        @if(isset($car['image']) && $car['image'])
            @php
                $isUrl = str_starts_with($car['image'], 'http');
                $imgSrc = $isUrl ? $car['image'] : asset('images/' . $car['image']);
            @endphp
            <img src="{{ $imgSrc }}" alt="{{ $car['model'] }}" class="car-image">
        @else
            <!-- Placeholder if no image is available -->
            <img src="https://images.unsplash.com/photo-1493238792000-8113da705763?auto=format&fit=crop&w=800&q=80" alt="Placeholder Car Image" class="car-image">
        @endif
    </div>
    
    <div class="car-details">
        <h1 class="car-title">{{ $car['model'] }}</h1>
        <div class="car-id">ID: #{{ $car['id'] }}</div>

        <div class="detail-item">
            <span class="detail-label">Make / Description</span>
            <span class="detail-value">{{ $car['description'] }}</span>
        </div>

        <div class="detail-item">
            <span class="detail-label">Model</span>
            <span class="detail-value">{{ $car['model'] }}</span>
        </div>

        <div class="detail-item">
            <span class="detail-label">Produced On</span>
            <span class="detail-value">{{ $car['produced_on'] }}</span>
        </div>
    </div>
</div>
@else
    <p>Car not found.</p>
@endif

</body>
</html>
