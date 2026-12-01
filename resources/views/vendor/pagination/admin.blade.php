@if ($paginator->hasPages())
    <nav class="flex flex-col items-center justify-between gap-3 text-sm sm:flex-row" aria-label="Navigasi halaman">
        <p class="text-muted">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }} · {{ $paginator->total() }} data
        </p>

        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="rounded-lg border border-line px-3 py-1.5 text-muted/50">‹ Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="rounded-lg border border-line px-3 py-1.5 text-muted transition hover:border-primary/60 hover:text-ink">‹ Sebelumnya</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="rounded-lg border border-line px-3 py-1.5 text-muted transition hover:border-primary/60 hover:text-ink">Berikutnya ›</a>
            @else
                <span class="rounded-lg border border-line px-3 py-1.5 text-muted/50">Berikutnya ›</span>
            @endif
        </div>
    </nav>
@endif
