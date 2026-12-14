@props([
    'mode' => 'js',
    'name' => 'answer_choice',
    'selected' => null,
    'statementA' => '',
    'statementB' => '',
    'compact' => false,
])

@php
    $selectedChoice = in_array(strtoupper((string) $selected), ['A', 'B'], true)
        ? strtoupper((string) $selected)
        : null;
@endphp

<div class="ab-choice-grid {{ $compact ? 'is-compact' : '' }}" role="radiogroup" aria-label="Pilih salah satu pernyataan yang paling sesuai">
    @foreach(['A' => $statementA, 'B' => $statementB] as $choice => $text)
        @if($mode === 'form')
            <label class="ab-choice-card {{ $selectedChoice === $choice ? 'is-selected' : '' }}" data-choice="{{ $choice }}">
                <input type="radio" name="{{ $name }}" value="{{ $choice }}" class="d-none" {{ $selectedChoice === $choice ? 'checked' : '' }} required>
                <span class="ab-choice-badge">{{ $choice }}</span>
                <span class="ab-choice-text">{{ $text }}</span>
            </label>
        @else
            <button type="button" class="ab-choice-card {{ $selectedChoice === $choice ? 'is-selected' : '' }}" data-choice="{{ $choice }}" aria-pressed="{{ $selectedChoice === $choice ? 'true' : 'false' }}">
                <span class="ab-choice-badge">{{ $choice }}</span>
                <span class="ab-choice-text" data-choice-text="{{ $choice }}">{{ $text }}</span>
            </button>
        @endif
    @endforeach
</div>
