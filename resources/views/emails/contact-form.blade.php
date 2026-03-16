<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden;">
        <div style="background-color: #1a1a1a; padding: 20px 30px;">
            <h1 style="color: #c9a96e; margin: 0; font-size: 20px;">Anabiya Collections</h1>
        </div>
        <div style="padding: 30px;">
            <h2 style="color: #1a1a1a; margin-top: 0;">New Contact Form Message</h2>
            <table style="width: 100%; border-collapse: collapse;">
                <tr><td style="padding: 8px 0; color: #666; width: 100px;"><strong>Name:</strong></td><td style="padding: 8px 0;">{{ $data['name'] }}</td></tr>
                <tr><td style="padding: 8px 0; color: #666;"><strong>Email:</strong></td><td style="padding: 8px 0;">{{ $data['email'] }}</td></tr>
                @if(!empty($data['phone']))<tr><td style="padding: 8px 0; color: #666;"><strong>Phone:</strong></td><td style="padding: 8px 0;">{{ $data['phone'] }}</td></tr>@endif
                <tr><td style="padding: 8px 0; color: #666;"><strong>Subject:</strong></td><td style="padding: 8px 0;">{{ $data['subject'] }}</td></tr>
            </table>
            <div style="margin-top: 15px; padding: 15px; background: #f8f6f3; border-radius: 6px;">
                <p style="margin: 0; color: #333; line-height: 1.6;">{{ $data['message'] }}</p>
            </div>
        </div>
        <div style="padding: 15px 30px; background: #f5f5f5; text-align: center; color: #999; font-size: 12px;">
            This message was sent from the contact form on your website.
        </div>
    </div>
</body>
</html>
