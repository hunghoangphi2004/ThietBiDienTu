@extends('client.layouts.default')

@section('main')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-8">
            <h1 class="text-center">Đổi mật khẩu mới</h1>
            <form action="/user/password/reset" method="POST">
                @csrf

                <div class="form-group">
                    <label for="password">Mật khẩu mới</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        required
                    >
                </div>

                <div class="form-group mt-3">
                    <label for="confirmPassword">Xác nhận mật khẩu</label>
                    <input
                        type="password"
                        class="form-control"
                        id="confirmPassword"
                        name="confirmPassword"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-block mt-3 w-100">
                    Đổi mật khẩu
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
