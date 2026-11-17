@if ($paginator->hasPages())
    <nav class="d-flex align-items-center justify-content-between flex-wrap gap-3 w-100" role="navigation" aria-label="Pagination Navigation">
        <!-- Results Counter -->
        <div class="small text-muted fw-semibold">
            {!! __('Showing') !!}
            <span class="text-dark fw-bold">{{ $paginator->firstItem() ?? 0 }}</span>
            {!! __('to') !!}
            <span class="text-dark fw-bold">{{ $paginator->lastItem() ?? 0 }}</span>
            {!! __('of') !!}
            <span class="text-dark fw-bold">{{ $paginator->total() }}</span>
            {!! __('results') !!}
            <span class="ms-1 text-secondary">(Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }})</span>
        </div>

        <!-- Pagination Controls -->
        <div>
            <ul class="pagination pagination-sm mb-0 flex-wrap gap-1">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                        <span class="page-link" aria-hidden="true">
                            <i class="fa-solid fa-chevron-left me-1 small"></i> Previous
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">
                            <i class="fa-solid fa-chevron-left me-1 small"></i> Previous
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements (Page Numbers) --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link">{{ $element }}</span>
                        </li>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link fw-bold">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">
                            Next <i class="fa-solid fa-chevron-right ms-1 small"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                        <span class="page-link" aria-hidden="true">
                            Next <i class="fa-solid fa-chevron-right ms-1 small"></i>
                        </span>
                    </li>
                @endif
            </ul>
        </div>
    </nav>
@endif
