@extends('admin.layouts.default')

@section('main')

<h1>Cập nhật thông tin cá nhân</h1>

<form action="/{{ $prefixAdmin }}/my-account/edit" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    {{-- Họ tên --}}
    <div class="form-group">
        <label for="fullname">Họ tên *</label>
        <input 
            type="text" 
            class="form-control" 
            id="fullname" 
            name="fullname" 
            value="{{ old('fullname', $user->fullname) }}" 
            required
        >
    </div>

    {{-- Email --}}
    <div class="form-group">
        <label for="email">Email *</label>
        <input 
            type="email" 
            class="form-control" 
            id="email" 
            name="email" 
            value="{{ old('email', $user->email) }}" 
            required
        >
    </div>

    {{-- Mật khẩu --}}
    <div class="form-group">
        <label for="password">Mật khẩu</label>
        <input 
            type="password" 
            class="form-control" 
            id="password" 
            name="password"
        >
    </div>

    {{-- Số điện thoại --}}
    <div class="form-group">
        <label for="phone">Số điện thoại</label>
        <input 
            type="text" 
            class="form-control" 
            id="phone" 
            name="phone" 
            value="{{ old('phone', $user->phone) }}"
        >
    </div>

    {{-- Avatar --}}
    <div class="form-group upload-image">
        <label for="avatar">Avatar</label>
        <input 
            type="file" 
            class="form-control-file" 
            id="avatar" 
            name="avatar" 
            accept="image/*"
            upload-image-input
        >
        @if($user->avatar)
            <img 
                src="{{ $user->avatar }}" 
                class="image-preview" 
                upload-image-preview
            >
        @endif
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary">
            Cập nhật
        </button>
    </div>
</form>
@endsection
