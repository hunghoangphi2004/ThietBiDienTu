@extends('admin.layouts.default')

@section('main')
    <h1 class="mb-4">Chi tiết đơn hàng</h1>

    {{-- Thông tin chung --}}
    <div class="card mb-3">
        <div class="card-header">Thông tin đơn hàng</div>
        <div class="card-body">
            <p>
                <strong>Trạng thái:</strong>
                @if($order->status == 'paid')
                    <span class="text-success">Đã thanh toán</span>
                @else
                    <span class="text-danger">Chưa thanh toán</span>
                @endif
            </p>
            <p>
                <strong>Ngày tạo:</strong>
                {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i:s') }}
            </p>
            <p>
                <strong>Người đặt hàng:</strong>
                {{ $order->fullname }}
            </p>
            <p>
                <strong>Số điện thoại:</strong>
                {{ $order->phone }}
            </p>
            <p>
                <strong>Địa chỉ:</strong>
                {{ $order->address }}
            </p>
        </div>
    </div>

    {{-- Danh sách sản phẩm trong đơn --}}
    <div class="card">
        <div class="card-header">Danh sách sản phẩm</div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên sản phẩm</th>
                        <th>Ảnh</th>
                        <th>Số lượng</th>
                        <th>Giá gốc</th>
                        <th>Giảm giá (%)</th>
                        <th>Giá sau giảm</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->products as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $product->title }}</td>
                            <td>
                                @if($product->thumbnail)
                                    <img src="{{ $product->thumbnail }}" 
                                         alt="{{ $product->title }}" 
                                         style="width:100px;height:100px;object-fit:cover;border-radius:8px;">
                                @else
                                    <span>Không có ảnh</span>
                                @endif
                            </td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ number_format($product->price, 0, ',', '.') }} ₫</td>
                            <td>{{ $product->discountPercentage }}%</td>
                            <td>{{ number_format($product->priceNew, 0, ',', '.') }} ₫</td>
                            <td>{{ number_format($product->totalPrice, 0, ',', '.') }} ₫</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tổng tiền --}}
    <div class="card mt-3">
        <div class="card-body text-end">
            <h5>Tổng cộng:</h5>
            <h4 class="text-danger">{{ number_format($order->totalPrice, 0, ',', '.') }} ₫</h4>
        </div>
    </div>

    <a href="{{ url(config('system.prefix') . '/orders') }}" class="btn btn-secondary mt-3">
        ← Quay lại danh sách
    </a>
@endsection