@extends('admin.layouts.default')

@php
    $prefixAdmin = config('system.prefix');
@endphp

@section('main')

@if(in_array('roles_permissions', $role->permissions ?? []))
    <h1 class="mb-4">Phân quyền</h1>

    @if(count($records) > 0)
        <div data-records='{{ json_encode($records) }}'></div>
        
        
        <button class="btn btn-success" type="button" button-submit>
            Cập nhật
        </button>

        <table class="table table-hover table-sm" table-permissions>
            <thead>
                <tr>
                    <th>Tính năng</th>
                    @foreach($records as $item)
                        <th class="text-center">{{ $item->title }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                {{-- ID row (hidden) --}}
                <tr data-name="id" class="d-none">
                    <td></td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="text" value="{{ $item->id }}">
                        </td>
                    @endforeach
                </tr>

                {{-- Danh mục sản phẩm --}}
                <tr>
                    <td colspan="{{ count($records) + 1 }}">
                        <b>Danh mục sản phẩm</b>
                    </td>
                </tr>
                <tr data-name="products-category_view">
                    <td>Xem</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="products-category_create">
                    <td>Thêm mới</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="products-category_edit">
                    <td>Chỉnh sửa</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="products-category_delete">
                    <td>Xoá</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>

                {{-- Sản phẩm --}}
                <tr>
                    <td colspan="{{ count($records) + 1 }}">
                        <b>Sản phẩm</b>
                    </td>
                </tr>
                <tr data-name="products_view">
                    <td>Xem</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="products_create">
                    <td>Thêm mới</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="products_edit">
                    <td>Chỉnh sửa</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="products_delete">
                    <td>Xoá</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>

                {{-- Nhóm quyền --}}
                <tr>
                    <td colspan="{{ count($records) + 1 }}">
                        <b>Nhóm quyền</b>
                    </td>
                </tr>
                <tr data-name="roles_view">
                    <td>Xem</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="roles_create">
                    <td>Thêm mới</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="roles_edit">
                    <td>Chỉnh sửa</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="roles_delete">
                    <td>Xoá</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="roles_permissions">
                    <td>Phân quyền</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>

                {{-- Tài khoản --}}
                <tr>
                    <td colspan="{{ count($records) + 1 }}">
                        <b>Tài khoản</b>
                    </td>
                </tr>
                <tr data-name="accounts_view">
                    <td>Xem</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="accounts_create">
                    <td>Thêm mới</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="accounts_edit">
                    <td>Chỉnh sửa</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="accounts_delete">
                    <td>Xoá</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>

                {{-- người dùng --}}
                <tr>
                    <td colspan="{{ count($records) + 1 }}">
                        <b>Tài khoản</b>
                    </td>
                </tr>
                <tr data-name="users_view">
                    <td>Xem</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="users_create">
                    <td>Thêm mới</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="users_edit">
                    <td>Chỉnh sửa</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="users_delete">
                    <td>Xoá</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>

                {{-- đơn hàng --}}
                <tr>
                    <td colspan="{{ count($records) + 1 }}">
                        <b>Đơn hàng</b>
                    </td>
                </tr>
                <tr data-name="orders_view">
                    <td>Xem</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>

                <tr data-name="orders_edit">
                    <td>Chỉnh sửa</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
                <tr data-name="orders_delete">
                    <td>Xoá</td>
                    @foreach($records as $item)
                        <td class="text-center">
                            <input type="checkbox">
                        </td>
                    @endforeach
                </tr>
            </tbody>
        </table>

        {{-- Hidden form --}}
        <form id="form-change-permissions" 
              method="POST" 
              action="/{{ $prefixAdmin }}/roles/permissions" 
              class="d-none">
            @csrf
            @method('PATCH')
            <input type="text" class="form-control" name="permissions">
        </form>
    @endif
@else
    <div class="alert alert-warning">
        Bạn không có quyền phân quyền.
    </div>
@endif

    <script src="/admin/js/role.js"></script>
@endsection