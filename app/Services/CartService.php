<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;

class CartService
{
    public function getCart(): array
    {
        return session()->get('cart', []);
    }

    public function add(int $productId, int $quantity = 1, ?int $variantId = null): void
    {
        $cart = $this->getCart();
        $key = $productId . '-' . ($variantId ?? '0');

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $product = Product::with('primaryImage')->findOrFail($productId);
            $variant = $variantId ? ProductVariant::find($variantId) : null;

            $price = $product->sale_price ?? $product->price;
            if ($variant) {
                $price += $variant->price_adjustment;
            }

            $cart[$key] = [
                'product_id' => $productId,
                'variant_id' => $variantId,
                'name' => $product->name,
                'price' => $price,
                'original_price' => $product->price + ($variant ? $variant->price_adjustment : 0),
                'quantity' => $quantity,
                'image' => $product->primaryImage?->image_path,
                'variant_info' => $variant ? trim(($variant->color ?? '') . ' / ' . ($variant->size ?? ''), ' /') : null,
            ];
        }

        session()->put('cart', $cart);
    }

    public function update(string $key, int $quantity): void
    {
        $cart = $this->getCart();
        if (isset($cart[$key])) {
            if ($quantity <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['quantity'] = $quantity;
            }
            session()->put('cart', $cart);
        }
    }

    public function remove(string $key): void
    {
        $cart = $this->getCart();
        unset($cart[$key]);
        session()->put('cart', $cart);
    }

    public function clear(): void
    {
        session()->forget('cart');
        session()->forget('coupon');
    }

    public function count(): int
    {
        return array_sum(array_column($this->getCart(), 'quantity'));
    }

    public function subtotal(): float
    {
        $total = 0;
        foreach ($this->getCart() as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public function getDiscount(): float
    {
        return session()->get('coupon.discount', 0);
    }

    public function getShippingCost(): float
    {
        $settings = app(\App\Services\SettingService::class);
        $shippingCost = (float) $settings->get('shipping_cost', 200);
        $freeThreshold = (float) $settings->get('free_shipping_threshold', 5000);

        if ($this->subtotal() >= $freeThreshold) {
            return 0;
        }
        return $shippingCost;
    }

    public function total(): float
    {
        return $this->subtotal() - $this->getDiscount() + $this->getShippingCost();
    }
}
