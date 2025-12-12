<div class="col-lg-4 col-md-6 col-12 mb-4">
    <div class="product-item">
        <div class="inner-image">
            <img src="{{ $item->thumbnail }}" alt="{{ $item->title }}">
            @if($item->featured == "1")
                <div class="inner-featured">Nổi bật</div>
            @endif
        </div>
        <div class="inner-content">
            <h3 class="inner-title">
                <a href="/products/detail/{{ $item->slug }}">{{ $item->title }}</a>
            </h3>
            <div class="inner-price-new">{{ number_format($item->priceNew ?? 0, 0, ',', '.') }} vnđ</div>
            <div class="inner-price-old">{{ number_format($item->price ?? 0, 0, ',', '.') }} vnđ</div>
            <div class="inner-discount">{{ $item->discount_percentage ?? 0 }}%</div>
        </div>
        <div class="inner-footer text-center my-3">
            <a class="btn btn-primary" href="/products/detail/{{ $item->slug }}">Xem chi tiết</a>
        </div>
    </div>
</div>