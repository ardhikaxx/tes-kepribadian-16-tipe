@props([
    'invalid' => false,
])

<div class="password-input-wrapper @if($invalid) is-invalid @endif">
    <input
        type="password"
        {{ $attributes->class(['form-control', 'form-control-editorial', 'password-input-field', 'is-invalid' => $invalid]) }}
    >
    <button
        type="button"
        class="password-toggle-btn"
        data-password-toggle
        aria-label="Tampilkan kata sandi"
        aria-pressed="false"
        title="Tampilkan kata sandi"
    >
        <span class="password-icon-show" aria-hidden="true">
            <i data-lucide="eye" style="width:18px;height:18px;"></i>
        </span>
        <span class="password-icon-hide d-none" aria-hidden="true">
            <i data-lucide="eye-off" style="width:18px;height:18px;"></i>
        </span>
    </button>
</div>
