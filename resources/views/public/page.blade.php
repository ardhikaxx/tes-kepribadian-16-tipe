@extends('layouts.app')

@section('title', $page->title . ' — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('meta_description', $page->meta_description ?? '')

@section('content')
    <!-- Full-Bleed TipeKamu Subhero -->
    <section class="tk-subhero tk-subhero-analis">
        <div class="focused-container position-relative" style="z-index: 2;">
            @if(($page->page_key ?? '') !== 'tentang')
                <x-breadcrumb :items="[
                    ['label' => 'Beranda', 'url' => route('home')],
                    ['label' => $page->title],
                ]" />
            @endif
            <span class="badge-editorial bg-white mb-2 tk-brand-font" style="font-size: 1.05rem;">{{ $siteSettings['site_name'] ?? 'TipeKamu' }}</span>
            <h1 class="tk-subhero-title mb-2">{{ $page->title }}</h1>
            @if(!empty($page->meta_description))
                <p class="text-secondary mb-0">{{ $page->meta_description }}</p>
            @endif
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>

    <section class="section-spacing pt-4">
        <div class="focused-container">
            <div class="paper-card p-4 p-md-5 mb-4">
                <div class="editorial-prose">
                    {!! $page->content !!}
                </div>
            </div>

            @if($isHelpPage)
                <div class="paper-card p-4 p-md-5">
                    <div class="row g-4">
                        <div class="col-md-5">
                            <span class="badge-editorial mb-2">Kontak Resmi</span>
                            <h2 class="h4 mb-2">Kirim Pesan ke Tim Kami</h2>
                            <p class="small text-secondary mb-4">Ada kendala teknis, masukan redaksi, atau pertanyaan seputar laporan? Gunakan formulir ini atau hubungi kontak berikut.</p>
                            <div class="d-flex flex-column gap-3 small text-secondary">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="tk-kpi-icon" style="width:34px;height:34px;background-color:var(--violet-soft);color:var(--violet-dark);">
                                        <i data-lucide="mail" style="width:15px;height:15px;"></i>
                                    </span>
                                    <span>{{ $siteSettings['contact_email'] ?? 'halo@tipekamu.id' }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="tk-kpi-icon" style="width:34px;height:34px;background-color:var(--mint-soft);color:var(--mint-dark);">
                                        <i data-lucide="phone" style="width:15px;height:15px;"></i>
                                    </span>
                                    <span>{{ $siteSettings['contact_phone'] ?? '+62 811-2233-4455' }}</span>
                                </div>
                                <div class="d-flex align-items-start gap-2">
                                    <span class="tk-kpi-icon" style="width:34px;height:34px;background-color:var(--sunshine-soft);color:var(--sunshine-dark);">
                                        <i data-lucide="map-pin" style="width:15px;height:15px;"></i>
                                    </span>
                                    <span>{{ $siteSettings['contact_address'] ?? 'Jakarta Selatan' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <form method="POST" action="{{ route('contact.store') }}" class="d-flex flex-column gap-3">
                                @csrf
                                <div>
                                    <label class="form-label small fw-semibold">Nama Anda</label>
                                    <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" class="form-control form-control-editorial @error('name') is-invalid @enderror" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div>
                                    <label class="form-label small fw-semibold">Email Aktif</label>
                                    <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" class="form-control form-control-editorial @error('email') is-invalid @enderror" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div>
                                    <label class="form-label small fw-semibold">Subjek</label>
                                    <input type="text" name="subject" value="{{ old('subject') }}" class="form-control form-control-editorial @error('subject') is-invalid @enderror" required>
                                    @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div>
                                    <label class="form-label small fw-semibold">Pesan</label>
                                    <textarea name="message" rows="4" class="form-control form-control-editorial @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <button type="submit" class="btn btn-forest align-self-start">
                                    <i data-lucide="send" style="width:16px;height:16px;"></i>
                                    <span>Kirim Pesan</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
