@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="divingems-pagination-nav">
        <style>
            .divingems-pagination-nav {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding: 16px 4px 8px;
                font-family: inherit;
            }
            .divingems-pagination-info {
                font-size: 0.85rem;
                color: #78716C;
                margin: 0;
                display: flex;
                align-items: center;
                gap: 4px;
            }
            .divingems-pagination-info strong {
                color: #141414;
                font-weight: 600;
            }
            .divingems-pagination-controls {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                flex-wrap: wrap;
            }
            .divingems-page-btn,
            .divingems-page-num,
            .divingems-page-ellipsis {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 36px;
                height: 36px;
                padding: 0 12px;
                font-size: 0.82rem;
                font-weight: 500;
                border-radius: 4px;
                text-decoration: none;
                transition: all 0.2s ease;
                box-sizing: border-box;
                line-height: 1;
                user-select: none;
            }
            /* Prev / Next Buttons */
            .divingems-page-btn {
                background: #FFFFFF;
                color: #141414;
                border: 1px solid #D4AF37;
                font-weight: 600;
                letter-spacing: 0.02em;
                box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            }
            .divingems-page-btn:hover:not(.disabled) {
                background: #141414;
                color: #D4AF37;
                border-color: #141414;
                transform: translateY(-1px);
                box-shadow: 0 3px 8px rgba(20,20,20,0.15);
            }
            .divingems-page-btn.disabled {
                background: #F5F3EF;
                color: #A8A29E;
                border-color: #E7E5E4;
                cursor: not-allowed;
                opacity: 0.75;
                box-shadow: none;
            }
            /* Page Numbers */
            .divingems-page-num {
                min-width: 36px;
                padding: 0 10px;
                background: #FFFFFF;
                color: #44403C;
                border: 1px solid #EAE0CE;
            }
            .divingems-page-num:hover:not(.active) {
                border-color: #D4AF37;
                color: #141414;
                background: #FAF7F2;
            }
            .divingems-page-num.active {
                background: #141414;
                color: #D4AF37;
                border-color: #141414;
                font-weight: 700;
                box-shadow: 0 2px 6px rgba(20,20,20,0.2);
            }
            .divingems-page-ellipsis {
                min-width: 28px;
                padding: 0 6px;
                color: #A8A29E;
                border: none;
                background: transparent;
                cursor: default;
            }
            @media (max-width: 640px) {
                .divingems-pagination-nav {
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    text-align: center;
                }
            }
        </style>

        {{-- Left: Showing X to Y of Z results --}}
        <div class="divingems-pagination-info">
            <span>Showing</span>
            @if ($paginator->firstItem())
                <strong>{{ $paginator->firstItem() }}</strong>
                <span>to</span>
                <strong>{{ $paginator->lastItem() }}</strong>
            @else
                <strong>{{ $paginator->count() }}</strong>
            @endif
            <span>of</span>
            <strong>{{ $paginator->total() }}</strong>
            <span>results</span>
        </div>

        {{-- Right: Navigation controls --}}
        <div class="divingems-pagination-controls">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="divingems-page-btn disabled" aria-disabled="true">
                    « Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="divingems-page-btn" aria-label="Previous Page">
                    « Previous
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="divingems-page-ellipsis" aria-disabled="true">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="divingems-page-num active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="divingems-page-num" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="divingems-page-btn" aria-label="Next Page">
                    Next »
                </a>
            @else
                <span class="divingems-page-btn disabled" aria-disabled="true">
                    Next »
                </span>
            @endif
        </div>
    </nav>
@endif
