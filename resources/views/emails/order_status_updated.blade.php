<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cập nhật trạng thái đơn hàng</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; border: 1px solid #eee; }
        .header { background: #1e293b; color: #ffffff; padding: 30px; text-align: center; }
        .content { padding: 30px; }
        .status-badge { 
            display: inline-block; 
            padding: 8px 15px; 
            border-radius: 20px; 
            font-weight: bold; 
            font-size: 14px;
            margin: 20px 0;
        }
        .status-0 { background: #fef3c7; color: #92400e; } /* Chờ xác nhận */
        .status-1 { background: #dcfce7; color: #166534; } /* Đang giao */
        .status-2 { background: #dbeafe; color: #1e40af; } /* Đã giao */
        .status-3 { background: #fee2e2; color: #991b1b; } /* Đã hủy */
        
        .footer { background: #f8fafc; color: #64748b; padding: 20px; text-align: center; font-size: 12px; }
        .btn { display: inline-block; padding: 12px 25px; background: #2563eb; color: #ffffff; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>PC STORE</h1>
            <p>Thông tin cập nhật về đơn hàng của bạn</p>
        </div>
        <div class="content">
            <p>Xin chào <strong>{{ $order->full_name }}</strong>,</p>
            <p>Trạng thái đơn hàng <strong>#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</strong> của bạn vừa có sự thay đổi:</p>
            
            <div style="text-align: center;">
                <div class="status-badge status-{{ $order->status }}">
                    {{ $statusName }}
                </div>
            </div>

            @if($order->status == 1)
                <p>Chúng tôi đã bắt đầu đóng gói và bàn giao cho đơn vị vận chuyển. Bạn hãy chú ý điện thoại để nhận hàng nhé!</p>
            @elseif($order->status == 2)
                <p>Đơn hàng đã được giao thành công. Cảm ơn bạn đã tin tưởng mua sắm tại PC Store!</p>
            @elseif($order->status == 3)
                <p>Chúng tôi rất tiếc phải thông báo rằng đơn hàng này đã bị hủy. Nếu có nhầm lẫn, vui lòng liên hệ lại với chúng tôi.</p>
            @endif

            <p style="margin-top: 20px;">Để xem lại chi tiết đơn hàng, bạn có thể nhấn vào nút bên dưới:</p>
            
            <div style="text-align: center;">
                <a href="{{ route('pc.order_history') }}" class="btn">Kiểm tra lịch sử đơn hàng</a>
            </div>

            <p style="margin-top: 30px;">Trân trọng,<br>Đội ngũ PC Store</p>
        </div>
        <div class="footer">
            <p>&copy; 2024 PC Store - Hệ thống linh kiện máy tính hàng đầu Việt Nam</p>
            <p>Hotline: 1900 1234</p>
        </div>
    </div>
</body>
</html>
