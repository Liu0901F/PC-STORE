<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Xác nhận đơn hàng</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; border: 1px solid #eee; }
        .header { background: #2563eb; color: #ffffff; padding: 30px; text-align: center; }
        .content { padding: 30px; }
        .footer { background: #f8fafc; color: #64748b; padding: 20px; text-align: center; font-size: 12px; }
        .order-info { margin-bottom: 30px; background: #f1f5f9; padding: 20px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; border-bottom: 2px solid #eee; padding: 10px; font-size: 14px; }
        td { padding: 10px; border-bottom: 1px solid #eee; font-size: 14px; }
        .total { font-weight: bold; font-size: 18px; color: #ef4444; }
        .btn { display: inline-block; padding: 12px 25px; background: #2563eb; color: #ffffff; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>PC STORE</h1>
            <p>Cảm ơn bạn đã đặt hàng!</p>
        </div>
        <div class="content">
            <p>Xin chào <strong>{{ $order->full_name }}</strong>,</p>
            <p>Đơn hàng của bạn đã được tiếp nhận và đang trong quá trình xử lý. Dưới đây là thông tin chi tiết đơn hàng của bạn:</p>
            
            <div class="order-info">
                <h3 style="margin-top: 0;">Thông tin đơn hàng #ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h3>
                <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Số điện thoại:</strong> {{ $order->phone }}</p>
                <p><strong>Địa chỉ:</strong> {{ $order->address }}</p>
                @if($order->note)
                    <p><strong>Ghi chú:</strong> {{ $order->note }}</p>
                @endif
            </div>

            <h3>Chi tiết sản phẩm</h3>
            <table>
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>SL</th>
                        <th style="text-align: right;">Đơn giá</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->details as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td style="text-align: right;">{{ number_format($item->price, 0, ',', '.') }}đ</td>
                    </tr>
                    @endforeach
                    <tr>
                        <td colspan="2" style="text-align: right; padding-top: 20px;"><strong>Tổng cộng:</strong></td>
                        <td style="text-align: right; padding-top: 20px;" class="total">{{ number_format($order->total_price, 0, ',', '.') }}đ</td>
                    </tr>
                </tbody>
            </table>

            <div style="text-align: center;">
                <a href="{{ url('/') }}" class="btn">Tiếp tục mua sắm</a>
            </div>

            <p style="margin-top: 30px;">Nếu bạn có bất kỳ thắc mắc nào, vui lòng liên hệ với chúng tôi qua số hotline: <strong>1900 1234</strong>.</p>
        </div>
        <div class="footer">
            <p>&copy; 2024 PC Store - Hệ thống linh kiện máy tính hàng đầu Việt Nam</p>
            <p>Địa chỉ: 123 Đường ABC, Quận XYZ, TP. Hồ Chí Minh</p>
        </div>
    </div>
</body>
</html>
