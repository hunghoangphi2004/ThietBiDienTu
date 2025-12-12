@extends('admin.layouts.default')
@php
    $prefixAdmin = config('system.prefix');
@endphp

@section('main')
<div class="container mt-4">
    <h3 class="mb-4">Chỉnh sửa sản phẩm</h3>

    <form action="/{{ $prefixAdmin }}/products/edit/{{ $product->id }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        @csrf
        @method('PATCH')

        <div class="row">
            {{-- Title --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Tên sản phẩm</label>
                <input type="text" name="title" class="form-control" value="{{ $product->title }}" required>
            </div>

            {{-- Slug --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" value="{{ $product->slug }}">
            </div>

            {{-- Category --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Danh mục</label>
                <select class="form-select" name="category_id" required>
                    @foreach ($productCategory as $cat)
                        <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Không hoạt động</option>
                </select>
            </div>

            {{-- Price --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Giá</label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price }}" required>
            </div>

            {{-- Discount --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Giảm giá (%)</label>
                <input type="number" step="0.01" name="discount_percentage" class="form-control" value="{{ $product->discount_percentage }}">
            </div>

            {{-- Stock --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Tồn kho</label>
                <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
            </div>

            {{-- Position --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Vị trí</label>
                <input type="number" name="position" class="form-control" value="{{ $product->position }}">
            </div>

            {{-- Featured --}}
            <div class="col-md-4 mb-3 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="featured" value="1" {{ $product->featured ? 'checked' : '' }}>
                    <label class="form-check-label">Sản phẩm nổi bật</label>
                </div>
            </div>

            {{-- Thumbnail --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Ảnh đại diện</label>
                <input type="file" name="image" class="form-control">
                <img src="{{ $product->thumbnail }}" width="100" class="mt-2">
            </div>

            {{-- Description --}}
            <div class="col-12 mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="4">{{ $product->description }}</textarea>
            </div>

            {{-- Submit --}}
            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-success px-4">Cập nhật</button>
                <a href="/{{ $prefixAdmin }}/products" class="btn btn-secondary">Quay lại</a>
            </div>
        </div>
    </form>
</div>
@endsection
