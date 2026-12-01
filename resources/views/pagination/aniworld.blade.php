@if ($paginator->hasPages())
    @php
        $base = 'flex h-10 min-w-10 items-center justify-center rounded-lg border px-3 text-sm transition';
    @endphp

    <nav role="navigation" aria-label="Pagination" class="flex flex-wrap items-center justify-center gap-2">

        {{-- Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span class="{{ $base }} cursor-not-allowed border-line text-muted/40">←</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"
               class="{{ $base }} border-line text-muted hover:border-primary/60 hover:text-ink">←</a>
        @endif

        {{-- Nomor halaman --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-1 text-muted">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page"
                              class="{{ $base }} border-primary bg-primary/20 font-semibold text-ink">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                           class="{{ $base }} border-line text-muted hover:border-primary/60 hover:text-ink">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Berikutnya --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"
               class="{{ $base }} border-line text-muted hover:border-primary/60 hover:text-ink">→</a>
        @else
            <span class="{{ $base }} cursor-not-allowed border-line text-muted/40">→</span>
        @endif
    </nav>
@endif