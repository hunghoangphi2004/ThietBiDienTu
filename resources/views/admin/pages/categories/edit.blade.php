@extends('admin.layouts.default')

@section('main')
<div class="container mt-4">

    <h3 class="mb-4">Chỉnh sửa danh mục sản phẩm</h3>

    <form action="/admin/categories/edit/{{ $category->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        {{-- Title --}}
        <div class="form-group mb-3">
            <label>Tiêu đề</label>
            <input type="text" class="form-control" name="title" value="{{ $category->title }}" required>
        </div>

        {{-- Parent --}}
        <div class="form-group mb-3">
            <label>Danh mục cha</label>
            <select name="parent_id" class="form-control">
                <option value="">-- Chọn danh mục cha --</option>

                @include('admin.components.select-tree', [
                    'items' => $records,
                    'level' => 0,
                    'parent_id' => $category->parent_id
                ])
            </select>
        </div>

        {{-- Description --}}
        <div class="form-group mb-3">
            <label>Mô tả</label>
            <textarea name="description" class="form-control" rows="5">{{ $category->description }}</textarea>
        </div>

        {{-- Thumbnail --}}
        <div class="form-group mb-3">
            <label>Ảnh</label>
            <input type="file" name="thumbnail" class="form-control">
            @if($category->thumbnail)
                <img src="{{ $category->thumbnail }}" width="120" class="mt-2">
            @endif
        </div>

        {{-- Position --}}
        <div class="form-group mb-3">
            <label>Vị trí</label>
            <input type="number" name="position" class="form-control" value="{{ $category->position }}">
        </div>

        {{-- Status --}}
        <div class="form-group mb-3">
            <label>Trạng thái</label><br>
            <input type="radio" name="status" value="active" {{ $category->status == 'active' ? 'checked' : '' }}> Hoạt động
            <input type="radio" name="status" value="inactive" {{ $category->status == 'inactive' ? 'checked' : '' }}> Dừng hoạt động
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>

</div>
@endsection
