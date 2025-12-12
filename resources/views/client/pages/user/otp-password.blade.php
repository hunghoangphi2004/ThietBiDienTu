@extends('client.layouts.default')

@section('main')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-8">
            <h1 class="text-center">Nhập mã OTP xác thực</h1>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form action="/user/password/otp" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        required
                        value="{{ old('email', $email ?? '') }}"
                        readonly
                    >
                </div>

                <div class="form-group mt-3">
                    <label for="otp">Mã OTP</label>
                    <input
                        type="text"
                        class="form-control"
                        id="otp"
                        name="otp"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary mt-3 w-100">
                    Xác nhận
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
