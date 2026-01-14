@if ($paginator->hasPages())
    <ul class="pagination pagination-circle" style="justify-content: center;">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <li class="page-item disabled">
                <a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0" href="#" aria-label="Previous">
                    <span aria-hidden="true">«</span>
                </a>
            </li>
        @else
            <li class="page-item">
                <a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0 ajax-pagination-link" href="{{ $paginator->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">«</span>
                </a>
            </li>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <li class="page-item disabled">
                    <a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0" href="#">{{ $element }}</a>
                </li>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="page-item active">
                            <a style="background-color: #4B4B4D;" class="page-link border-0" href="#">{{ $page }}</a>
                        </li>
                    @else
                        <li class="page-item">
                            <a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0 ajax-pagination-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <li class="page-item">
                <a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0 ajax-pagination-link" href="{{ $paginator->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">»</span>
                </a>
            </li>
        @else
            <li class="page-item disabled">
                <a style="color: #4B4B4D; background-color: transparent;" class="page-link border-0" href="#" aria-label="Next">
                    <span aria-hidden="true">»</span>
                </a>
            </li>
        @endif
    </ul>
@endif