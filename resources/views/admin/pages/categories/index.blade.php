@extends('admin.layouts.default')

@section('main')
@php
    $prefixAdmin = config('system.prefix');
@endphp

@if(in_array('products-category_view', $role->permissions ?? []))
    <div class="container mt-4">
        <h1>Trang danh mục sản phẩm</h1>

        {{-- Bộ lọc & Tìm kiếm --}}
        <div class="card mb-3">
            <div class="card-header">Bộ lọc và Tìm kiếm</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        @include('admin.components.filter-status', ['filterStatus' => $filterStatus])
                    </div>
                    <div class="col-6">
                        @include('admin.components.search', ['keyword' => $keyword])
                    </div>
                </div>
            </div>
        </div>

        {{-- Danh sách danh mục --}}
        <div class="card mb-3">
            <div class="card-header">Danh sách danh mục</div>
            <div class="card-body">
                <div class="row mb-3">
                    @if(in_array('products-category_create', $role->permissions))
                        <div class="col-4">
                            <a href="/{{ $prefixAdmin }}/categories/create" class="btn btn-outline-success">+ Thêm mới</a>
                        </div>
                    @endif 
                    
                </div>

                <table class="table table-hover table-sm">
        <thead>
            <tr>
                <th>STT</th>
                <th>Hình ảnh</th>
                <th>Tiêu đề</th>
                <th>Danh mục cha</th>
                <th>Trạng thái</th>
                <th>Slug</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @php $stt = 1; @endphp
            @foreach($records as $category)
                <tr>
                    <td>{{ $stt++ }}</td>
                    <td>
                        @if($category->thumbnail)
                            <img src="{{ $category->thumbnail }}" style="width:100px; height:100px; object-fit:cover;">
                        @else
                            <span class="text-muted">Chưa có</span>
                        @endif
                    </td>
                    <td><strong>{{ $category->title }}</strong></td>
                    <td>{{ $category->parent ? $category->parent->title : 'Không có' }}</td>
                    <td>
                        @if($category->status == 'active')
                            <span class="badge bg-success">Hoạt động</span>
                        @else
                            <span class="badge bg-secondary">Dừng hoạt động</span>
                        @endif
                    </td>
                    <td>{{ $category->slug }}</td>
                    <td>
                        <a href="/{{ $prefixAdmin }}/categories/detail/{{ $category->id }}" class="btn btn-secondary btn-sm">Chi tiết</a>
                        @if(in_array('products-category_edit', $role->permissions))
                            <a href="/{{ $prefixAdmin }}/categories/edit/{{ $category->id }}" class="btn btn-warning btn-sm">Sửa</a>
                        @endif
                        @if(in_array('products-category_delete', $role->permissions))
                            <form action="/{{ $prefixAdmin }}/categories/delete/{{ $category->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Xóa</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            @if(count($records) == 0)
                <tr>
                    <td colspan="7" class="text-center text-muted">Chưa có danh mục nào</td>
                </tr>
            @endif
        </tbody>
    </table>


                {{-- Pagination --}}
                @include('admin.components.pagination', ['pagination' => $pagination ?? null])
            </div>
        </div>
        <form action="" method="POST" id="formChangeStatus" data-path="/{{ $prefixAdmin}}/products/change-status">
            @csrf
            <input type="hidden" name="_method" value="PATCH">
        </form>
        <form action="" method="POST" id="formDeleteItem" data-path="/{{ $prefixAdmin}}/products/delete">
            @csrf
        <input type="hidden" name="_method" value="DELETE"></form>
    </div>
    <script src="/admin/js/category.js"></script>
@else
    <div class="alert alert-warning">
        Bạn không có quyền xem danh sách sản phẩm.
    </div>
@endif
@endsection
