@if ($paginator->hasPages())
    <nav class="tk-pagination-wrap" aria-label="Navigasi halaman">
        <ul class="tk-pagination-numbers mb-0">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="tk-page-item is-dots" aria-disabled="true">
                        <span class="tk-page-dots">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="tk-page-item active" aria-current="page">
                                <span class="tk-page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="tk-page-item">
                                <a class="tk-page-link" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </ul>
    </nav>
@endif
