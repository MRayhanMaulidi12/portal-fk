@if ($paginator->total() > 0)
    <div class="pt-gutter-lg border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
        <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $itemLabel }}
        </p>

        @if ($paginator->hasPages())
            @php
                $start = max(1, $paginator->currentPage() - 2);
                $end = min($paginator->lastPage(), $paginator->currentPage() + 2);
            @endphp
            <nav aria-label="Paginasi {{ $itemLabel }}" class="flex flex-wrap items-center gap-gutter-xs">
                @if ($paginator->onFirstPage())
                    <span class="inline-flex items-center gap-gutter-xs px-3 py-2 rounded border border-light-outline-variant font-label text-label-md text-light-on-surface-variant opacity-60 cursor-not-allowed" aria-disabled="true">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                        <span>Sebelumnya</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-gutter-xs px-3 py-2 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low font-label text-label-md">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                        <span>Sebelumnya</span>
                    </a>
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    @if ($page === $paginator->currentPage())
                        <span aria-current="page" class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-primary text-light-on-primary font-label text-label-md tabular-nums">{{ $page }}</span>
                    @else
                        <a href="{{ $paginator->url($page) }}" class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container-low font-label text-label-md tabular-nums">{{ $page }}</a>
                    @endif
                @endfor

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-gutter-xs px-3 py-2 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low font-label text-label-md">
                        <span>Berikutnya</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                    </a>
                @else
                    <span class="inline-flex items-center gap-gutter-xs px-3 py-2 rounded border border-light-outline-variant font-label text-label-md text-light-on-surface-variant opacity-60 cursor-not-allowed" aria-disabled="true">
                        <span>Berikutnya</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                    </span>
                @endif
            </nav>
        @endif
    </div>
@endif
