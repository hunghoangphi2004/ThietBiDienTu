@foreach ($items as $item)
    <option value="{{ $item->id }}"
        @if ($item->id == $parent_id) selected @endif
    >
        {{ str_repeat('-- ', $level) . $item->title }}
    </option>

    @if (!empty($item->children))
        @include('admin.components.select-tree', [
            'items' => $item->children,
            'level' => $level + 1,
            'parent_id' => $parent_id
        ])
    @endif
@endforeach
