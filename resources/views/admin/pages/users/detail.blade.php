@extends('admin.layouts.default')

@section('main')
@php
    $prefixAdmin = config('system.prefix');
@endphp

<div class="container mt-4">
    <h1>Chi tiết tài khoản</h1>

    @if(!empty($account->fullname))
        <div class="mb-3"><b>Họ và tên:</b> {{ $account->fullname }}</div>
    @endif

    @if(!empty($account->email))
        <div class="mb-3"><b>Email:</b> {{ $account->email }}</div>
    @endif

    @if(!empty($account->phone))
        <div class="mb-3"><b>Điện thoại:</b> {{ $account->phone }}</div>
    @endif

    @if(!empty($account->role))
        <div class="mb-3"><b>Nhóm quyền:</b> {{ $account->role->title }}</div>
    @endif

    @if(!empty($account->status))
        <div class="mb-3">
            <b>Trạng thái:</b>
            @if($account->status === 'active')
                <span class="btn btn-success btn-sm">Hoạt động</span>
            @else
                <span class="btn btn-danger btn-sm">Ngưng hoạt động</span>
            @endif
        </div>
    @endif

    @if(!empty($account->avatar))
        <div class="mb-3">
            <b>Ảnh đại diện:</b><br>
            <img src="{{ $account->avatar }}" style="width:150px; height:150px; object-fit:cover;">
        </div>
    @endif

    @if(!empty($account->created_by_account_id))
        <div class="mb-3">
            <b>Người tạo:</b> {{ optional($account->creator)->fullname ?? 'N/A' }}
            <br>
            <b>Ngày tạo:</b> {{ $account->created_by_created_at->format('d/m/Y H:i:s') }}
        </div>
    @endif

    @php
        $updatedBy = collect($account->updated_by)->last();
    @endphp
    @if($updatedBy)
        <div class="mb-3">
            <b>Người cập nhật cuối:</b> {{ $updatedBy['accountFullName'] ?? 'N/A' }}
            <br>
            <b>Ngày cập nhật:</b> {{ \Carbon\Carbon::parse($updatedBy['updatedAt'])->format('d/m/Y H:i:s') }}
        </div>
    @endif

    <a href="/{{ $prefixAdmin }}/accounts/edit/{{ $account->id }}" class="btn btn-warning btn-sm">Sửa</a>
    <a href="/{{ $prefixAdmin }}/accounts" class="btn btn-secondary btn-sm">Quay lại</a>
</div>
@endsection
