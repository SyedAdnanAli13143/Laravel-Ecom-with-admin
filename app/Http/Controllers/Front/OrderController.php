<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function thankYou(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('items')
            ->firstOrFail();

        // Only allow access if user just placed this order (session check)
        if (!session('success') && !session()->has('_old_input')) {
            return redirect()->route('track.order.form')
                ->with('error', 'Please use order tracking to view your order details.');
        }

        return view('front.order-confirmation', compact('order'));
    }

    public function trackForm()
    {
        return view('front.track-order');
    }

    public function track(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
            'customer_email' => 'required|email',
        ]);

        $order = Order::where('order_number', $request->order_number)
            ->where('customer_email', $request->customer_email)
            ->with('items')
            ->first();

        if (!$order) {
            return back()->with('error', 'No order found with the provided details.');
        }

        return view('front.track-order', compact('order'));
    }
}
