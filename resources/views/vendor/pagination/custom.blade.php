@if ($paginator->hasPages())
    <div class="pagination-wrapper">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="page-arrow disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                <span aria-hidden="true">&lt;</span>
            </span>
        @else
            <a class="page-arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">
                &lt;
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="page-number disabled" aria-disabled="true">
                    <span class="page-link">{{ $element }}</span>
                </span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-number active" aria-current="page">
                            <span>{{ $page }}</span>
                        </span>
                    @else
                        <a class="page-number" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a class="page-arrow" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">
                &gt;
            </a>
        @else
            <span class="page-arrow disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                <span aria-hidden="true">&gt;</span>
            </span>
        @endif
    </div>
@endif
