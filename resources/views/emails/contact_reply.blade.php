<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Phản hồi liên hệ</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { width: 100%; max-width: 600px; margin: 20px auto; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
        .header { background: #2563eb; color: #ffffff; padding: 25px; text-align: center; }
        .content { padding: 30px; }
        .quote { background: #f8fafc; border-left: 4px solid #cbd5e1; padding: 15px; margin: 20px 0; font-style: italic; color: #64748b; }
        .reply-box { background: #eff6ff; border: 1px solid #bfdbfe; padding: 20px; border-radius: 8px; margin-top: 20px; color: #1e40af; }
        .footer { background: #f1f5f9; color: #94a3b8; padding: 15px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin: 0;">PC STORE - TRẢ LỜI LIÊN HỆ</h2>
        </div>
        <div class="content">
            <p>Xin chào <strong>{{ $contact->name }}</strong>,</p>
            <p>Chúng tôi đã nhận được yêu cầu liên hệ của bạn với nội dung:</p>
            
            <div class="quote">
                "{{ $contact->content }}"
            </div>

            <p>Dưới đây là phản hồi chính thức từ đội ngũ hỗ trợ PC Store:</p>
            
            <div class="reply-box">
                {!! nl2br(e($replyContent)) !!}
            </div>

            <p style="margin-top: 30px;">Nếu bạn cần hỗ trợ thêm, đừng ngần ngại phản hồi lại email này hoặc gọi hotline <strong>1900 1234</strong>.</p>
            <p>Trân trọng,<br>Đội ngũ PC Store</p>
        </div>
        <div class="footer">
            <p>Đây là email tự động từ hệ thống quản trị PC Store.</p>
            <p>Địa chỉ: 123 Đường ABC, Quận XYZ, TP. Hồ Chí Minh</p>
        </div>
    </div>
</body>
</html>
