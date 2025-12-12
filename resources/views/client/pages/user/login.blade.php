@extends('client.layouts.default')

@section('main')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-8">
            <h1 class="text-center">Đăng nhập tài khoản</h1>

            <!-- Hiển thị lỗi validation -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/user/login" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        class="form-control" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-group mb-3">
                    <label for="password">Mật khẩu</label>
                    <input 
                        type="password" 
                        class="form-control" 
                        id="password" 
                        name="password" 
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary mt-3 w-100">Đăng nhập</button>

                <div class="mt-2 text-center">
                    <a href="/user/password/forgot">Quên mật khẩu?</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
