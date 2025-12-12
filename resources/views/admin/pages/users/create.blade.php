@extends('admin.layouts.default')
@php
    $prefixAdmin = config('system.prefix');
@endphp

@section('main')
<div class="container mt-4">
    <h3 class="mb-4">Thêm tài khoản</h3>

    <form action="/{{ $prefixAdmin }}/accounts/create" 
          method="POST" 
          enctype="multipart/form-data" 
          class="card p-4 shadow-sm">
        @csrf

        <div class="row">

            {{-- Fullname --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>

            {{-- Email --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            {{-- Password --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            {{-- Phone --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control">
            </div>

            {{-- Role --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Nhóm quyền</label>
                <select class="form-select" name="role_id" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->title }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="active">Hoạt động</option>
                    <option value="inactive">Không hoạt động</option>
                </select>
            </div>

            {{-- Avatar --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Ảnh đại diện</label>
                <input type="file" name="avatar" class="form-control">
            </div>

            {{-- Submit --}}
            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-primary px-4">Tạo tài khoản</button>
                <a href="/{{ $prefixAdmin }}/accounts" class="btn btn-secondary">Quay lại</a>
            </div>

        </div>
    </form>
</div>
@endsection
