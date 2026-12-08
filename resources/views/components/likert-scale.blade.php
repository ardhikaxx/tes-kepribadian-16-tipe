@props(['mode' => 'js', 'name' => 'answer_value', 'selected' => null])

@php
    $options = [
        1 => 'Sangat Tidak Setuju',
        2 => 'Tidak Setuju',
        3 => 'Netral',
        4 => 'Setuju',
        5 => 'Sangat Setuju',
    ];
@endphp

<div class="likert-scale-wrapper" role="radiogroup" aria-label="Skala persetujuan">
    @foreach($options as $val => $label)
        @if($mode === 'form')
            <label class="likert-option-btn {{ (int)$selected === $val ? 'is-selected' : '' }}" data-value="{{ $val }}">
                <input type="radio" name="{{ $name }}" value="{{ $val }}" class="d-none" {{ (int)$selected === $val ? 'checked' : '' }} required>
                <span class="likert-circle">
                    <i data-lucide="check" class="{{ (int)$selected === $val ? '' : 'd-none' }}" style="width:18px;height:18px;"></i>
                </span>
                <span class="likert-label">{{ $label }}</span>
            </label>
        @else
            <button type="button" class="likert-option-btn" data-value="{{ $val }}" aria-label="{{ $label }}">
                <span class="likert-circle"></span>
                <span class="likert-label">{{ $label }}</span>
            </button>
        @endif
    @endforeach
</div>
