@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="divingems-pagination-nav">
        <style>
            .divingems-pagination-nav {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding: 16px 4px 8px;
                font-family: inherit;
            }
            .divingems-page-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                height: 36px;
                padding: 0 16px;
                font-size: 0.82rem;
                font-weight: 600;
                border-radius: 4px;
                text-decoration: none;
                transition: all 0.2s ease;
                box-sizing: border-box;
                background: #FFFFFF;
                color: #141414;
                border: 1px solid #D4AF37;
                box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            }
            .divingems-page-btn:hover:not(.disabled) {
                background: #141414;
                color: #D4AF37;
                border-color: #141414;
                transform: translateY(-1px);
            }
            .divingems-page-btn.disabled {
                background: #F5F3EF;
                color: #A8A29E;
                border-color: #E7E5E4;
                cursor: not-allowed;
                opacity: 0.75;
            }
        </style>

        <div style="display: flex; gap: 8px;">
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
