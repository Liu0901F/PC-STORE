@if ($paginator->hasPages())
    <style>
        .custom-pagination { display: flex; list-style: none; padding: 0; justify-content: center; gap: 8px; margin: 0; }
        .custom-pagination li { display: inline-block; }
        .custom-pagination a, .custom-pagination span { display: flex; align-items: center; justify-content: center; min-width: 38px; height: 38px; padding: 0 10px; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; color: #475569; text-decoration: none; font-size: 14px; font-weight: 600; transition: all 0.2s; cursor: pointer; }
        .custom-pagination a:hover { border-color: var(--pv-blue); color: var(--pv-blue); background: #f8fafc; }
        .custom-pagination .active span { background: var(--pv-blue); border-color: var(--pv-blue); color: #fff; cursor: default; }
        .custom-pagination .disabled span { background: #f1f5f9; color: #94a3b8; border-color: #e2e8f0; cursor: not-allowed; }
    </style>

    <ul class="custom-pagination">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <li class="disabled"><span><i class="fa-solid fa-chevron-left" style="font-size: 12px;"></i></span></li>
        @else
            <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev"><i class="fa-solid fa-chevron-left" style="font-size: 12px;"></i></a></li>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <li class="disabled"><span>{{ $element }}</span></li>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="active"><span>{{ $page }}</span></li>
                    @else
                        <li><a href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <li><a href="{{ $paginator->nextPageUrl() }}" rel="next"><i class="fa-solid fa-chevron-right" style="font-size: 12px;"></i></a></li>
        @else
            <li class="disabled"><span><i class="fa-solid fa-chevron-right" style="font-size: 12px;"></i></span></li>
        @endif
    </ul>
@endif
