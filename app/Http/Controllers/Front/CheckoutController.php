<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\OrderPlaced;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected SettingService $settings
    ) {
    }

    public function index()
    {
        if ($this->cartService->count() === 0) {
            return redirect()->route('shop')->with('error', 'Your cart is empty.');
        }

        return view('front.checkout');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($this->cartService->count() === 0) {
            return redirect()->route('shop')->with('error', 'Your cart is empty.');
        }

        // Generate unique order number
        $orderNumber = 'AC-' . date('Ymd') . '-' . str_pad(random_int(0, 99999), 5, '0', STR_PAD_LEFT);

        // Create order
        $order = Order::create([
            'order_number' => $orderNumber,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'shipping_address' => $request->shipping_address,
            'city' => $request->city,
            'state' => $request->state,
            'zip_code' => $request->zip_code,
            'subtotal' => $this->cartService->subtotal(),
            'shipping_cost' => $this->cartService->getShippingCost(),
            'discount' => $this->cartService->getDiscount(),
            'total' => $this->cartService->total(),
            'status' => 'pending',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'notes' => $request->notes,
        ]);

        // Create order items
        foreach ($this->cartService->getCart() as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'variant_id' => $item['variant_id'],
                'product_name' => $item['name'],
                'variant_info' => $item['variant_info'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'total_price' => $item['price'] * $item['quantity'],
            ]);
        }

        // Increment coupon used_count if coupon was applied
        $coupon = session('coupon');
        if ($coupon) {
            Coupon::where('id', $coupon['id'])->increment('used_count');
        }

        // Send order confirmation emails (silently fail if SMTP not configured)
        try {
            $order->load('items');
            Mail::to($order->customer_email)->send(new OrderPlaced($order));
            $adminEmail = $this->settings->get('contact_email', 'admin@anabiyacollections.com');
            Mail::to($adminEmail)->send(new OrderPlaced($order));
        } catch (\Exception $e) {
            // Email sending failed, but order is still placed
        }

        // Clear cart
        $this->cartService->clear();

        return redirect()->route('order.thankyou', $order->order_number)
            ->with('success', 'Your order has been placed successfully!');
    }
}
