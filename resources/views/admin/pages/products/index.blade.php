@extends('admin.layouts.default')

@section('main')
@php
    $prefixAdmin = config('system.prefix');
@endphp
@if(in_array('products_view', $role->permissions ?? []))
    <div class="container mt-4">
            <h1>Trang sản phẩm</h1>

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

            {{-- Sắp xếp --}}
            <div class="card mb-3">
                <div class="card-header">Sắp xếp</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            @include('admin.components.sort')
                        </div>
                    </div>
                </div>
            </div>
        
            {{-- Danh sách sản phẩm --}}
                <div class="card mb-3">
                    <div class="card-header">Danh sách sản phẩm</div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-8">
                                @if(in_array('products_edit', $role->permissions))
                                    @include('admin.components.form-change-multi', ['path' => "/{$prefixAdmin}/products/change-multi"])
                                @endif
                            </div>
                            <div class="col-4">
                                @if(in_array('products_create', $role->permissions))
                                    <a href="/{{ $prefixAdmin }}/products/create" class="btn btn-outline-success">+ Thêm mới</a>
                                @endif      
                            </div>
                        </div>

                        <table class="table table-hover table-sm" checkbox-multi>
                            <thead>
                                <tr>
                                    <th><input type="checkbox" name="checkAll"></th>
                                    <th>STT</th>
                                    <th>Hình ảnh</th>
                                    <th>Tiêu đề</th>
                                    <th>Giá</th>
                                    <th>Vị trí</th>
                                    <th>Trạng thái</th>
                                    <th>Người tạo</th>
                                    <th>Người cập nhật</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $index => $item)
                                    <tr>
                                    
                                        <td>
                                            <input type="checkbox" name="id" value="{{ $item->id }}">
                                        </td>
                                        <td>{{ $index+1 }}</td>
                                        {{-- <td>{{ $pagination['limitItems'] * ($pagination['currentPage'] - 1) + ($index + 1) }}</td> --}}
                                        <td>
                                            <img src="{{ $item->thumbnail }}" style="width:200px; height:200px; object-fit:cover;">
                                        </td>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ number_format($item->price, 0, ',', '.') }}₫</td>
                                        <td>
                                            <input type="number" name="position" value="{{ $item->position }}" style="width: 60px" min="1">
                                        </td>
                                        <td>
                                                @if($item->status == 'active')
                                                    <a href="javascript:;" button-change-status data-status="{{ $item->status }}" data-id="{{ $item->id }}" class="btn btn-success button-change-status">Hoạt động</a>
                                                @else
                                                    <a href="javascript:;" button-change-status data-status="{{ $item->status }}" data-id="{{ $item->id }}" class="btn btn-danger button-change-status">Ngừng hoạt động</a>
                                                @endif
                                        </td>
                                        <td>
                                            @if($item->createdBy)
                                                @php
                                                    $creator = \App\Models\Account::find($item->createdBy['account_id']);
                                                @endphp
                                                <p>{{ $creator ? $creator->fullname : '---' }}</p>
                                                <p>{{ \Carbon\Carbon::parse($item->createdBy['createdAt'])->format('d/m/Y H:i:s') }}</p>
                                            @endif
                                        </td>

                                        <td>
                                            @php
                                                $lastUpdated = collect($item->updatedBy)->last();
                                                $updater = $lastUpdated ? \App\Models\Account::find($lastUpdated['account_id']) : null;
                                            @endphp
                                            @if($lastUpdated)
                                                <p>{{ $updater ? $updater->fullname : '---' }}</p>
                                                <p>{{ \Carbon\Carbon::parse($lastUpdated['updatedAt'])->format('d/m/Y H:i:s') }}</p>
                                            @endif
                                        </td>

                                        <td>
                                            <a href="/{{ $prefixAdmin }}/products/detail/{{ $item->id }}" class="btn btn-secondary btn-sm">Chi tiết</a>
                                            @if(in_array('products_edit', $role->permissions))
                                                <a href="/{{ $prefixAdmin }}/products/edit/{{ $item->id }}" class="btn btn-warning btn-sm">Sửa</a>
                                            @endif
                                            @if(in_array('products_delete', $role->permissions))
                                                <button class="btn btn-danger btn-sm ml-1" button-delete data-id="{{ $item->id }} ">Xóa</button>
                                            @endif 
                                        </td>
                                    </tr>
                                @endforeach
                                @if(count($products) == 0)
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">Chưa có sản phẩm nào</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>

                        {{-- Pagination --}}
                        @include('admin.components.pagination', ['pagination' => $pagination])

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
@else
    <div class="alert alert-warning">
        Bạn không có quyền xem danh sách sản phẩm.
    </div>
@endif

<script src="/admin/js/product.js"></script>
@endsection
