<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Shop;
use Illuminate\Support\Collection;

class CartService
{
    public function get(): array
    {
        return session('cart', ['shop_id' => null, 'items' => []]);
    }

    public function setShop(int $shopId): void
    {
        $cart = $this->get();
        if (($cart['shop_id'] ?? null) !== $shopId) {
            $cart['items'] = [];
        }
        $cart['shop_id'] = $shopId;
        $cart['items'] = $cart['items'] ?? [];
        session(['cart' => $cart]);
    }

    public function putItems(int $shopId, array $quantities): void
    {
        $activeIds = Product::query()
            ->where('availability', 'Active')
            ->whereIn('id', array_keys($quantities))
            ->pluck('id')
            ->all();

        $items = [];
        foreach ($quantities as $productId => $qty) {
            $qty = (int) $qty;
            if ($qty > 0 && in_array((int) $productId, $activeIds, true)) {
                $items[(int) $productId] = $qty;
            }
        }

        session(['cart' => [
            'shop_id' => $shopId,
            'items' => $items,
        ]]);
    }

    public function clear(): void
    {
        session()->forget('cart');
    }

    public function summary(?Shop $shop = null): array
    {
        $cart = $this->get();
        $productIds = array_keys($cart['items'] ?? []);
        $products = Product::query()->where('availability', 'Active')->whereIn('id', $productIds)->get()->keyBy('id');

        $lines = [];
        $subtotal = 0;
        $units = 0;

        foreach ($cart['items'] ?? [] as $productId => $qty) {
            $product = $products->get($productId);
            if (! $product) {
                continue;
            }
            $amount = $qty * (float) $product->price;
            $subtotal += $amount;
            $units += $qty;
            $lines[] = [
                'product' => $product,
                'qty' => $qty,
                'rate' => (float) $product->price,
                'amount' => $amount,
            ];
        }

        return [
            'lines' => $lines,
            'items_count' => count($lines),
            'units_count' => $units,
            'subtotal' => $subtotal,
            'discount_percent' => 0,
            'discount_amount' => 0,
            'total' => $subtotal,
        ];
    }

    public function shop(): ?Shop
    {
        $shopId = $this->get()['shop_id'] ?? null;

        return $shopId ? Shop::query()->find($shopId) : null;
    }
}
