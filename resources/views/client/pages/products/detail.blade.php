@extends('client.layouts.default')

@section('main')
    <div class="product-detail">
        <div class="container my-5">
            <div class="row">
                <div class="col-6">
                    <div class="inner-thumb">
                        <img src="{{ $product->thumbnail }}" alt="{{ $product->title }}">
                    </div>
                </div>
                
                <div class="col-6">
                    <h1 class="inner-title">{{ $product->title }}</h1>
                    
                    @if(isset($product->category))
                        <div class="inner-category">
                            <span>Danh mục: </span>
                            <a href="/products/{{ $product->category->slug }}">
                                {{ $product->category->title }}
                            </a>
                        </div>
                    @endif
                    
                    @if(isset($product->priceNew))
                        <div class="inner-price-new">
                            {{ number_format($product->priceNew, 0, ',', '.') }} vnđ
                        </div>
                    @endif
                    
                    @if(isset($product->price))
                        <div class="inner-price-old">
                            {{ number_format($product->price, 0, ',', '.') }} vnđ
                        </div>
                    @endif
                    
                    @if(isset($product->discount_percentage))
                        <div class="inner-percent">
                            Giảm tới <span>{{ $product->discount_percentage }}%</span>
                        </div>
                    @endif
                    
                    @if(isset($product->stock))
                        <div class="inner-stock">
                            Còn lại <span>{{ $product->stock }}</span> sản phẩm
                        </div>
                    @endif
                    
                    <form action="/cart/add/{{ $product->id }}" method="POST">
                        @csrf
                        <input 
                            class="form-control mb-2" 
                            type="number" 
                            name="quantity" 
                            value="1" 
                            min="1" 
                            max="{{ $product->stock ?? 999 }}"
                        >
                        <button class="btn btn-primary" type="submit">
                            Thêm vào giỏ hàng
                        </button>
                    </form>
                </div>
            </div>

            <hr>

            <div class="container my-5">
                <div class="row">
                    <div class="col-12">
                        <div class="box-head">Mô tả sản phẩm</div>
                        <div class="inner-desc">
                            {!! $product->description !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection