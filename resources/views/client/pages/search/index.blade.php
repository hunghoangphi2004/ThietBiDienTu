@extends('client.layouts.default')

@section('main')
<div class="container my-3">
    <div class="row">
        <div class="col-12">
            @include('client.components.box-head', ['title' => 'Kết quả tìm kiếm'])
        </div>
    </div>

    @if($products->count() === 0)
        <div class="row">
            <div class="col-12">
                <p>Không tìm thấy sản phẩm nào.</p>
            </div>
        </div>
    @else
        @include('client.components.product-grid', ['products' => $products])
    @endif
</div>
@endsection
