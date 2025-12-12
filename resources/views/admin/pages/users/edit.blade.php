@extends('admin.layouts.default')
@php
    $prefixAdmin = config('system.prefix');
@endphp

@section('main')
<div class="container mt-4">
    <h3 class="mb-4">Chỉnh sửa tài khoản</h3>

    <form action="/{{ $prefixAdmin }}/accounts/edit/{{ $account->id }}" 
          method="POST" 
          enctype="multipart/form-data" 
          class="card p-4 shadow-sm">
        @csrf
        @method('PATCH')

        <div class="row">

            {{-- Fullname --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="fullname" class="form-control" value="{{ $account->fullname }}" required>
            </div>

            {{-- Email --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $account->email }}" required>
            </div>

            {{-- Password --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Mật khẩu (để trống nếu không đổi)</label>
                <input type="password" name="password" class="form-control">
            </div>

            {{-- Phone --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control" value="{{ $account->phone }}">
            </div>

            {{-- Role --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Nhóm quyền</label>
                <select class="form-select" name="role_id" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" {{ $account->role_id == $role->id ? 'selected' : '' }}>
                            {{ $role->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="active" {{ $account->status === 'active' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="inactive" {{ $account->status === 'inactive' ? 'selected' : '' }}>Không hoạt động</option>
                </select>
            </div>

            {{-- Avatar --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Ảnh đại diện</label>
                <input type="file" name="avatar" class="form-control">
                @if(!empty($account->avatar))
                    <img src="{{ $account->avatar }}" style="width:100px; height:100px; object-fit:cover; margin-top:10px;">
                @endif
            </div>

            {{-- Submit --}}
            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-primary px-4">Cập nhật tài khoản</button>
                <a href="/{{ $prefixAdmin }}/accounts" class="btn btn-secondary">Quay lại</a>
            </div>

        </div>
    </form>
</div>
@endsection
