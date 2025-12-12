@extends('admin.layouts.default')

@section('main')
@php
    $prefixAdmin = config('system.prefix');
@endphp

@if(in_array('accounts_view', $role->permissions ?? []))
    <div class="container mt-4">
        <h1>Danh sách tài khoản</h1>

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
            <div class="card-header">Danh sách tài khoản</div>

            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-8">

                    </div>
                    @if(in_array('products-category_create', $role->permissions))
                        <div class="col-4 text-end">
                        
                        <a href="/{{ $prefixAdmin }}/accounts/create" class="btn btn-outline-success">
                            + Thêm mới
                        </a>
                    </div>
                    @endif 
                </div>

                <table class="table table-hover table-sm" checkbox-multi>
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Hình ảnh</th>
                            <th>Họ tên</th>
                            <th>Phân quyền</th>
                            <th>Email</th>
                            <th>Trạng thái</th>
                            <th>Người tạo</th>
                            <th>Người cập nhật</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($accounts as $index => $item)
                            <tr>
    {{-- 
                                <td>
                                    <input type="checkbox" name="id" value="{{ $item->id }}">
                                </td> --}}

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <img src="{{ $item->avatar }}"
                                        style="width:120px; height:120px; object-fit:cover;">
                                </td>

                                <td>{{ $item->fullname }}</td>

                                <td>{{ $item->role->title ?? 'Không có' }}</td>

                                <td>{{ $item->email }}</td>

                                <td>
                                    @if($item->status == 'active')
                                        <a href="javascript:;" 
                                        button-change-status 
                                        data-status="{{ $item->status }}" 
                                        data-id="{{ $item->id }}"
                                        class="btn btn-success btn-sm">
                                            Hoạt động
                                        </a>
                                    @else
                                        <a href="javascript:;" 
                                        button-change-status 
                                        data-status="{{ $item->status }}" 
                                        data-id="{{ $item->id }}"
                                        class="btn btn-danger btn-sm">
                                            Ngừng hoạt động
                                        </a>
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
                                    <a href="/{{ $prefixAdmin }}/accounts/detail/{{ $item->id }}" 
                                    class="btn btn-secondary btn-sm">
                                        Chi tiết
                                    </a>

                                    @if(in_array('accounts_edit', $role->permissions))
                                        <a href="/{{ $prefixAdmin }}/accounts/edit/{{ $item->id }}" 
                                            class="btn btn-warning btn-sm">
                                                Sửa
                                        </a>
                                    @endif
                                    
                                    @if(in_array('accounts_edit', $role->permissions))
                                       <button class="btn btn-danger btn-sm ml-1" 
                                            button-delete 
                                            data-id="{{ $item->id }}">
                                        Xóa
                                    </button>
                                    @endif 
                                </td>
                            </tr>
                        @endforeach

                        @if(count($accounts) == 0)
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    Chưa có tài khoản nào
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                @include('admin.components.pagination', ['pagination' => $pagination])

            </div>
        </div>

        <form action="" method="POST" id="formChangeStatus"
            data-path="/{{ $prefixAdmin }}/accounts/change-status">
            @csrf
            <input type="hidden" name="_method" value="PATCH">
        </form>

        <form action="" method="POST" id="formDeleteItem"
            data-path="/{{ $prefixAdmin }}/accounts/delete">
            @csrf
            <input type="hidden" name="_method" value="DELETE">
        </form>
    </div>
@else
    <div class="alert alert-warning">
        Bạn không có quyền xem danh sách tài khoản.
    </div>
@endif

<script src="/admin/js/account.js"></script>
@endsection
