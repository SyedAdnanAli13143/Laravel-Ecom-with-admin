<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService)
    {
    }

    public function index()
    {
        $cartItems = $this->cartService->getCart();
        return view('front.cart', compact('cartItems'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'integer|min:1',
            'variant_id' => 'nullable|integer|exists:product_variants,id',
        ]);

        $this->cartService->add(
            $request->product_id,
            $request->input('quantity', 1),
            $request->variant_id
        );

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart!',
            'count' => $this->cartService->count(),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'quantity' => 'required|integer|min:0',
        ]);

        $this->cartService->update($request->key, $request->quantity);

        return redirect()->back()->with('success', 'Cart updated successfully.');
    }

    public function remove(string $key)
    {
        $this->cartService->remove($key);

        return redirect()->back()->with('success', 'Item removed from cart.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $coupon = Coupon::where('code', $request->code)
            ->where('is_active', true)
            ->first();

        if (!$coupon) {
            return redirect()->back()->with('error', 'Invalid coupon code.');
        }

        // Check dates
        $now = now();
        if ($coupon->starts_at && $coupon->starts_at->gt($now)) {
            return redirect()->back()->with('error', 'This coupon is not yet active.');
        }
        if ($coupon->expires_at && $coupon->expires_at->lt($now)) {
            return redirect()->back()->with('error', 'This coupon has expired.');
        }

        // Check usage limit
        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return redirect()->back()->with('error', 'This coupon has reached its usage limit.');
        }

        // Check minimum order
        $subtotal = $this->cartService->subtotal();
        if ($coupon->min_order && $subtotal < $coupon->min_order) {
            return redirect()->back()->with('error', "Minimum order amount is Rs. {$coupon->min_order} for this coupon.");
        }

        // Calculate discount
        if ($coupon->type === 'percentage') {
            $discount = ($subtotal * $coupon->value) / 100;
        } else {
            $discount = $coupon->value;
        }

        // Discount cannot exceed subtotal
        $discount = min($discount, $subtotal);

        session()->put('coupon', [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'discount' => $discount,
        ]);

        return redirect()->back()->with('success', 'Coupon applied successfully.');
    }

    public function removeCoupon()
    {
        session()->forget('coupon');

        return redirect()->back()->with('success', 'Coupon removed.');
    }
}
