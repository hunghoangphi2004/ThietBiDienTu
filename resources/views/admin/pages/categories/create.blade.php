@extends('admin.layouts.default')
@php
    $prefixAdmin = config('system.prefix');
@endphp

@section('main')
<div class="container mt-4">
    <h3 class="mb-4">Thêm danh mục sản phẩm</h3>

    <form action="/{{ $prefixAdmin }}/categories/create" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        @csrf

        <div class="row">
            {{-- Title --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Tên danh mục</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            {{-- Slug --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" placeholder="Tự tạo hoặc nhập tay">
            </div>

            {{-- Parent category --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Danh mục cha</label>
                <select class="form-select" name="parent_id">
                    <option value="">Không có</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="active">Hoạt động</option>
                    <option value="inactive">Dừng hoạt động</option>
                </select>
            </div>

            {{-- Position --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Vị trí</label>
                <input type="number" name="position" class="form-control">
            </div>

            {{-- Thumbnail --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Ảnh đại diện</label>
                <input type="file" name="thumbnail" class="form-control">
            </div>

            {{-- Description --}}
            <div class="col-12 mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>

            {{-- Submit --}}
            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-primary px-4">Tạo danh mục</button>
                <a href="/{{ $prefixAdmin }}/categories" class="btn btn-secondary">Quay lại</a>
            </div>
        </div>
    </form>
</div>
@endsection
