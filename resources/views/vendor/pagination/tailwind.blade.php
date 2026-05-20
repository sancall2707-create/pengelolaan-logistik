@if ($paginator->hasPages())
<nav style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.75rem;">
    <span style="font-size:0.82rem; color:#64748b;">
        Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
    </span>
    <div class="pagination">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span style="opacity:0.4; cursor:not-allowed;">
                <i class="fas fa-chevron-left" style="font-size:0.75rem;"></i>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" title="Sebelumnya">
                <i class="fas fa-chevron-left" style="font-size:0.75rem;"></i>
            </a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span>{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" title="Berikutnya">
                <i class="fas fa-chevron-right" style="font-size:0.75rem;"></i>
            </a>
        @else
            <span style="opacity:0.4; cursor:not-allowed;">
                <i class="fas fa-chevron-right" style="font-size:0.75rem;"></i>
            </span>
        @endif
    </div>
</nav>
@endif
