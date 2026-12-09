@props(['axes' => []])

<div class="d-flex flex-column gap-3">
    @foreach($axes as $code => $axis)
        @php
            $leftLetter = $axis['left_letter'] ?? '';
            $leftLabel = $axis['left_label'] ?? '';
            $leftPct = (int) ($axis['left_percentage'] ?? 50);
            $rightLetter = $axis['right_letter'] ?? '';
            $rightLabel = $axis['right_label'] ?? '';
            $rightPct = (int) ($axis['right_percentage'] ?? 50);
            $dominantLetter = $axis['dominant_letter'] ?? $leftLetter;
            $isLeftDominant = $dominantLetter === $leftLetter;
            $isFlexible = !empty($axis['is_flexible']);
        @endphp
        <div class="spectrum-item">
            <div class="d-flex justify-content-between align-items-center mb-1 small">
                <span class="{{ $isLeftDominant ? 'fw-bold text-dark' : 'text-secondary' }}">
                    {{ $leftLabel }} ({{ $leftLetter }}) · {{ $leftPct }}%
                </span>
                <span class="d-flex align-items-center gap-1">
                    @if($isFlexible)
                        <span class="badge rounded-pill" style="background-color: var(--sunshine-soft); color: var(--sunshine-dark); border: 1px solid rgba(255, 201, 60, 0.5); font-size: 0.72rem;">
                            Zona Fleksibel
                        </span>
                    @endif
                </span>
                <span class="{{ !$isLeftDominant ? 'fw-bold text-dark' : 'text-secondary' }}">
                    {{ $rightPct }}% · {{ $rightLabel }} ({{ $rightLetter }})
                </span>
            </div>
            <div class="spectrum-track">
                @if($isLeftDominant)
                    <div class="spectrum-fill-left" style="width: {{ $leftPct }}%;"></div>
                @else
                    <div class="spectrum-fill-right" style="width: {{ $rightPct }}%;"></div>
                @endif
            </div>
        </div>
    @endforeach
</div>
