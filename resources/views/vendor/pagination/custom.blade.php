@if ($paginator->hasPages())
    <nav style="display:flex; gap:4px; align-items:center;" role="navigation">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span style="padding:6px 12px; border:1px solid #e5e7eb; border-radius:6px; color:#9ca3af; font-size:14px;">«</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" style="padding:6px 12px; border:1px solid #e5e7eb; border-radius:6px; font-size:14px; text-decoration:none; color:#374151; background:#fff;"
               onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='#fff'">«</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span style="padding:6px 12px; font-size:14px; color:#9ca3af;">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span style="padding:6px 12px; border:1px solid #2563eb; border-radius:6px; background:#2563eb; color:white; font-weight:600; font-size:14px;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding:6px 12px; border:1px solid #e5e7eb; border-radius:6px; font-size:14px; text-decoration:none; color:#374151; background:#fff;"
                           onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='#fff'">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" style="padding:6px 12px; border:1px solid #e5e7eb; border-radius:6px; font-size:14px; text-decoration:none; color:#374151; background:#fff;"
               onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='#fff'">»</a>
        @else
            <span style="padding:6px 12px; border:1px solid #e5e7eb; border-radius:6px; color:#9ca3af; font-size:14px;">»</span>
        @endif
    </nav>
@endif
