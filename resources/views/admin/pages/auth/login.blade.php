@extends('admin.layouts.auth')
@php
    $prefixAdmin = config('system.prefix');
@endphp

@section('main')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <h1 class="text-center mb-4">Đăng nhập</h1>

                <form action="/{{ $prefixAdmin }}/auth/login" method="POST">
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

                    <div class="form-group text-center mt-4">
                        <button type="submit" class="btn btn-primary w-100">
                            Đăng nhập
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
