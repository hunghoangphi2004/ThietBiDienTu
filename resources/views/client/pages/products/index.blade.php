@extends('client.layouts.default')

@section('main')
    <div class="container my-3">
        <div class="row">
            <div class="col-12">
                @include('client.components.box-head', ['title' => $title])
            </div>
        </div>

        @include('client.components.product-grid', ['products' => $products])
    </div>
@endsection