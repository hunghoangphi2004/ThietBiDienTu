@extends('admin.layouts.default')
@php
    $prefixAdmin = config('system.prefix');
@endphp

@section('main')
<div class="container mt-4">
    <h1 class="mb-4">Chi tiết danh mục sản phẩm</h1>

    {{-- Title --}}
    @if($category->title)
        <h2 class="mb-4">{{ $category->title }}</h2>
    @endif

    {{-- Parent --}}
    @if($category->parent)
        <div class="mb-4">
            Danh mục cha: <b>{{ $category->parent->title }}</b>
        </div>
    @endif

    {{-- Thumbnail --}}
    @if($category->thumbnail)
        <div class="mb-4">
            <img src="{{ $category->thumbnail }}" style="width: 150px; border-radius: 4px; box-shadow: 0 0 5px rgba(0,0,0,0.2);" alt="Thumbnail">
        </div>
    @endif

    {{-- Status --}}
    @if($category->status)
        <div class="mb-4">
            Trạng thái: 
            @if($category->status === 'active')
                <span class="btn btn-success btn-sm">Hoạt động</span>
            @else
                <span class="btn btn-danger btn-sm">Ngưng hoạt động</span>
            @endif
        </div>
    @endif

    {{-- Position --}}
    @if($category->position !== null)
        <div class="mb-4">
            Vị trí: <b>{{ $category->position }}</b>
        </div>
    @endif

    {{-- Description --}}
    @if($category->description)
        <div class="mb-4">
            Mô tả: <b>{!! $category->description !!}</b>
        </div>
    @endif

    {{-- Edit button --}}
    <a href="/{{ $prefixAdmin }}/categories/edit/{{ $category->id }}" class="btn btn-warning btn-sm">Sửa</a>
</div>
@endsection
