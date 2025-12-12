@if ($pagination['totalPage'] > 1)
    <nav>
        <ul class="pagination">

            {{-- Prev --}}
            <li class="page-item {{ $pagination['currentPage'] == 1 ? 'disabled' : '' }}">
                <button 
                    class="page-link"
                    type="button"
                    button-pagination="{{ $pagination['currentPage'] - 1 }}"
                >
                    Prev
                </button>
            </li>

            {{-- Pages --}}
            @for ($i = 1; $i <= $pagination['totalPage']; $i++)
                <li class="page-item {{ $pagination['currentPage'] == $i ? 'active' : '' }}">
                    <button
                        type="button"
                        class="page-link"
                        button-pagination="{{ $i }}"
                    >
                        {{ $i }}
                    </button>
                </li>
            @endfor

            {{-- Next --}}
            <li class="page-item {{ $pagination['currentPage'] == $pagination['totalPage'] ? 'disabled' : '' }}">
                <button 
                    class="page-link"
                    type="button"
                    button-pagination="{{ $pagination['currentPage'] + 1 }}"
                >
                    Next
                </button>
            </li>

        </ul>
    </nav>
@endif
