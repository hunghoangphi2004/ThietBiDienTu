<?php

namespace App\Helpers;

class ProductHelper
{
    /**
     * Tính giá mới cho một sản phẩm.
     */
    public static function priceNewProduct($product)
    {
        $price = $product->price ?? 0;
        $discount = $product->discount_percentage ?? 0;

        return round($price - ($price * $discount / 100));
    }

    /**
     * Tính giá mới cho nhiều sản phẩm.
     */
    public static function priceNewProducts($products)
    {
        return $products->map(function($item) {
            $item->priceNew = self::priceNewProduct($item);
            return $item;
        });
    }
}
