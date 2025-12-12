@extends('client.layouts.default')

@section('main')
<div class="container my-3">
    <div class="row">
        <div class="col-12">
            @include('client.components.box-head', ['title' => 'Thông tin tài khoản'])
        </div>
    </div>

    <div class="row mt-4 justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h4 class="text-center mb-4">Thông tin người dùng</h4>

                <dl class="row">
                    <dt class="col-sm-4">Họ và tên:</dt>
                    <dd class="col-sm-8">{{ $user->name }}</dd>

                    <dt class="col-sm-4">Email:</dt>
                    <dd class="col-sm-8">{{ $user->email }}</dd>

                <div class="text-center mt-4">
                    <a href="user/edit" class="btn btn-primary">Chỉnh sửa tài khoản</a>
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary ms-2">Quay lại</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
