@if(isset($items) && $items->count() > 0)
    <ul>
        @foreach($items as $item)
            @if($item->children && $item->children->count() > 0)
                <li class="sub-menu">
                    <a href="{{ $path }}/{{ $item->slug }}">{{ $item->title }}</a>
                    @include('client.components.sub-menu', ['items' => $item->children, 'path' => $path])
                </li>
            @else
                <li>
                    <a href="{{ $path }}/{{ $item->slug }}">{{ $item->title }}</a>
                </li>
            @endif
        @endforeach
    </ul>
@endif