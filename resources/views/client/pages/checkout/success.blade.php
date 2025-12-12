@extends('client.layouts.default')

@section('main')
<div class="container my-3">
    <div class="row">
        <div class="col-12">
            @include('client.components.box-head', ['title' => 'Đặt hàng thành công'])
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="alert alert-success">
                Chúc mừng bạn đã đặt hàng thành công! Chúng tôi sẽ xử lý đơn hàng trong thời gian sớm nhất.
            </div>
        </div>
    </div>

    @if($order)
        <div class="row">
            <div class="col-12">
                <h4 class="mb-2">Thông tin cá nhân</h4>
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td>Họ tên</td>
                            <td>{{ $order->fullname }}</td>
                        </tr>
                        <tr>
                            <td>Số điện thoại</td>
                            <td>{{ $order->phone }}</td>
                        </tr>
                        <tr>
                            <td>Địa chỉ</td>
                            <td>{{ $order->address }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <h4 class="mb-2">Thông tin đơn hàng</h4>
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
                        @if($order->items->count() > 0)
                            @foreach($order->items as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <img src="{{ $item->product->thumbnail }}" alt="{{ $item->product->title }}" width="50">
                                    </td>
                                    <td>{{ $item->product->title }}</td>
                                    <td>{{ number_format($item->price, 0, ',', '.') }} vnđ</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->total, 0, ',', '.') }} vnđ</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="text-center">Không có sản phẩm trong đơn hàng.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                @if($order->items->count() > 0)
                    <h3 class="text-end">Tổng đơn hàng: {{ number_format($order->total_price, 0, ',', '.') }} vnđ</h3>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
