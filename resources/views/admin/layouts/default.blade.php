<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Trang quản trị' }}</title>

    {{-- Bootstrap CSS --}}
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
        crossorigin="anonymous"
    >

    {{-- Custom admin CSS --}}
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
</head>

<body>
    {{-- Hiển thị thông báo --}}
    {{-- @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif --}}

    {{-- Nếu có quyền truy cập --}}
        {{-- Header --}}
        
        @include('admin.partials.header')

        <div class="body d-flex">
            {{-- Sider --}}
            @include('admin.partials.sider')

            {{-- Main content --}}
            <div class="main flex-grow-1">
                @include('admin.components.alert')
                @yield('main')
            </div>
        </div>

    {{-- Bootstrap JS --}}
    <script 
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous">
    </script>

    {{-- Custom Admin Scripts --}}
    <script src="{{ asset('admin/js/script.js') }}"></script>

    {{-- TinyMCE --}}
    {{-- <script 
        src="https://cdn.tiny.cloud/1/l04uw3vvzwfe3oii4hdd78w8kjntnv5l99ohi3s4ye14ia2b/tinymce/8/tinymce.min.js"
        referrerpolicy="origin"
        crossorigin="anonymous">
    </script>
    <script src="{{ asset('js/tinymce-config.js') }}"></script> --}}
</body>
</html>
