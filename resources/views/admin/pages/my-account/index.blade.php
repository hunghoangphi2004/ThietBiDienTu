@extends('admin.layouts.default')

@section('main')
@php
    $prefixAdmin = config('system.prefix');
@endphp

<h1 class="mb-4">Thông tin cá nhân</h1>

@if($user->avatar)
    <img src="{{ $user->avatar }}" width="150px" class="mb-3">
@else
    <img src="/admin/images/avatar.png" width="150px" class="mb-3">
@endif

@if($user->fullname)
    <p>Họ tên: <b>{{ $user->fullname }}</b></p>
@endif

@if($user->email)
    <p>Email: <b>{{ $user->email }}</b></p>
@endif

@if($user->phone)
    <p>Số điện thoại: <b>{{ $user->phone }}</b></p>
@endif

<p>Trạng thái: <b>{{ $user->status === 'active' ? 'Hoạt động' : 'Dừng hoạt động' }}</b></p>

@if($role->title)
    <p>Quyền: <b>{{ $role->title }}</b></p>
@endif

<a href="/{{ $prefixAdmin }}/my-account/edit" class="btn btn-primary">
    Chỉnh sửa thông tin
</a>
@endsection
