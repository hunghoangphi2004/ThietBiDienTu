<header class="header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-2">
                <div class="inner-logo">
                    <a href="/">
                        <img src="{{ $settingGeneral->logo ?? '' }}" alt="{{ $settingGeneral->websiteName ?? '' }}">
                    </a>
                </div>
            </div>
            <div class="col-7">
                <div class="inner-menu">
                    <ul>
                        <li>
                            <a href="/">Trang chủ</a>
                        </li>
                        <li class="sub-menu">
                            @php $pathProduct = "/products"; @endphp
                            <a href="{{ $pathProduct }}">Sản phẩm</a>
                            @if(isset($layoutProductsCategory) && $layoutProductsCategory->count() > 0)
                                @include('client.components.sub-menu', ['items' => $layoutProductsCategory, 'path' => $pathProduct])
                            @endif
                        </li>
                        <li>
                            <a href="/cart">Giỏ hàng ({{ $miniCart->totalQuantity ?? 0 }})</a>
                        </li>
                        @if(isset($user) && $user)
                            <li>
                                <a href="/user/info">{{ $user->name }}</a>
                            </li>
                            <li>
                                <a href="/user/logout">Đăng xuất</a>
                            </li>
                        @else
                            <li>
                                <a href="/user/login">Đăng nhập</a>
                            </li>
                            <li>
                                <a href="/user/register">Đăng ký</a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="col-3">
                <form action="/search" method="GET">
                    <div class="form-group d-flex mb-0">
                        <input 
                            type="text" 
                            placeholder="Nhập từ khóa..." 
                            class="form-control" 
                            name="keyword" 
                            value="{{ $keyword ?? '' }}"
                        >
                        <button type="submit" class="btn btn-primary">Tìm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</header>