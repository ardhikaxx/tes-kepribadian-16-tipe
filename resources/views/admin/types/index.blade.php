@extends('layouts.admin')

@section('title', '16 Tipe Kepribadian')
@section('breadcrumb', 'Admin / 16 Tipe')
@section('page_title', 'Manajemen 16 Tipe Kepribadian')

@section('content')
    <div class="row g-3">
        @foreach($types as $t)
            <div class="col-sm-6 col-lg-3">
                <div class="paper-card p-3 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge-editorial family-badge-{{ $t->family_slug }} border-0">{{ $t->family_name }}</span>
                        <span class="fw-bold font-editorial fs-5">{{ $t->type_code }}</span>
                    </div>
                    <div class="text-center my-2">
                        <img src="{{ $t->illustration_url }}" alt="{{ $t->type_code }}" style="max-height: 110px;">
                    </div>
                    <h2 class="h6 mb-1">{{ $t->nickname }}</h2>
                    <p class="small text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($t->short_summary, 95) }}</p>
                    <a href="{{ route('admin.types.edit', $t->type_code) }}" class="btn btn-outline-forest btn-sm w-100 mt-2">
                        Edit Profil &amp; Ilustrasi
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
