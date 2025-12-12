@extends('admin.layouts.default')

@section('main')
@php
    $prefixAdmin = config('system.prefix');
@endphp

<div class="container mt-4">
    <h1>Chi tiết sản phẩm</h1>

    @if(!empty($product->title))
        <h1 class="mb-4">{{ $product->title }}</h1>
    @endif

    @if(isset($product->price))
        <div class="mb-4">Giá: <b>{{ number_format($product->price, 0, ',', '.') }}₫</b></div>
    @endif

    @if(isset($product->discount_percentage))
        <div class="mb-4">Giảm giá: <b>{{ $product->discount_percentage }}%</b></div>
    @endif

    @if(isset($product->stock))
        <div class="mb-4">Còn lại: <b>{{ $product->stock }}</b></div>
    @endif

    @if(!empty($product->thumbnail))
        <div class="mb-4">
            <img src="{{ $product->thumbnail }}" style="width: 100px;">
        </div>
    @endif

    @if(!empty($product->status))
        <div class="mb-4">
            Trạng thái: 
            @if($product->status === 'active')
                <span class="btn btn-success">Hoạt động</span>
            @else
                <span class="btn btn-danger">Ngưng hoạt động</span>
            @endif
        </div>
    @endif

    @if(isset($product->position))
        <div class="mb-4">Vị trí: <b>{{ $product->position }}</b></div>
    @endif

    @if(!empty($product->description))
        <div class="mb-4">Mô tả: <b>{!! $product->description !!}</b></div>
    @endif

    <a href="/{{ $prefixAdmin }}/products/edit/{{ $product->id }}" class="btn btn-warning btn-sm">Sửa</a>
</div>
@endsection
