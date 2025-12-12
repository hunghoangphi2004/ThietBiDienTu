<div class="row">
    @foreach($products as $item)
        @include('client.components.product-item', ['item' => $item])
    @endforeach
</div>
