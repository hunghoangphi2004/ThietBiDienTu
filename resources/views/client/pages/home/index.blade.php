@extends('client.layouts.default')

@section('main')
    <div class="section-products-featured my-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    @include('client.components.box-head', ['title' => 'Sản phẩm nổi bật'])
                </div>
            </div>
            @include('client.components.product-grid', ['products' => $productsFeatured])
        </div>
    </div>

    <div class="section-products-featured my-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    @include('client.components.box-head', ['title' => 'Sản phẩm mới'])
                </div>
            </div>
            @include('client.components.product-grid', ['products' => $productsNew])
        </div>
    </div>
@endsection