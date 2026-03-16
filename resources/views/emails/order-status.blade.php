<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden;">
        <div style="background-color: #1a1a1a; padding: 20px 30px;">
            <h1 style="color: #c9a96e; margin: 0; font-size: 20px;">Anabiya Collections</h1>
        </div>
        <div style="padding: 30px;">
            <h2 style="color: #1a1a1a; margin-top: 0;">Order Status Updated</h2>
            <p style="color: #666;">Your order status has been updated. Here are the details:</p>

            <div style="margin: 20px 0; padding: 20px; background: #f8f6f3; border-radius: 8px; text-align: center;">
                <p style="margin: 0 0 5px; color: #666; font-size: 14px;">Order Number</p>
                <p style="margin: 0 0 15px; color: #c9a96e; font-size: 20px; font-weight: bold;">{{ $order->order_number }}</p>
                <p style="margin: 0 0 5px; color: #666; font-size: 14px;">Current Status</p>
                <p style="margin: 0; font-size: 18px; font-weight: bold; color: #1a1a1a; text-transform: uppercase;">{{ $order->status }}</p>
            </div>

            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <tr><td style="padding: 8px 0; color: #666;"><strong>Customer:</strong></td><td style="padding: 8px 0;">{{ $order->customer_name }}</td></tr>
                <tr><td style="padding: 8px 0; color: #666;"><strong>Total:</strong></td><td style="padding: 8px 0; font-weight: bold;">Rs. {{ number_format($order->total) }}</td></tr>
                <tr><td style="padding: 8px 0; color: #666;"><strong>Payment:</strong></td><td style="padding: 8px 0;">Cash on Delivery</td></tr>
            </table>

            <p style="color: #666; margin-top: 20px;">You can track your order by visiting our website and checking your order history.</p>
            <p style="color: #666; margin-top: 10px;">If you have any questions about your order, please don't hesitate to contact us.</p>
        </div>
        <div style="padding: 15px 30px; background: #f5f5f5; text-align: center; color: #999; font-size: 12px;">
            Thank you for shopping with Anabiya Collections!
        </div>
    </div>
</body>
</html>
