<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Log;

use App\Models\Product;

class CartController extends Controller
{
    /**
     * Thêm sản phẩm vào giỏ hàng
     */
    public function addPost(Request $request, $productId)
    {
        try {
            $request->validate([
                'quantity' => 'required|integer|min:1'
            ]);

            $cartId = $request->cookie('cartId');

            if (!$cartId) {
                return back()->with('error', 'Không tìm thấy giỏ hàng!');
            }

            $cart = Cart::findOrFail($cartId);

            $product = Product::findOrFail($productId);

            if ($product->stock < $request->quantity) {
                return back()->with('error', 'Sản phẩm không đủ số lượng trong kho!');
            }

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $productId)
                ->first();

            if ($cartItem) {
                $newQuantity = $cartItem->quantity + $request->quantity;

                if ($product->stock < $newQuantity) {
                    return back()->with('error', 'Số lượng vượt quá tồn kho!');
                }

                $cartItem->quantity = $newQuantity;
                $cartItem->save();
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $productId,
                    'quantity' => $request->quantity
                ]);
            }

            return back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng!');
        } catch (\Exception $e) {
            Log::error('Lỗi thêm vào giỏ hàng: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại!');
        }
    }

    /**
     * Xem giỏ hàng
     */
    public function index(Request $request)
    {
        $cartId = $request->cookie('cartId');

        if (!$cartId) {
            return view('client.pages.cart.index', ['cart' => null]);
        }

        $cart = Cart::with(['items.product'])->find($cartId);

        return view('client.pages.cart.index', compact('cart'));
    }

    /**
     * Cập nhật số lượng trong giỏ hàng
     */
    /**
     * Cập nhật số lượng trong giỏ hàng (dùng GET redirect)
     */
    public function update(Request $request, $productId, $quantity)
    {
        try {
            if ($quantity < 1) {
                return redirect('/cart')->with('error', 'Số lượng phải lớn hơn 0!');
            }

            $cartId = $request->cookie('cartId');
            $cart = Cart::findOrFail($cartId);

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $productId)
                ->firstOrFail();

            $product = Product::findOrFail($productId);

            if ($product->stock < $quantity) {
                return redirect('/cart')->with('error', 'Số lượng vượt quá tồn kho!');
            }

            $cartItem->quantity = $quantity;
            $cartItem->save();

            return redirect('/cart')->with('success', 'Đã cập nhật giỏ hàng!');
        } catch (\Exception $e) {
            return redirect('/cart')->with('error', 'Có lỗi xảy ra!');
        }
    }

    /**
     * Xóa sản phẩm khỏi giỏ hàng
     */
    public function delete(Request $request, $productId)
    {
        try {
            $cartId = $request->cookie('cartId');
            $cart = Cart::findOrFail($cartId);

            CartItem::where('cart_id', $cart->id)
                ->where('product_id', $productId)
                ->delete();

            return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
        } catch (\Exception $e) {
            return back()->with('error', 'Có lỗi xảy ra!');
        }
    }
}
