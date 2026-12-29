@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" class="pt-gutter-md flex flex-wrap items-center justify-between gap-gutter-md border-t border-light-outline-variant">
        <span class="font-body text-body-md text-light-on-surface-variant tabular-nums">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </span>

        <div class="flex flex-wrap items-center gap-gutter-xs">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant font-label text-label-md opacity-50">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low font-label text-label-md transition-colors">
                    Sebelumnya
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 font-body text-body-md text-light-on-surface-variant">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="w-9 h-9 rounded inline-flex items-center justify-center bg-light-primary text-light-on-primary font-label text-label-md tabular-nums">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="w-9 h-9 rounded inline-flex items-center justify-center border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low font-label text-label-md tabular-nums transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low font-label text-label-md transition-colors">
                    Berikutnya
                </a>
            @else
                <span aria-disabled="true" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant font-label text-label-md opacity-50">
                    Berikutnya
                </span>
            @endif
        </div>
    </nav>
@endif
