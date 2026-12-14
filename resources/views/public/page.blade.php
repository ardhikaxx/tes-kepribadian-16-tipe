@extends('layouts.app')

@section('title', $page->title . ' — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('meta_description', $page->meta_description ?? '')
@section('canonical', url()->current())
@if(($page->page_key ?? '') === 'tentang')
    @section('meta_keywords', 'tentang tipekamu, p2japsi, sitti rahmah marsidi, layanan jasa psikologi bekasi, tes kepribadian p2japsi')
    @section('og_image', asset('images/p2japsi/sitti-rahmah-marsidi.webp'))
    @section('og_image_width', '405')
    @section('og_image_height', '580')
@endif

@push('schema')
    @php
        $pageKey = $page->page_key ?? '';
        $pageSchemaType = match ($pageKey) {
            'tentang' => 'AboutPage',
            'bantuan' => 'ContactPage',
            default => 'WebPage',
        };
        $pageGraph = [
            [
                '@type' => $pageSchemaType,
                'name' => $page->title . ' — ' . ($siteSettings['site_name'] ?? 'TipeKamu'),
                'description' => $page->meta_description ?? '',
                'url' => url()->current(),
                'inLanguage' => 'id-ID',
                'isPartOf' => ['@id' => url('/') . '#website'],
                'publisher' => ['@id' => url('/') . '#organization'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $page->title, 'item' => url()->current()],
                ],
            ],
        ];
        if ($pageKey === 'bantuan') {
            $pageGraph[] = [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'Bagaimana cara mengakses laporan lengkap 30 bagian dan dokumen PDF?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Setelah mendaftar dan menyelesaikan seluruh 60 pasang pernyataan reflektif serta mengisi konteks laporan, Anda dapat melihat ringkasan hasil serta mengakses laporan 30 bagian dan dokumen PDF dari halaman Hasil atau Dashboard.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Bagaimana jika koneksi terputus saat mengerjakan kuis?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Setiap jawaban yang Anda pilih langsung tersimpan aman ke database kami sekaligus dicadangkan sementara di peramban Anda. Saat login kembali, Anda dapat melanjutkan dari pertanyaan terakhir tanpa mengulang dari awal.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Apakah hasil tipe bisa berubah jika saya mengulang tes?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Bisa saja, terutama jika ada dimensi yang berada di zona fleksibel (dekat titik tengah) atau ketika Anda menjawab pada fase kehidupan yang sangat berbeda. Riwayat tes lama Anda tetap tersimpan rapi di dashboard.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Apakah saya bisa login dengan nomor telepon?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Bisa. Pada halaman Masuk, cukup masukkan email atau nomor telepon yang terdaftar beserta kata sandi Anda.',
                        ],
                    ],
                ],
            ];
        }
        if ($pageKey === 'tentang') {
            $pageGraph[] = [
                '@type' => 'Person',
                'name' => 'Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog',
                'jobTitle' => 'Founder P2JAPSI & Penggagas TipeKamu',
                'image' => asset('images/p2japsi/sitti-rahmah-marsidi.webp'),
                'worksFor' => [
                    '@type' => 'Organization',
                    'name' => 'P2JAPSI – Layanan Jasa Psikologi',
                    'url' => 'https://p2japsi.id/',
                ],
            ];
        }
    @endphp
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $pageGraph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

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
                                <strong>TipeKamu</strong> adalah platform asesmen kepribadian yang hadir sebagai sisi lain dari <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-underline">P2JAPSI – Layanan Jasa Psikologi</a>, biro konsultan dan praktik psikologi profesional di kawasan Harapan Indah, Bekasi.
                            </p>
                            <p class="text-secondary mb-4">
                                Sementara <strong>p2japsi.id</strong> mendampingi anak, remaja, dewasa, pasangan, sekolah, dan perusahaan melalui konsultasi psikolog, psikoterapi, hipnoterapi, serta psikotes langsung, <strong>TipeKamu</strong> membuka pintu refleksi diri awal yang hangat, ringkas, dan mudah diakses secara online.
                            </p>

                            <div class="d-flex flex-wrap gap-2">
                                @if(auth()->user()?->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-forest">
                                        <span>Buka Panel Admin</span>
                                        <i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i>
                                    </a>
                                @else
                                    <a href="{{ route('tes.start') }}" class="btn btn-forest">
                                        <span>Mulai Tes Kepribadian Gratis</span>
                                        <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                                    </a>
                                @endif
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
                                        <img src="{{ \App\Support\PublicAsset::url('images/logo-tipekamu.svg') }}" alt="Logo TipeKamu" width="32" height="32">
                                        <span class="tk-brand-font" style="font-size: 1.3rem; color: var(--ink);">TipeKamu</span>
                                    </div>
                                    <span class="tk-about-bridge-x" aria-hidden="true">&times;</span>
                                    <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer" aria-label="Website Resmi P2JAPSI">
                                        <img src="{{ \App\Support\PublicAsset::url('images/p2japsi/p2japsi-logo.webp') }}" alt="Logo P2JAPSI – Layanan Jasa Psikologi" class="tk-about-p2japsi-logo" width="640" height="295">
                                    </a>
                                </div>

                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="p-3 rounded-4 h-100" style="background-color: var(--violet-soft); color: var(--ink);">
                                            <div class="h3 fw-bold mb-0">60</div>
                                            <div class="small fw-semibold">Pernyataan Reflektif</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 rounded-4 h-100" style="background-color: var(--mint-soft); color: var(--ink);">
                                            <div class="h3 fw-bold mb-0">30</div>
                                            <div class="small fw-semibold">Bagian Laporan Lengkap</div>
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

                <!-- Founder Spotlight Card (Expressive Poster Editorial Design) -->
                <div class="paper-card tk-about-founder-card mb-4">
                    <div class="tk-founder-poster-stage">
                        <div class="tk-founder-corner-row">
                            <div class="tk-founder-corner-meta">
                                FOUNDER P2JAPSI<br>
                                PENGGAGAS &rarr; TIPEKAMU
                            </div>
                            <div class="tk-founder-corner-meta text-end">
                                HARAPAN INDAH, BEKASI<br>
                                &plusmn; 14 TAHUN PRAKTIK
                            </div>
                        </div>

                        <div class="row align-items-end g-4">
                            <div class="col-lg-5">
                                <div class="tk-founder-portrait-stage">
                                    <svg class="tk-founder-ribbon-svg" viewBox="0 0 460 420" fill="none" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
                                        <path d="M-20 40 C 30 220, 175 260, 265 430" stroke="#2EC4B6" stroke-width="34" stroke-linecap="round"/>
                                        <path d="M210 -25 C 145 145, 70 295, -25 360" stroke="#6C4CF1" stroke-width="34" stroke-linecap="round"/>
                                        <circle cx="350" cy="340" r="14" fill="#FFC93C"/>
                                    </svg>
                                    <img
                                        src="{{ \App\Support\PublicAsset::url('images/p2japsi/sitti-rahmah-marsidi.webp') }}"
                                        alt="Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog — Founder P2JAPSI dan TipeKamu"
                                        class="tk-about-founder-img"
                                        width="405"
                                        height="580">
                                </div>
                            </div>

                            <div class="col-lg-7">
                                <div class="tk-founder-copy-stage">
                                    <span class="tk-founder-hello-pill">Salam Hangat!</span>

                                    <h2 class="tk-founder-display-title">
                                        Saya <span class="tk-founder-block-violet">Sitti Rahmah,</span><br>
                                        Founder P2JAPSI &amp;<br>
                                        <span class="tk-founder-block-sunshine">Psikolog</span>
                                        <span class="tk-founder-block-tilted">Untuk</span><br>
                                        Kenali Dirimu
                                        <span class="tk-founder-cursor-accent" aria-hidden="true">
                                            <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                                                <path d="M4.5 4.5L23.5 11.5L14.5 14.8L11.2 23.8L4.5 4.5Z" fill="#6C4CF1" stroke="#6C4CF1" stroke-width="2" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                    </h2>

                                    <div class="tk-founder-mini-intro">
                                        <div class="tk-founder-mini-avatar" aria-hidden="true">
                                            <img src="{{ \App\Support\PublicAsset::url('images/p2japsi/sitti-rahmah-marsidi.webp') }}" alt="">
                                        </div>
                                        <p class="small text-secondary mb-0">
                                            Nama lengkap saya <strong class="text-dark">Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog</strong> — Founder P2JAPSI dan penggagas TipeKamu dengan semangat <em>#melayani dengan hati dan empati</em>.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lower Structured Credential & Bio Band -->
                    <div class="tk-founder-details-band">
                        <div class="row g-3 align-items-stretch">
                            <div class="col-md-6 col-lg-4">
                                <div class="tk-founder-subcard">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="tk-kpi-icon" style="width:32px;height:32px;border-radius:9px;background-color:var(--mint-soft);color:var(--mint-dark);">
                                            <i data-lucide="shield-check" style="width:16px;height:16px;"></i>
                                        </span>
                                        <span class="small fw-bold" style="color: var(--ink);">Lisensi &amp; Praktik</span>
                                    </div>
                                    <ul class="list-unstyled small text-secondary mb-0 d-flex flex-column gap-1">
                                        <li><strong class="text-dark">Pengalaman:</strong> &plusmn; 14 Tahun</li>
                                        <li><strong class="text-dark">SIPP:</strong> 20150132-2025-04-2002</li>
                                        <li><strong class="text-dark">STR.PK:</strong> PA00002069839687</li>
                                        <li><strong class="text-dark">Komitmen:</strong> Profesionalisme &amp; <em>continuous improvement</em></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-6 col-lg-4">
                                <div class="tk-founder-subcard">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="tk-kpi-icon" style="width:32px;height:32px;border-radius:9px;background-color:var(--violet-soft);color:var(--violet-dark);">
                                            <i data-lucide="graduation-cap" style="width:16px;height:16px;"></i>
                                        </span>
                                        <span class="small fw-bold" style="color: var(--ink);">Riwayat Pendidikan</span>
                                    </div>
                                    <ul class="small text-secondary mb-0 ps-3 d-flex flex-column gap-1">
                                        <li>S1 Psikologi Univ. Diponegoro</li>
                                        <li>S2 Magister Profesi Psikologi Klinis Univ. Gadjah Mada</li>
                                        <li>S3 Doktoral Psikologi Univ. Persada Indonesia Y.A.I (Dalam Proses)</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="tk-founder-subcard d-flex flex-column justify-content-between gap-3">
                                    <div>
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="tk-kpi-icon" style="width:32px;height:32px;border-radius:9px;background-color:var(--sunshine-soft);color:var(--sunshine-dark);">
                                                <i data-lucide="compass" style="width:16px;height:16px;"></i>
                                            </span>
                                            <span class="small fw-bold" style="color: var(--ink);">Fokus Pendampingan</span>
                                        </div>
                                        <div class="d-flex flex-wrap gap-1">
                                            <span class="tk-founder-topic-pill">Remaja &amp; Dewasa</span>
                                            <span class="tk-founder-topic-pill">Pasangan &amp; Keluarga</span>
                                            <span class="tk-founder-topic-pill">Parenting</span>
                                            <span class="tk-founder-topic-pill">Stres &amp; Kecemasan</span>
                                            <span class="tk-founder-topic-pill">Karier &amp; Minat Bakat</span>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-forest btn-sm">
                                            <span>Lihat P2JAPSI.id</span>
                                            <i data-lucide="external-link" style="width:14px;height:14px;"></i>
                                        </a>
                                        @if(auth()->user()?->isAdmin())
                                            <a href="{{ route('admin.dashboard') }}" class="btn btn-forest btn-sm">
                                                <span>Panel Admin</span>
                                                <i data-lucide="layout-dashboard" style="width:14px;height:14px;"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('tes.start') }}" class="btn btn-forest btn-sm">
                                                <span>Mulai Tes</span>
                                                <i data-lucide="arrow-right" style="width:14px;height:14px;"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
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
                                Ambil tes kepribadian 60 pasang pernyataan reflektif secara gratis di TipeKamu, atau jadwalkan pendampingan profesional bersama tim psikolog P2JAPSI di p2japsi.id.
                            </p>
                        </div>
                        <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
                            @if(auth()->user()?->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-peach">
                                    <span>Buka Panel Admin</span>
                                    <i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i>
                                </a>
                            @else
                                <a href="{{ route('tes.start') }}" class="btn btn-peach">
                                    <span>Mulai Tes Gratis</span>
                                    <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                                </a>
                            @endif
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
