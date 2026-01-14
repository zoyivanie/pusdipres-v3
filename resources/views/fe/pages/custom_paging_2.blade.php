@if ($paginator->hasPages())
    {{-- Container menggunakan flex untuk penataan horizontal, space-x-2 untuk jarak antar tombol --}}
    <div class="flex items-center space-x-2 flex-wrap gap-y-2">

        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            {{-- Tombol Previous (Disabled) --}}
            <span
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-400 bg-gray-100 rounded-full shadow-sm cursor-not-allowed">
                <span aria-hidden="true">«</span>
            </span>
        @else
            {{-- Tombol Previous (Active) --}}
            <a href="{{ $paginator->appends(request()->query())->previousPageUrl() }}" aria-label="Previous"
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-full shadow-sm hover:bg-black hover:text-white">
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
                        {{-- Halaman Aktif --}}
                        <span aria-current="page"
                            class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-white bg-black border border-black rounded-full shadow-sm">
                            {{ $page }}
                        </span>
                    @else
                        {{-- Tautan Halaman Lain --}}
                        <a class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-full shadow-sm hover:bg-black hover:text-white ajax-pagination-link"
                            href="{{ secure_url($paginator->appends(request()->query())->url($page)) }}">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            {{-- Tombol Next (Active) --}}
            <a class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-full shadow-sm hover:bg-black hover:text-white ajax-pagination-link"
                href="{{ secure_url($paginator->appends(request()->query())->nextPageUrl()) }}" aria-label="Next">
                <span aria-hidden="true">»</span>
            </a>
        @else
            {{-- Tombol Next (Disabled) --}}
            <span
                class="inline-flex items-center justify-center w-9 h-9 text-sm font-medium text-gray-400 bg-gray-100 rounded-full shadow-sm cursor-not-allowed">
                <span aria-hidden="true">»</span>
            </span>
        @endif
    </div>
@endif
