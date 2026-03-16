<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden;">
        <div style="background-color: #1a1a1a; padding: 20px 30px;">
            <h1 style="color: #c9a96e; margin: 0; font-size: 20px;">Anabiya Collections</h1>
        </div>
        <div style="padding: 30px;">
            <h2 style="color: #1a1a1a; margin-top: 0;">Thank You for Your Order!</h2>
            <p style="color: #666;">Your order has been placed successfully. Here are the details:</p>

            <table style="width: 100%; margin: 20px 0; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; color: #666;"><strong>Order Number:</strong></td>
                    <td style="padding: 8px 0; color: #c9a96e; font-weight: bold;">{{ $order->order_number }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #666;"><strong>Date:</strong></td>
                    <td style="padding: 8px 0;">{{ $order->created_at->format('d M, Y h:i A') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #666;"><strong>Payment:</strong></td>
                    <td style="padding: 8px 0;">Cash on Delivery</td>
                </tr>
            </table>

            <h3 style="color: #1a1a1a; border-bottom: 1px solid #eee; padding-bottom: 10px;">Order Items</h3>
            <table style="width: 100%; border-collapse: collapse;">
                @foreach($order->items as $item)
                <tr style="border-bottom: 1px solid #f0f0f0;">
                    <td style="padding: 10px 0;">
                        {{ $item->product_name }}
                        @if($item->variant_info)<br><small style="color: #999;">{{ $item->variant_info }}</small>@endif
                    </td>
                    <td style="padding: 10px 0; text-align: center;">x{{ $item->quantity }}</td>
                    <td style="padding: 10px 0; text-align: right; font-weight: bold;">Rs. {{ number_format($item->total_price) }}</td>
                </tr>
                @endforeach
            </table>

            <table style="width: 100%; margin-top: 15px; border-top: 2px solid #eee;">
                <tr><td style="padding: 5px 0; color: #666;">Subtotal</td><td style="padding: 5px 0; text-align: right;">Rs. {{ number_format($order->subtotal) }}</td></tr>
                <tr><td style="padding: 5px 0; color: #666;">Shipping</td><td style="padding: 5px 0; text-align: right;">{{ $order->shipping_cost == 0 ? 'FREE' : 'Rs. ' . number_format($order->shipping_cost) }}</td></tr>
                @if($order->discount > 0)
                <tr><td style="padding: 5px 0; color: green;">Discount</td><td style="padding: 5px 0; text-align: right; color: green;">-Rs. {{ number_format($order->discount) }}</td></tr>
                @endif
                <tr style="border-top: 2px solid #1a1a1a;"><td style="padding: 10px 0; font-weight: bold; font-size: 16px;">Total</td><td style="padding: 10px 0; text-align: right; font-weight: bold; font-size: 16px;">Rs. {{ number_format($order->total) }}</td></tr>
            </table>

            <div style="margin-top: 20px; padding: 15px; background: #f8f6f3; border-radius: 6px;">
                <h4 style="margin: 0 0 8px; color: #1a1a1a;">Shipping Address</h4>
                <p style="margin: 0; color: #666; line-height: 1.5;">
                    {{ $order->customer_name }}<br>
                    {{ $order->shipping_address }}<br>
                    {{ $order->city }}{{ $order->state ? ', ' . $order->state : '' }} {{ $order->zip_code }}<br>
                    Phone: {{ $order->customer_phone }}
                </p>
            </div>
        </div>
        <div style="padding: 15px 30px; background: #f5f5f5; text-align: center; color: #999; font-size: 12px;">
            Thank you for shopping with Anabiya Collections!
        </div>
    </div>
</body>
</html>
