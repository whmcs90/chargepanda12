@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('pagination.Pagination Navigation') }}" class="flex items-center gap-2">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                <span class="flex items-center justify-center w-10 h-10 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-400 bg-white dark:bg-surface-dark cursor-not-allowed">
                    <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                </span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex items-center justify-center w-10 h-10 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-400 hover:text-primary hover:border-primary transition-colors bg-white dark:bg-surface-dark" aria-label="{{ __('pagination.previous') }}">
                <span class="material-symbols-outlined text-[20px]">chevron_left</span>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span aria-disabled="true">
                    <span class="flex items-center justify-center w-10 h-10 text-gray-400">
                        {{ $element }}
                    </span>
                </span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page">
                            <span class="flex items-center justify-center w-10 h-10 rounded-lg bg-primary text-white font-medium border border-primary">
                                {{ $page }}
                            </span>
                        </span>
                    @else
                        <a href="{{ $url }}" class="flex items-center justify-center w-10 h-10 rounded-lg border border-gray-200 dark:border-gray-700 text-text-main dark:text-white font-medium hover:border-primary hover:text-primary transition-colors bg-white dark:bg-surface-dark" aria-label="{{ __('pagination.Go to page :page', ['page' => $page]) }}">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex items-center justify-center w-10 h-10 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-400 hover:text-primary hover:border-primary transition-colors bg-white dark:bg-surface-dark" aria-label="{{ __('pagination.next') }}">
                <span class="material-symbols-outlined text-[20px]">chevron_right</span>
            </a>
        @else
            <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                <span class="flex items-center justify-center w-10 h-10 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-400 bg-white dark:bg-surface-dark cursor-not-allowed">
                    <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                </span>
            </span>
        @endif
    </nav>
@endif
