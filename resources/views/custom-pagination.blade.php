@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="pagination-wrapper">
        <div class="pagination-container">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="pagination-link pagination-link-disabled">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    <span class="sr-only">{{ __('Previous') }}</span>
                </span>
            @else
                <button wire:click="previousPage" wire:loading.attr="disabled" rel="prev"
                    class="pagination-link pagination-link-prev">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                    <span class="sr-only">{{ __('Previous') }}</span>
                </button>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="pagination-dots">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pagination-link pagination-link-active"
                                aria-current="page">{{ $page }}</span>
                        @else
                            <button wire:click="gotoPage({{ $page }})"
                                class="pagination-link">{{ $page }}</button>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <button wire:click="nextPage" wire:loading.attr="disabled" rel="next"
                    class="pagination-link pagination-link-next">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="sr-only">{{ __('Next') }}</span>
                </button>
            @else
                <span class="pagination-link pagination-link-disabled">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="sr-only">{{ __('Next') }}</span>
                </span>
            @endif
        </div>

        {{-- Pagination Info --}}
        <div class="pagination-info">
            <span>
                {{ __('Showing') }}
                <span class="font-semibold">{{ $paginator->firstItem() }}</span>
                {{ __('to') }}
                <span class="font-semibold">{{ $paginator->lastItem() }}</span>
                {{ __('of') }}
                <span class="font-semibold">{{ $paginator->total() }}</span>
                {{ __('results') }}
            </span>
        </div>
    </nav>

    <style>
        .pagination-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .pagination-container {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            background: white;
            padding: 0.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
        }

        .pagination-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            height: 2.5rem;
            padding: 0 0.75rem;
            border: none;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            background: transparent;
            color: #6b7280;
        }

        .pagination-link:hover:not(.pagination-link-disabled):not(.pagination-link-active) {
            background: #f3f4f6;
            color: #2f4d65;
        }

        .pagination-link-active {
            background: #2f4d65;
            color: white;
            font-weight: 600;
        }

        .pagination-link-disabled {
            color: #d1d5db;
            cursor: not-allowed;
        }

        .pagination-link-prev,
        .pagination-link-next {
            padding: 0;
        }

        .pagination-link svg {
            width: 1.25rem;
            height: 1.25rem;
        }

        .pagination-dots {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            height: 2.5rem;
            color: #6b7280;
            font-weight: 500;
        }

        .pagination-info {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .pagination-info .font-semibold {
            font-weight: 600;
            color: #2f4d65;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        @media (max-width: 640px) {
            .pagination-container {
                padding: 0.25rem;
                gap: 0.125rem;
            }

            .pagination-link {
                min-width: 2.25rem;
                height: 2.25rem;
                padding: 0 0.5rem;
                font-size: 0.8rem;
            }

            .pagination-info {
                font-size: 0.8rem;
                text-align: center;
            }
        }
    </style>
@endif
