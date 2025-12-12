<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Helpers\VnpayHelper;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cartId = $request->cookie('cartId');

        if (!$cartId) {
            return redirect('/cart')->with('error', 'Không tìm thấy giỏ hàng!');
        }

        $cart = Cart::with(['items.product'])->find($cartId);

        if (!$cart || $cart->items->count() == 0) {
            return redirect('/cart')->with('error', 'Giỏ hàng trống!');
        }

        foreach ($cart->items as $item) {
            $product = $item->product;
            $priceNew = $product->price - ($product->price * ($product->discount_percentage ?? 0) / 100);

            $item->priceNew = $priceNew;
            $item->totalPrice = $priceNew * $item->quantity;
        }

        return view('client.pages.checkout.index', compact('cart'));
    }

    // public function order(Request $request)
    // {
    //     $request->validate([
    //         'fullname' => 'required|string|max:255',
    //         'phone'    => 'required|string|max:20',
    //         'address'  => 'required|string|max:255',
    //     ], [
    //         'fullname.required' => 'Vui lòng nhập họ tên',
    //         'phone.required'    => 'Vui lòng nhập số điện thoại',
    //         'address.required'  => 'Vui lòng nhập địa chỉ',
    //     ]);

    //     $cartId = $request->cookie('cartId');
    //     if (!$cartId) {
    //         return redirect('/cart')->with('error', 'Không tìm thấy giỏ hàng!');
    //     }

    //     $cart = Cart::with(['items.product'])->find($cartId);
    //     if (!$cart || $cart->items->count() == 0) {
    //         return redirect('/cart')->with('error', 'Giỏ hàng trống!');
    //     }

    //     $total = 0;
    //     foreach ($cart->items as $item) {
    //         $product = $item->product;
    //         $priceNew = $product->price - ($product->price * ($product->discount_percentage ?? 0) / 100);
    //         $total += $priceNew * $item->quantity;
    //     }

    //     $order = Order::create([
    //         'cart_id'  => $cart->id,
    //         'fullname' => $request->fullname,
    //         'phone'    => $request->phone,
    //         'address'  => $request->address,
    //         'total_price' => $total,
    //         'status'   => 'pending',
    //     ]);

    //     foreach ($cart->items as $item) {
    //         $product = $item->product;
    //         $priceNew = $product->price - ($product->price * ($product->discount_percentage ?? 0) / 100);

    //         $order->items()->create([
    //             'product_id' => $product->id,
    //             'quantity'   => $item->quantity,
    //             'price'      => $product->price,
    //             'discountPercentage' => $product->discount_percentage ?? 0,
    //         ]);
    //     }


    //     $cart->items()->delete();

    //     $paymentUrl = VnpayHelper::createPaymentUrl($request, $total, $order->id);

    //     return redirect($paymentUrl);
    // }
    public function order(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'phone'    => 'required|string|max:20',
            'address'  => 'required|string|max:255',
            'payment_method' => 'required|string|in:cod,vnpay',
        ]);

        $cartId = $request->cookie('cartId');
        if (!$cartId) {
            return redirect('/cart')->with('error', 'Không tìm thấy giỏ hàng!');
        }

        $cart = Cart::with(['items.product'])->find($cartId);
        if (!$cart || $cart->items->count() == 0) {
            return redirect('/cart')->with('error', 'Giỏ hàng trống!');
        }

        // Tính tổng
        $total = 0;
        foreach ($cart->items as $item) {
            $product = $item->product;
            $priceNew = $product->price - ($product->price * ($product->discount_percentage ?? 0) / 100);
            $total += $priceNew * $item->quantity;
        }

        // Tạo đơn
        $order = Order::create([
            'cart_id'  => $cart->id,
            'fullname' => $request->fullname,
            'phone'    => $request->phone,
            'address'  => $request->address,
            'total_price' => $total,
            'status'   => 'pending',
            'payment_method' => $request->payment_method,
        ]);

        // Lưu items
        foreach ($cart->items as $item) {
            $product = $item->product;
            $order->items()->create([
                'product_id' => $product->id,
                'quantity'   => $item->quantity,
                'price'      => $product->price,
                'discountPercentage' => $product->discount_percentage ?? 0,
            ]);
        }

        // Xóa item trong cart
        $cart->items()->delete();

        if ($request->payment_method === 'cod') {
            return redirect("/checkout/success/" . $order->id);
        }

        if ($request->payment_method === 'vnpay') {
            $paymentUrl = VnpayHelper::createPaymentUrl($request, $total, $order->id);
            return redirect($paymentUrl);
        }

        return redirect('/cart')->with('error', 'Phương thức thanh toán không hợp lệ!');
    }


    // Callback VNPay
    public function vnpayReturn(Request $request)
    {
        $result = VnpayHelper::verifyReturnUrl($request->query());

        if (!$result['isValid']) {
            return "Chữ ký không hợp lệ!";
        }

        $order = Order::find($result['orderId']);
        if (!$order) {
            return "Không tìm thấy đơn hàng phù hợp!";
        }

        if ($result['responseCode'] === '00') {
            $order->update(['status' => 'paid']);

            foreach ($order->items as $item) {
                $item->product->decrement('stock', $item->quantity);
            }

            Cart::find($order->cart_id)?->items()->delete();

            return redirect("/checkout/success/{$order->id}");
        }

        return "Thanh toán thất bại (Mã lỗi: {$result['responseCode']})";
    }



    public function success($orderId)
    {
        $order = Order::with(['items.product'])->findOrFail($orderId);

        return view('client.pages.checkout.success', compact('order'));
    }
}
