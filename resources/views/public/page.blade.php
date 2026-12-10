@extends('layouts.app')

@section('title', $page->title . ' — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('meta_description', $page->meta_description ?? '')

@section('content')
    @php
        $isAbout = $isAboutPage ?? (($page->page_key ?? '') === 'tentang');
        $containerClass = $isAbout ? 'editorial-container' : 'focused-container';
    @endphp

    <!-- Full-Bleed TipeKamu Subhero -->
    <section class="tk-subhero tk-subhero-analis">
        <div class="{{ $containerClass }} position-relative" style="z-index: 2;">
            @if(!$isAbout)
                <x-breadcrumb :items="[
                    ['label' => 'Beranda', 'url' => route('home')],
                    ['label' => $page->title],
                ]" />
            @endif
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge-editorial bg-white tk-brand-font" style="font-size: 1.05rem;">{{ $siteSettings['site_name'] ?? 'TipeKamu' }}</span>
                @if($isAbout)
                    <span class="badge-editorial" style="background-color: var(--sunshine-soft); color: var(--ink); border-color: rgba(122, 86, 0, 0.18);">Bagian dari P2JAPSI</span>
                @endif
            </div>
            <h1 class="tk-subhero-title mb-2">{{ $page->title }}</h1>
            @if(!empty($page->meta_description))
                <p class="text-secondary mb-0" style="max-width: 720px;">{{ $page->meta_description }}</p>
            @endif
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>

    <section class="section-spacing pt-4">
        <div class="{{ $containerClass }}">
            @if($isAbout)
                <!-- P2JAPSI & TipeKamu Bridge Card -->
                <div class="paper-card p-4 p-md-5 mb-4">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-7">
                            <span class="badge-editorial mb-3">Ekosistem Psikologi P2JAPSI</span>
                            <h2 class="h3 fw-bold mb-3">Sisi Digital Tes Kepribadian dari P2JAPSI</h2>
                            <p class="text-secondary mb-3">
                                <strong>TipeKamu</strong> adalah platform asesmen kepribadian gratis yang hadir sebagai sisi lain dari <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-underline">P2JAPSI – Layanan Jasa Psikologi</a>, biro konsultan dan praktik psikologi profesional di kawasan Harapan Indah, Bekasi.
                            </p>
                            <p class="text-secondary mb-4">
                                Sementara <strong>p2japsi.id</strong> mendampingi anak, remaja, dewasa, pasangan, sekolah, dan perusahaan melalui konsultasi psikolog, psikoterapi, hipnoterapi, serta psikotes langsung, <strong>TipeKamu</strong> membuka pintu refleksi diri awal yang hangat, ringkas, dan dapat diakses siapa saja tanpa biaya.
                            </p>

                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('tes.start') }}" class="btn btn-forest">
                                    <span>Mulai Tes Kepribadian Gratis</span>
                                    <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                                </a>
                                <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-forest">
                                    <span>Kunjungi p2japsi.id</span>
                                    <i data-lucide="external-link" style="width:15px;height:15px;"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="soft-surface p-4 h-100 d-flex flex-column justify-content-between gap-3">
                                <div class="tk-about-bridge-logos">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <img src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}" alt="Logo TipeKamu" width="32" height="32">
                                        <span class="tk-brand-font" style="font-size: 1.3rem; color: var(--ink);">TipeKamu</span>
                                    </div>
                                    <span class="tk-about-bridge-x" aria-hidden="true">&times;</span>
                                    <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer" aria-label="Website Resmi P2JAPSI">
                                        <img src="{{ asset('images/p2japsi/p2japsi-logo.webp') }}?v={{ filemtime(public_path('images/p2japsi/p2japsi-logo.webp')) }}" alt="Logo P2JAPSI – Layanan Jasa Psikologi" class="tk-about-p2japsi-logo" width="640" height="295">
                                    </a>
                                </div>

                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="p-3 rounded-4 h-100" style="background-color: var(--violet-soft); color: var(--ink);">
                                            <div class="h3 fw-bold mb-0">48</div>
                                            <div class="small fw-semibold">Pernyataan Reflektif</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 rounded-4 h-100" style="background-color: var(--mint-soft); color: var(--ink);">
                                            <div class="h3 fw-bold mb-0">22</div>
                                            <div class="small fw-semibold">Bab Laporan Gratis</div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="p-3 rounded-4 d-flex align-items-center gap-2" style="background-color: var(--coral-soft); color: var(--ink);">
                                            <i data-lucide="heart-handshake" style="width:18px;height:18px;flex-shrink:0;"></i>
                                            <span class="small fw-semibold">Semangat P2JAPSI: #melayani dengan hati dan empati</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Founder Spotlight Card -->
                <div class="paper-card p-4 p-md-5 mb-4">
                    <div class="row align-items-center g-4 g-lg-5">
                        <div class="col-md-5 col-lg-4">
                            <div class="tk-about-founder-frame">
                                <img
                                    src="{{ asset('images/p2japsi/sitti-rahmah-marsidi.webp') }}?v={{ filemtime(public_path('images/p2japsi/sitti-rahmah-marsidi.webp')) }}"
                                    alt="Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog — Founder P2JAPSI dan TipeKamu"
                                    class="tk-about-founder-img"
                                    width="405"
                                    height="580">
                            </div>
                        </div>
                        <div class="col-md-7 col-lg-8">
                            <span class="badge-editorial mb-3" style="background-color: var(--coral-soft); color: var(--ink); border-color: rgba(140, 46, 20, 0.16);">
                                Founder P2JAPSI &bull; Penggagas TipeKamu
                            </span>
                            <h2 class="h3 fw-bold mb-1">Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog</h2>
                            <p class="fw-semibold mb-3" style="color: var(--violet-dark);">
                                Founder P2JAPSI – Layanan Jasa Psikologi &bull; Psikolog Remaja, Dewasa, Pasangan/Keluarga
                            </p>

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="tk-about-cred-chip">
                                    <i data-lucide="briefcase" style="width:14px;height:14px;color:var(--violet);"></i>
                                    <span>Pengalaman praktek &plusmn; 14 Tahun</span>
                                </span>
                                <span class="tk-about-cred-chip">
                                    <i data-lucide="shield-check" style="width:14px;height:14px;color:var(--mint-dark);"></i>
                                    <span>SIPP: 20150132-2025-04-2002</span>
                                </span>
                                <span class="tk-about-cred-chip">
                                    <i data-lucide="award" style="width:14px;height:14px;color:var(--sunshine-dark);"></i>
                                    <span>STR.PK: PA00002069839687</span>
                                </span>
                            </div>

                            <p class="text-secondary mb-3">
                                Sebagai Founder <strong>P2JAPSI</strong> di Harapan Indah, Bekasi, Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog membangun layanan psikologi yang berpegang teguh pada standar profesionalisme dan pembelajaran berkelanjutan (<em>continuous improvement</em>). Beliau aktif mendampingi konsultasi remaja, dewasa, pasangan, keluarga, parenting, pengelolaan stres, kecemasan, serta pemetaan karier dan minat bakat.
                            </p>
                            <p class="text-secondary mb-3">
                                Hadirnya <strong>TipeKamu</strong> merupakan perpanjangan semangat tersebut ke ranah digital: membantu masyarakat Indonesia mengenali kecenderungan kepribadiannya secara tenang, bebas label kaku, dan tetap tahu ke mana harus melangkah apabila membutuhkan pendampingan psikolog profesional.
                            </p>

                            <div class="soft-surface p-3 mb-4">
                                <div class="small fw-bold mb-2" style="color: var(--ink);">Latar Belakang Pendidikan</div>
                                <ul class="small text-secondary mb-0 ps-3 d-flex flex-column gap-1">
                                    <li>S1 Psikologi Universitas Diponegoro</li>
                                    <li>S2 Magister Profesi Psikologi Klinis Universitas Gadjah Mada</li>
                                    <li>S3 Doktoral Psikologi Universitas Persada Indonesia Y.A.I (Dalam Proses)</li>
                                </ul>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-forest">
                                    <span>Lihat Layanan P2JAPSI</span>
                                    <i data-lucide="external-link" style="width:15px;height:15px;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="paper-card p-4 p-md-5 mb-4">
                <div class="editorial-prose">
                    {!! $page->content !!}
                </div>
            </div>

            @if($isAbout)
                <!-- Closing Dual Action Banner -->
                <div class="tk-about-cta-banner">
                    <div class="row align-items-center g-3">
                        <div class="col-lg-7">
                            <h2 class="h4 fw-bold text-white mb-2">Mulai Kenali Dirimu, atau Konsultasikan Bersama P2JAPSI</h2>
                            <p class="mb-0" style="color: #EDE8FE;">
                                Ambil tes kepribadian 48 pernyataan secara gratis di TipeKamu, atau jadwalkan pendampingan profesional bersama tim psikolog P2JAPSI di p2japsi.id.
                            </p>
                        </div>
                        <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
                            <a href="{{ route('tes.start') }}" class="btn btn-peach">
                                <span>Mulai Tes Gratis</span>
                                <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                            </a>
                            <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer" class="btn btn-hero-white">
                                <span>Ke P2JAPSI.id</span>
                                <i data-lucide="external-link" style="width:15px;height:15px;"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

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
