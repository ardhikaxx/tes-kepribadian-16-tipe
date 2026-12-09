@php
    $flashPayload = [
        'success' => session('swal_success'),
        'error' => session('swal_error'),
        'warning' => session('swal_warning'),
        'info' => session('swal_info'),
        'validationErrors' => $errors->any() ? $errors->all() : [],
    ];
@endphp
<script id="tipekamu-flash-data" type="application/json">{!! json_encode($flashPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
