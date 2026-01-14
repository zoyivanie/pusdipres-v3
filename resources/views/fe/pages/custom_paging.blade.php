@if ($paginator->hasPages())
    <div class="flex items-center space-x-2 flex-wrap gap-y-2">

        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-400 bg-gray-100 rounded-[10px] shadow-sm cursor-not-allowed">
                <span aria-hidden="true">«</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" aria-label="Previous"
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 shadow-sm rounded-[10px] hover:bg-black hover:text-white ajax-pagination-link">
                <span aria-hidden="true">«</span>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-500">
                    {{ $element }}
                </span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page"
                            class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-white bg-black border border-black rounded-[10px] shadow-sm">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                            class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-[10px] shadow-sm hover:bg-black hover:text-white ajax-pagination-link">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" aria-label="Next"
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-[10px] shadow-sm hover:bg-black hover:text-white ajax-pagination-link">
                <span aria-hidden="true">»</span>
            </a>
        @else
            <span
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-400 bg-gray-100 rounded-[10px] shadow-sm cursor-not-allowed">
                <span aria-hidden="true">»</span>
            </span>
        @endif
    </div>
@endif