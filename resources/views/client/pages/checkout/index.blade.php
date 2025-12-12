@extends('client.layouts.default')

@section('main')
    <div class="container my-3">
        <div class="row">
            <div class="col-12">
                @include('client.components.box-head', ['title' => 'Đặt hàng'])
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
                        </tr>
                    </thead>
                    <tbody>
                        @if($cart && $cart->items->count() > 0)
                            @foreach($cart->items as $index => $item)
                                @php
                                    $product = $item->product;
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <img src="{{ $product->thumbnail }}" alt="{{ $product->title }}" width="80px">
                                    </td>
                                    <td>
                                        <p>{{ $product->title }}</p>
                                    </td>
                                    <td>{{ number_format($item->priceNew, 0, ',', '.') }} vnđ</td>
                                    <td>
                                        <input 
                                            type="number" 
                                            name="quantity" 
                                            value="{{ $item->quantity }}" 
                                            min="1" 
                                            style="width: 60px"
                                            readonly
                                        >
                                    </td>
                                    <td>{{ number_format($item->totalPrice, 0, ',', '.') }} vnđ</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="text-center">
                                    <p class="my-3">Không có sản phẩm nào trong giỏ hàng</p>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12 text-end">
                <h3>Tổng đơn hàng: {{ number_format($cart->totalPrice ?? 0, 0, ',', '.') }} vnđ</h3>
            </div>
        </div>

        @if($cart && $cart->items->count() > 0)
            <div class="row">
                <div class="col-12">
                    <div class="card p-4 my-4">
                        <form action="/checkout/order" method="POST">
                            @csrf
                            
                            <!-- Họ tên -->
                            <div class="mb-3">
                                <label for="fullname" class="form-label">Họ tên <span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    class="form-control @error('fullname') is-invalid @enderror" 
                                    id="fullname" 
                                    name="fullname" 
                                    value="{{ old('fullname') }}"
                                    required
                                >
                                @error('fullname')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Số điện thoại -->
                            <div class="mb-3">
                                <label for="phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    class="form-control @error('phone') is-invalid @enderror" 
                                    id="phone" 
                                    name="phone" 
                                    value="{{ old('phone') }}"
                                    required
                                >
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Địa chỉ -->
                            <div class="mb-3">
                                <label for="address" class="form-label">Địa chỉ <span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    class="form-control @error('address') is-invalid @enderror" 
                                    id="address" 
                                    name="address" 
                                    value="{{ old('address') }}"
                                    required
                                >
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <input type="hidden" name="payment_method" id="payment_method">

                            <button 
                                type="submit" 
                                class="btn btn-success w-100 btn-lg mb-3"
                                onclick="document.getElementById('payment_method').value='cod'"
                            >
                                ĐẶT HÀNG (COD)
                            </button>

                            <button 
                                type="submit" 
                                class="btn btn-primary w-100 btn-lg"
                                onclick="document.getElementById('payment_method').value='vnpay'"
                            >
                                THANH TOÁN ONLINE (VNPay)
                            </button>

                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-warning mt-3">
                Giỏ hàng của bạn đang trống, không thể đặt hàng.
            </div>
        @endif
    </div>
@endsection