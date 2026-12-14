@props(['type'])

@php
    $familyBadgeClass = 'family-badge-' . $type->family_slug;
@endphp

<a href="{{ route('type.show', $type->type_code) }}" class="paper-card paper-card-hover p-3 p-md-4 d-flex flex-column h-100 text-decoration-none">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="badge-editorial {{ $familyBadgeClass }} border-0">{{ $type->family_name }}</span>
        <span class="fw-bold font-editorial fs-5 text-dark">{{ $type->type_code }}</span>
    </div>

    <div class="text-center mb-3">
        <img src="{{ $type->illustration_url }}" alt="Ilustrasi kepribadian {{ $type->type_code }} ({{ $type->nickname }}) keluarga {{ $type->family_name }}" class="img-fluid rounded-4" width="688" height="757" style="max-width: 210px; width: 100%; height: auto;" loading="lazy" decoding="async">
    </div>

    <h3 class="h5 mb-1">{{ $type->nickname }}</h3>
    <p class="small text-secondary mb-3 flex-grow-1">{{ \Illuminate\Support\Str::limit($type->short_summary, 115) }}</p>

    <div class="d-flex align-items-center gap-1 small fw-semibold" style="color: var(--forest);">
        <span>Pelajari profil</span>
        <i data-lucide="arrow-right" style="width:15px;height:15px;"></i>
    </div>
</a>
