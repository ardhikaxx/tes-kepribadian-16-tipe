@props([
    'id',
    'title',
    'subtitle' => null,
    'badge' => null,
    'icon' => 'sliders-horizontal',
    'tone' => 'violet',
    'size' => '',
    'action',
    'method' => 'POST',
    'submitLabel' => 'Simpan',
    'submitIcon' => 'check',
])

@php
    $toneMap = [
        'violet' => ['bg' => '#EDE8FE', 'color' => '#3B2A8C'],
        'mint' => ['bg' => '#D9F5F2', 'color' => '#0B5A53'],
        'sunshine' => ['bg' => '#FFF1CC', 'color' => '#7A5600'],
        'coral' => ['bg' => '#FFE6DE', 'color' => '#8C2E14'],
    ];
    $toneStyle = $toneMap[$tone] ?? $toneMap['violet'];
    $sizeClass = match ($size) {
        'lg' => 'modal-lg',
        'xl' => 'modal-xl',
        'sm' => 'modal-sm',
        default => '',
    };
    $upperMethod = strtoupper($method);
    $formMethod = $upperMethod === 'GET' ? 'GET' : 'POST';
@endphp

<div class="modal fade tk-admin-modal" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable {{ $sizeClass }}">
        <form method="{{ $formMethod }}" action="{{ $action }}" class="modal-content tk-admin-modal-content">
            @if($formMethod !== 'GET')
                @csrf
            @endif
            @if(in_array($upperMethod, ['PUT', 'PATCH', 'DELETE'], true))
                @method($upperMethod)
            @endif

            <div class="modal-header tk-admin-modal-header">
                <div class="d-flex align-items-start gap-3 pe-3">
                    <span class="tk-admin-modal-icon flex-shrink-0" style="background-color: {{ $toneStyle['bg'] }}; color: {{ $toneStyle['color'] }};" aria-hidden="true">
                        <i data-lucide="{{ $icon }}" style="width:19px;height:19px;"></i>
                    </span>
                    <div>
                        @if($badge)
                            <span class="tk-admin-modal-badge mb-1" style="background-color: {{ $toneStyle['bg'] }}; color: {{ $toneStyle['color'] }};">
                                {{ $badge }}
                            </span>
                        @endif
                        <h5 class="modal-title tk-admin-modal-title mb-0" id="{{ $id }}Label">{{ $title }}</h5>
                        @if($subtitle)
                            <p class="small text-secondary mb-0 mt-1">{{ $subtitle }}</p>
                        @endif
                    </div>
                </div>
                <button type="button" class="tk-admin-modal-close" data-bs-dismiss="modal" aria-label="Tutup dialog">
                    <i data-lucide="x" style="width:17px;height:17px;"></i>
                </button>
            </div>

            <div class="modal-body tk-admin-modal-body d-flex flex-column gap-3">
                {{ $slot }}
            </div>

            <div class="modal-footer tk-admin-modal-footer">
                @isset($footer)
                    {{ $footer }}
                @else
                    <button type="button" class="btn btn-outline-forest btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-forest btn-sm px-3">
                        <i data-lucide="{{ $submitIcon }}" style="width:15px;height:15px;"></i>
                        <span>{{ $submitLabel }}</span>
                    </button>
                @endisset
            </div>
        </form>
    </div>
</div>
