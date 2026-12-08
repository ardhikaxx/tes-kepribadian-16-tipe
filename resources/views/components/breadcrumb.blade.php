@props(['items' => []])

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        @foreach($items as $item)
            @if(!empty($item['url']) && !$loop->last)
                <li class="breadcrumb-item">
                    <a href="{{ $item['url'] }}" class="text-secondary">{{ $item['label'] }}</a>
                </li>
            @else
                <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">{{ $item['label'] }}</li>
            @endif
        @endforeach
    </ol>
</nav>
