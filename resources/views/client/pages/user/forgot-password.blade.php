@extends('client.layouts.default')

@section('main')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-8">
            <h1 class="text-center">Lấy lại mật khẩu</h1>

            <form action="/user/password/forgot" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary mt-3 w-100">
                    Gửi gmail xác nhận
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
