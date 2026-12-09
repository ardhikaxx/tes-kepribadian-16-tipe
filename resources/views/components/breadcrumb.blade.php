@props(['items' => []])

<nav aria-label="breadcrumb" class="tk-breadcrumb-nav mb-3">
    <ol class="tk-breadcrumb-list mb-0">
        @foreach($items as $item)
            <li class="tk-breadcrumb-item {{ $loop->last ? 'is-active' : '' }}">
                @if(!$loop->first)
                    <span class="tk-bc-sep" aria-hidden="true">
                        <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
                    </span>
                @endif

                @if(!empty($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}" class="tk-bc-link">
                        @if($loop->first)
                            <i data-lucide="home" style="width:13px;height:13px;"></i>
                        @endif
                        <span>{{ $item['label'] }}</span>
                    </a>
                @else
                    <span class="tk-bc-current" aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
