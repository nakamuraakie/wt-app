@if ($paginator->hasPages())
<nav class="pagination-wrapper">

    {{-- 前ページ ＜ --}}
    @if ($paginator->onFirstPage())
        <span class="pagination-prev disabled">&lt;</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="pagination-prev">&lt;</a>
    @endif

    {{-- ページ番号 1 2 3 --}}
    @foreach ($elements as $element)
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="pagination-page active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="pagination-page">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- 次ページ ＞ --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="pagination-next">&gt;</a>
    @else
        <span class="pagination-next disabled">&gt;</span>
    @endif

</nav>
@endif
