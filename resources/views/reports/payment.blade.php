@extends('layouts.app')

@section('title', 'Pembayaran Laporan PDF ' . $result->result_type_code . ' — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@push('styles')
    <style>
        .tk-pay-step {
            background-color: var(--surface-paper);
            border: 1.5px solid var(--border-subtle);
            border-radius: var(--radius-md);
            padding: 0.9rem 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            height: 100%;
        }

        .tk-pay-step.is-active {
            border-color: var(--violet);
            background-color: var(--violet-soft);
        }

        .tk-pay-step.is-done {
            border-color: var(--mint);
            background-color: var(--mint-soft);
        }

        .tk-pay-step-num {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.9rem;
            flex-shrink: 0;
            background-color: var(--bg-cream);
            color: var(--ink);
            border: 1px solid var(--border-strong);
        }

        .tk-pay-step.is-active .tk-pay-step-num {
            background-color: var(--violet);
            border-color: var(--violet);
            color: #FFFFFF;
        }

        .tk-pay-step.is-done .tk-pay-step-num {
            background-color: var(--mint);
            border-color: var(--mint);
            color: var(--ink);
        }

        .tk-benefit-card {
            background-color: var(--surface-soft);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            padding: 1rem 1.1rem;
            height: 100%;
            display: flex;
            align-items: flex-start;
            gap: 0.85rem;
        }

        .tk-benefit-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .tk-method-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.48rem 0.9rem;
            border-radius: 999px;
            background-color: var(--surface-soft);
            border: 1px solid var(--border-subtle);
            color: var(--ink);
            font-size: 0.84rem;
            font-weight: 600;
        }

        .tk-pay-summary-sticky {
            position: sticky;
            top: 96px;
        }

        .tk-order-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            padding: 0.65rem 0;
            border-bottom: 1px dashed var(--border-subtle);
            font-size: 0.94rem;
        }

        .tk-order-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        @media (max-width: 991.98px) {
            .tk-pay-summary-sticky {
                position: static;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $formattedPrice = 'Rp ' . number_format($pdfPrice, 0, ',', '.');
        $isPending = ! $hasPaidAccess && $latestPayment && $latestPayment->isPending();
        $step1Class = $hasPaidAccess || $isPending ? 'is-done' : 'is-active';
        $step2Class = $hasPaidAccess ? 'is-done' : ($isPending ? 'is-active' : '');
        $step3Class = $hasPaidAccess ? 'is-done' : '';
    @endphp

    <section class="tk-subhero tk-subhero-{{ $type->family_slug }}">
        <div class="editorial-container position-relative" style="z-index: 2;">
            <div class="mb-3">
                <a href="{{ route('hasil.show', $session) }}" class="small fw-semibold d-inline-flex align-items-center gap-1" style="color: var(--ink);">
                    <i data-lucide="arrow-left" style="width:15px;height:15px;"></i>
                    <span>Kembali ke Ringkasan Hasil</span>
                </a>
            </div>

            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge rounded-pill px-3 py-2" style="background-color: var(--sunshine); color: var(--ink); font-weight: 700;">
                            Dokumen PDF 30 Bagian
                        </span>
                        <span class="badge rounded-pill px-3 py-2" style="background-color: var(--surface-paper); color: var(--violet-dark); font-weight: 700; border: 1px solid var(--border-strong);">
                            {{ $type->type_code }} &middot; {{ $type->nickname }}
                        </span>
                    </div>

                    <h1 class="tk-subhero-title mb-2">
                        @if($hasPaidAccess)
                            Laporan PDF <span class="tk-highlight-inline">Siap Diunduh</span>
                        @else
                            Unduh Laporan PDF <span class="tk-highlight-inline">{{ $formattedPrice }}</span>
                        @endif
                    </h1>
                    <p class="mb-0" style="color: var(--ink-soft); max-width: 640px; font-size: 1.02rem;">
                        @if($hasPaidAccess)
                            Pembayaran untuk arsip pribadi <strong>{{ $preferredName }}</strong> sudah lunas. Kamu dapat mengunduh file PDF ini kapan saja.
                        @else
                            Dapatkan arsip PDF lengkap 30 bagian untuk <strong>{{ $preferredName }}</strong>. Sekali bayar, berlaku permanen untuk sesi tes ini.
                        @endif
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                    <a href="{{ route('laporan.show', $session) }}" class="btn btn-hero-white">
                        <i data-lucide="book-open" style="width:16px;height:16px;"></i>
                        <span>Baca Versi Web</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>

    <section class="section-spacing pt-4">
        <div class="editorial-container">
            <!-- 3-Step Flow Indicator -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="tk-pay-step {{ $step1Class }}">
                        <span class="tk-pay-step-num">1</span>
                        <div>
                            <div class="fw-bold small" style="color: var(--ink);">Mulai Pembayaran</div>
                            <div class="small text-secondary">Klik tombol bayar untuk membuka DOKU Checkout</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tk-pay-step {{ $step2Class }}">
                        <span class="tk-pay-step-num">2</span>
                        <div>
                            <div class="fw-bold small" style="color: var(--ink);">Pilih Metode &amp; Bayar</div>
                            <div class="small text-secondary">QRIS, Virtual Account, E-Wallet, atau Kartu</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tk-pay-step {{ $step3Class }}">
                        <span class="tk-pay-step-num">3</span>
                        <div>
                            <div class="fw-bold small" style="color: var(--ink);">PDF Langsung Terbuka</div>
                            <div class="small text-secondary">Unduh sepuasnya dari halaman ini &amp; Dashboard</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 align-items-start">
                <!-- Left Column: What's Inside + Supported Payment Methods + Guarantees -->
                <div class="col-lg-7 order-2 order-lg-1">
                    <div class="paper-card p-4 p-md-5 mb-4">
                        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mb-4 pb-4 border-bottom" style="border-color: var(--border-subtle) !important;">
                            <img src="{{ $type->illustration_url }}" alt="Ilustrasi {{ $type->type_code }}" class="rounded-4 shadow-sm flex-shrink-0" style="width: 96px; height: auto;" data-no-float>
                            <div>
                                <div class="d-inline-block small fw-bold px-2 py-1 rounded-2 mb-1" style="background-color: var(--violet-soft); color: var(--violet-dark);">
                                    PAKET DOKUMEN PRIBADI
                                </div>
                                <h2 class="h4 mb-1">Laporan Kepribadian PDF Lengkap 30 Bagian</h2>
                                <p class="small text-secondary mb-0">
                                    Diformat rapi ukuran A4 siap cetak maupun dibaca di HP &amp; laptop.
                                </p>
                            </div>
                        </div>

                        <h3 class="h5 fw-bold mb-3" style="color: var(--ink);">Yang Kamu Dapatkan di File PDF</h3>
                        <div class="row g-3 mb-4">
                            @php
                                $benefits = [
                                    [
                                        'icon' => 'user-check',
                                        'bg' => 'var(--violet-soft)',
                                        'color' => 'var(--violet-dark)',
                                        'title' => 'Sampul Personal',
                                        'desc' => 'Tercetak atas nama ' . $preferredName . ' dengan tipe ' . $type->type_code . ' (' . $type->nickname . ').',
                                    ],
                                    [
                                        'icon' => 'bar-chart-2',
                                        'bg' => 'var(--mint-soft)',
                                        'color' => 'var(--mint-dark)',
                                        'title' => 'Grafik 4 Dimensi Utuh',
                                        'desc' => 'Persentase detail E/I, S/N, T/F, J/P beserta catatan zona fleksibel.',
                                    ],
                                    [
                                        'icon' => 'book-open',
                                        'bg' => 'var(--sunshine-soft)',
                                        'color' => 'var(--sunshine-dark)',
                                        'title' => '30 Bagian Analisis Mendalam',
                                        'desc' => 'Mengulas urutan alat pikir, kekuatan inti, pagar pengaman, karier, relasi, hingga rencana 30 hari.',
                                    ],
                                    [
                                        'icon' => 'git-compare',
                                        'bg' => 'var(--bubblegum-soft)',
                                        'color' => 'var(--bubblegum-dark)',
                                        'title' => 'Compatibility Matrix 16 Tipe',
                                        'desc' => 'Peta kecocokan lengkap dengan seluruh 16 tipe kepribadian.',
                                    ],
                                    [
                                        'icon' => 'briefcase',
                                        'bg' => 'var(--coral-soft)',
                                        'color' => 'var(--coral-dark)',
                                        'title' => 'Konteks Kerja &amp; Keluarga',
                                        'desc' => 'Catatan personal yang disesuaikan dengan situasi hidup yang kamu pilih.',
                                    ],
                                    [
                                        'icon' => 'calendar-check',
                                        'bg' => 'var(--mint-soft)',
                                        'color' => 'var(--mint-dark)',
                                        'title' => 'Rencana Aksi 30 Hari',
                                        'desc' => 'Langkah praktis harian selama 1 bulan yang bisa langsung diterapkan.',
                                    ],
                                ];
                            @endphp
                            @foreach($benefits as $item)
                                <div class="col-md-6">
                                    <div class="tk-benefit-card">
                                        <span class="tk-benefit-icon" style="background-color: {{ $item['bg'] }}; color: {{ $item['color'] }};">
                                            <i data-lucide="{{ $item['icon'] }}" style="width:18px;height:18px;"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold small mb-1" style="color: var(--ink);">{!! $item['title'] !!}</div>
                                            <div class="small text-secondary" style="line-height: 1.45;">{{ $item['desc'] }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                            <div class="small fw-bold mb-2" style="color: var(--ink);">Metode Pembayaran yang Didukung (DOKU Checkout)</div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="tk-method-pill">
                                    <i data-lucide="qr-code" style="width:15px;height:15px;color:var(--violet);"></i>
                                    <span>QRIS (GoPay, OVO, DANA, M-Banking)</span>
                                </span>
                                <span class="tk-method-pill">
                                    <i data-lucide="landmark" style="width:15px;height:15px;color:var(--mint-dark);"></i>
                                    <span>Virtual Account (BCA, Mandiri, BNI, BRI, BSI, Permata)</span>
                                </span>
                                <span class="tk-method-pill">
                                    <i data-lucide="wallet" style="width:15px;height:15px;color:var(--coral-dark);"></i>
                                    <span>E-Wallet (OVO, DANA, ShopeePay, LinkAja)</span>
                                </span>
                                <span class="tk-method-pill">
                                    <i data-lucide="credit-card" style="width:15px;height:15px;color:var(--sunshine-dark);"></i>
                                    <span>Kartu Kredit / Debit</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Short Reassuring FAQ -->
                    <div class="paper-card p-4">
                        <h3 class="h6 fw-bold mb-3" style="color: var(--ink);">Pertanyaan Singkat</h3>
                        <div class="d-flex flex-column gap-3 small">
                            <div>
                                <div class="fw-bold" style="color: var(--ink);">Apakah ini pembayaran sekali atau langganan?</div>
                                <div class="text-secondary">Cukup bayar <strong>sekali saja ({{ $formattedPrice }})</strong> untuk sesi tes ini. Tidak ada biaya bulanan atau perpanjangan otomatis.</div>
                            </div>
                            <div>
                                <div class="fw-bold" style="color: var(--ink);">Apakah PDF bisa diunduh ulang jika file terhapus?</div>
                                <div class="text-secondary">Bisa. Setelah lunas, tombol unduh PDF di Dashboard dan halaman Laporan akan terus aktif untuk kamu unduh kapan saja.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Sticky Order Summary & Primary Action -->
                <div class="col-lg-5 order-1 order-lg-2">
                    <div class="paper-card p-4 p-md-4 tk-pay-summary-sticky">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small fw-bold text-secondary">RINGKASAN PESANAN</span>
                            @if($hasPaidAccess)
                                <span class="badge rounded-pill px-3 py-2" style="background-color: var(--mint-soft); color: var(--ink); font-weight: 700;">
                                    Lunas
                                </span>
                            @elseif($isPending)
                                <span class="badge rounded-pill px-3 py-2" style="background-color: var(--sunshine-soft); color: var(--ink); font-weight: 700;">
                                    Menunggu Pembayaran
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-2" style="background-color: var(--coral-soft); color: var(--ink); font-weight: 700;">
                                    Belum Dibayar
                                </span>
                            @endif
                        </div>

                        <div class="soft-surface p-3 mb-3">
                            <div class="tk-order-row">
                                <span class="text-secondary">Produk</span>
                                <span class="fw-semibold text-end">Laporan PDF 30 Bagian</span>
                            </div>
                            <div class="tk-order-row">
                                <span class="text-secondary">Tipe Hasil</span>
                                <span class="fw-semibold text-end">{{ $type->type_code }} ({{ $type->nickname }})</span>
                            </div>
                            <div class="tk-order-row">
                                <span class="text-secondary">Nama di Sampul</span>
                                <span class="fw-semibold text-end">{{ $preferredName }}</span>
                            </div>
                            @if($latestPayment)
                                <div class="tk-order-row">
                                    <span class="text-secondary">No. Invoice</span>
                                    <span class="font-monospace fw-semibold text-end" style="font-size: 0.85rem; word-break: break-all;">{{ $latestPayment->invoice_number }}</span>
                                </div>
                                @if($latestPayment->payment_channel)
                                    <div class="tk-order-row">
                                        <span class="text-secondary">Metode</span>
                                        <span class="fw-semibold text-end">{{ $latestPayment->formattedPaymentChannel() }}</span>
                                    </div>
                                @endif
                            @endif
                        </div>

                        <!-- Clear Price Highlight Box -->
                        <div class="p-3 rounded-4 mb-3 d-flex justify-content-between align-items-center" style="background-color: var(--violet-soft); border: 1px solid rgba(108, 76, 241, 0.22);">
                            <div>
                                <div class="small fw-bold" style="color: var(--violet-dark);">Total Pembayaran</div>
                                <div style="font-size: 0.78rem; color: var(--ink-soft);">Sekali bayar &middot; Akses permanen</div>
                            </div>
                            <div class="h3 mb-0 fw-bold" style="color: var(--violet-dark);">{{ $formattedPrice }}</div>
                        </div>

                        @if($hasPaidAccess)
                            <div class="soft-surface p-3 mb-3 small" style="background-color: var(--mint-soft); border-color: rgba(46, 196, 182, 0.5); color: var(--ink);">
                                <div class="fw-bold d-flex align-items-center gap-2 mb-1">
                                    <i data-lucide="check-circle-2" style="width:17px;height:17px;color:var(--mint-dark);"></i>
                                    <span>Pembayaran Terkonfirmasi!</span>
                                </div>
                                @if($latestPayment?->paid_at)
                                    <div>Lunas pada {{ $latestPayment->paid_at->translatedFormat('d M Y, H:i') }} WIB.</div>
                                @endif
                            </div>

                            <a href="{{ route('laporan.pdf', $session) }}" class="btn btn-forest btn-lg w-100 mb-2">
                                <i data-lucide="download" style="width:19px;height:19px;"></i>
                                <span>Unduh Laporan PDF Sekarang</span>
                            </a>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-forest w-100">
                                Kembali ke Dashboard
                            </a>
                        @else
                            @if(! $isDokuConfigured)
                                <div class="soft-surface p-3 mb-3 small" style="background-color: var(--sunshine-soft); color: var(--ink);">
                                    <strong>Konfigurasi DOKU Belum Aktif:</strong> Admin belum mengisi <code>DOKU_CLIENT_ID</code> dan <code>DOKU_SECRET_KEY</code> di konfigurasi server.
                                </div>
                            @endif

                            <form method="POST" action="{{ route('laporan.pembayaran.checkout', $session) }}" class="mb-2">
                                @csrf
                                <button type="submit" class="btn btn-forest btn-lg w-100" @if(! $isDokuConfigured) disabled @endif>
                                    <i data-lucide="lock-open" style="width:18px;height:18px;"></i>
                                    <span>Bayar {{ $formattedPrice }} via DOKU</span>
                                </button>
                            </form>

                            <p class="text-center text-secondary mb-3" style="font-size: 0.8rem;">
                                Kamu akan diarahkan ke halaman aman DOKU untuk memilih QRIS, Virtual Account, atau E-Wallet.
                            </p>

                            @if($isPending)
                                <div class="pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                                    <div class="small text-secondary mb-2 text-center">Sudah menyelesaikan pembayaran di halaman DOKU?</div>
                                    <form method="POST" action="{{ route('laporan.pembayaran.cek', $session) }}" class="mb-2">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-forest w-100" @if(! $isDokuConfigured) disabled @endif>
                                            <i data-lucide="refresh-cw" style="width:16px;height:16px;"></i>
                                            <span>Cek Status Pembayaran</span>
                                        </button>
                                    </form>

                                    @if($latestPayment->expires_at)
                                        <div class="text-secondary text-center" style="font-size: 0.78rem;">
                                            Invoice aktif hingga {{ $latestPayment->expires_at->translatedFormat('d M Y, H:i') }} WIB.
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-3 pt-3 border-top d-flex align-items-center justify-content-center gap-2 text-secondary" style="border-color: var(--border-subtle) !important; font-size: 0.8rem;">
                                <i data-lucide="shield-check" style="width:15px;height:15px;color:var(--mint-dark);"></i>
                                <span>
                                    Diproses resmi oleh DOKU
                                    @if(! $isProduction && $isDokuConfigured)
                                        &middot; <strong>Mode Sandbox</strong>
                                    @endif
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
