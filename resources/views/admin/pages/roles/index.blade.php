@extends('admin.layouts.default')

@section('main')
@php
    $prefixAdmin = config('system.prefix');
@endphp
@if(in_array('roles_view', $role->permissions ?? []))

    <h1 class="mb-4">Nhóm quyền</h1>

    <div class="card mb-3">
        <div class="card-header">Danh sách</div>

        <div class="card-body">
            <div class="row mb-3">
                <div class="col-8"></div>
                <div class="col-4 text-right">
                    @if(in_array('roles_create', $role->permissions ?? []))
                        <a href="/{{ $prefixAdmin }}/roles/create" class="btn btn-outline-success">
                            + Thêm mới
                        </a>
                    @endif
                </div>
            </div>

            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Nhóm quyền</th>
                        <th>Mô tả ngắn</th>
                        <th>Hành động</th>
                    </tr>
                </thead>

                <tbody>
                    @if($records->count() > 0)
                        @foreach($records as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->title }}</td>
                                <td>{{ $item->description }}</td>
                                <td>
                                    @if(in_array('roles_edit', $role->permissions ?? []))
                                        <a href="/{{ $prefixAdmin }}/roles/edit/{{ $item->id }}" class="btn btn-warning btn-sm ml-1">
                                            Sửa
                                        </a>
                                    @endif

                                    @if(in_array('roles_delete', $role->permissions ?? []))
                                        <button class="btn btn-danger btn-sm ml-1" button-delete data-id="{{ $item->id }} ">Xóa</button>
                                    @endif 
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center">
                                Chưa có nhóm quyền nào được tạo.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>

        </div>
        <form action="" method="POST" id="formDeleteItem" data-path="/{{ $prefixAdmin}}/roles/delete">
            @csrf
        <input type="hidden" name="_method" value="DELETE"></form>
    </div>

@else
    <div class="alert alert-warning">
        Bạn không có quyền xem danh sách nhóm quyền.
    </div>
@endif
{{-- <script src="/admin/js/product.js"></script> --}}
@endsection
