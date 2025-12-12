@extends('admin.layouts.default')
@php
    $prefixAdmin = config('system.prefix');
@endphp
@section('main')
    @if(in_array('orders_view', $role->permissions ?? []))
        <h1 class="mb-4">Danh sách đơn hàng</h1>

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

        <div class="card mb-3">
            <div class="card-header">Danh sách</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-8"></div>
                    <div class="col-4 text-right"></div>
                </div>
            </div>
        </div>

        <table class="table table-hover table-sm" checkbox-multi>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Họ tên</th>
                    <th>Số điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Người cập nhật</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $index => $item)
                    <tr>
                        <td>{{ $index + 1 + ($pagination['skip'] ?? 0) }}</td>
                        <td>{{ $item->fullname }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>{{ $item->address }}</td>
                        <td>
                            @if(in_array('orders_edit', $role->permissions ?? []))
                                @if($item->status == 'paid')
                                    <a href="javascript:;" 
                                       class="btn btn-success" 
                                       data-status="{{ $item->status }}" 
                                       data-id="{{ $item->id }}" 
                                       button-change-status>
                                        Đã thanh toán
                                    </a>
                                @else
                                    <a href="javascript:;" 
                                       class="btn btn-danger" 
                                       data-status="{{ $item->status }}" 
                                       data-id="{{ $item->id }}" 
                                       button-change-status>
                                        Chưa thanh toán
                                    </a>
                                @endif
                            @endif
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i:s') }}
                        </td>
                        <td>
                            @if(!empty($item->updatedBy))
                                @php
                                    $updatedByArray = $item->updatedBy ?? [];
                                    $updatedBy = collect($updatedByArray)->last();
                                @endphp

                                @if($updatedBy)
                                    <p>{{ $item->accountFullName ?? 'N/A' }}</p>
                                    <p>
                                        {{ isset($updatedBy['updatedAt']) ? \Carbon\Carbon::parse($updatedBy['updatedAt'])->format('d/m/Y H:i:s') : '' }}
                                    </p>
                                @endif
                            @endif
                        </td>
                        <td>
                            <a href="{{ url(config('system.prefix') . '/orders/detail/' . $item->id) }}" 
                               class="btn btn-secondary btn-sm">
                                Chi tiết
                            </a>
                            @if(in_array('orders_delete', $role->permissions ?? []))
                                <button class="btn btn-danger btn-sm ml-1" 
                                        data-id="{{ $item->id }}" 
                                        button-delete>
                                    Xóa
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @include('admin.components.pagination', ['pagination' => $pagination])

        <form action="" 
              method="POST" 
              id="formChangeStatus" 
              data-path="{{ url(config('system.prefix') . '/orders/change-status') }}">
            @csrf
        </form>

        <form action="" 
              method="POST" 
              id="formDeleteItem" 
              data-path="{{ url(config('system.prefix') . '/orders/delete') }}">
            @csrf
            @method('DELETE')
        </form>

        <script src="/admin/js/order.js"></script>
    @else
        <div class="alert alert-danger">
            Bạn không có quyền truy cập trang này.
        </div>
    @endif
@endsection