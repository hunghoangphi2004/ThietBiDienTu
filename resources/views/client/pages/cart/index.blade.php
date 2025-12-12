@extends('client.layouts.default')

@section('main')
    <div class="container my-3">
        <div class="row">
            <div class="col-12">
                @include('client.components.box-head', ['title' => 'Giỏ hàng'])
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Ảnh</th>
                            <th>Tên</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Tổng tiền</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($cart && $cart->items->count() > 0)
                            @foreach($cart->items as $index => $item)
                                @php
                                    $product = $item->product;
                                    $priceNew = $product->price - ($product->price * ($product->discount_percentage ?? 0) / 100);
                                    $totalPrice = $priceNew * $item->quantity;
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <img src="{{ $product->thumbnail }}" alt="{{ $product->title }}" width="80px">
                                    </td>
                                    <td>
                                        <a href="/products/detail/{{ $product->slug }}">{{ $product->title }}</a>
                                    </td>
                                    <td>{{ number_format($priceNew, 0, ',', '.') }} vnđ</td>
                                    <td>
                                        <input 
                                            type="number" 
                                            name="quantity" 
                                            value="{{ $item->quantity }}" 
                                            min="1" 
                                            product-id="{{ $product->id }}"
                                            style="width: 60px"
                                        >
                                    </td>
                                    <td>{{ number_format($totalPrice, 0, ',', '.') }} vnđ</td>
                                    <td>
                                        <form action="/cart/delete/{{ $product->id }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa?')">
                                                Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center">
                                    <p class="my-3">Không có sản phẩm nào trong giỏ hàng</p>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                @if($cart && $cart->items->count() > 0)
                    <h3 class="text-end">Tổng đơn hàng: {{ number_format($cart->totalPrice, 0, ',', '.') }} vnđ</h3>
                    <div class="text-end mt-3">
                        <a href="/checkout" class="btn btn-success btn-lg">THANH TOÁN</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <script src="/js/cart.js"></script>
@endsection