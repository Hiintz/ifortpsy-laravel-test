@if ($paginator->hasPages())
    <nav class="pagination-nav">
        <div class="pagination-links">
            {{-- Bouton Précédent --}}
            @if ($paginator->onFirstPage())
                <span class="pagination-btn disabled"><</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="pagination-btn" rel="prev"></a>
            @endif

            {{-- Numéros de pages --}}
            @foreach ($elements as $element)
                {{-- "Trois points" Separator --}}
                @if (is_string($element))
                    <span class="pagination-btn disabled">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pagination-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="pagination-btn">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Bouton Suivant --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="pagination-btn" rel="next"></a>
            @else
                <span class="pagination-btn disabled">></span>
            @endif
        </div>

        {{-- Informations sur la pagination --}}
        <div class="pagination-info">
            <small>
                Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }} 
                ({{ $paginator->total() }} résultats au total)
            </small>
        </div>
    </nav>
@endif
