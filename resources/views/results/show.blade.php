@extends('layouts.app')

@section('title', 'Hasil Tes: ' . $result->result_type_code . ' (' . $type->nickname . ') — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@section('content')
    <!-- Celebratory Family-Colored Full-Bleed Result Subhero -->
    <section class="tk-subhero tk-subhero-{{ $type->family_slug }}">
        <div class="focused-container text-center position-relative" style="z-index: 2;">
            <div class="my-3">
                <img src="{{ $type->illustration_url }}" alt="Ilustrasi {{ $type->type_code }}" width="688" height="757" class="img-fluid rounded-4 shadow-sm" style="max-width: 230px; width: 100%; height: auto;">
            </div>

            <h1 class="tk-subhero-title mt-3 mb-2">
                <span class="tk-highlight-inline">{{ $type->type_code }}</span> {{ $type->nickname }}
            </h1>
            <div class="small text-secondary mb-2">
                Keluarga {{ $type->family_name }} &middot; Pemilik Laporan: <strong>{{ $preferredName }}</strong>
                @if(!empty($type->cognitive_stack))
                    &middot; Urutan alat pikir: <strong>{{ $type->cognitive_stack }}</strong>
                @endif
            </div>
            <p class="text-secondary mb-4" style="max-width: 580px; margin: 0 auto;">{{ $type->short_summary }}</p>

            <!-- Primary CTAs -->
            <div class="d-flex flex-column flex-sm-row flex-wrap justify-content-center gap-3">
                <a href="{{ route('laporan.show', $session) }}" class="btn btn-hero-white">
                    <i data-lucide="book-open" style="width:17px;height:17px;"></i>
                    <span>Baca Pratinjau Laporan (Bagian 1–5)</span>
                </a>
                <a href="{{ route('hasil.story', ['testSession' => $session, 'v' => \App\Support\PublicAsset::mtime(app_path('Services/StoryCardService.php'))]) }}" class="btn btn-forest">
                    <i data-lucide="share-2" style="width:17px;height:17px;"></i>
                    <span>Unduh Kartu Story WA / IG</span>
                </a>
                @if($hasPaidPdfAccess)
                    <a href="{{ route('laporan.pdf', $session) }}" class="btn btn-peach">
                        <i data-lucide="download" style="width:17px;height:17px;"></i>
                        <span>Unduh Laporan PDF</span>
                    </a>
                @else
                    <a href="{{ route('laporan.pembayaran.show', $session) }}" class="btn btn-peach">
                        <i data-lucide="lock" style="width:17px;height:17px;"></i>
                        <span>Unduh Laporan PDF &middot; Rp {{ number_format($pdfPrice, 0, ',', '.') }}</span>
                    </a>
                @endif
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>

    <section class="section-spacing pt-4">
        <div class="focused-container">
            <div class="paper-card p-4 p-md-5 mb-4">
                <!-- Four Dimension Spectrum Bars -->
                <div class="mb-4">
                    <h2 class="h4 mb-3">Spektrum Empat Dimensimu</h2>
                    <x-spectrum-bars :axes="$axes" />

                    @if(count($flexibleAxes) > 0)
                        <div class="soft-surface p-3 mt-3 small" style="background-color: var(--sunshine-soft); border-color: rgba(255, 201, 60, 0.5); color: var(--sunshine-dark);">
                            <strong>Catatan Zona Fleksibel ({{ implode(', ', $flexibleAxes) }}):</strong>
                            Dimensi ini berada dekat titik tengah (selisih di bawah atau sama dengan ambang fleksibel), sehingga kecenderungannya dapat berubah menyesuaikan konteks pekerjaan, keluarga, atau energi harianmu.
                        </div>
                    @endif
                </div>

                <!-- Highlight 2 Strengths + 1 Blindspot -->
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <div class="soft-surface p-3 h-100">
                            <div class="small fw-bold mb-2 d-flex align-items-center gap-2" style="color: var(--mint-dark);">
                                <i data-lucide="award" style="width:16px;height:16px;"></i>
                                <span>Dua Kekuatan Utama</span>
                            </div>
                            @foreach(array_slice($type->strengths_json ?? [], 0, 2) as $strength)
                                <div class="mb-2 last-mb-0">
                                    <div class="fw-semibold small">{{ $strength['title'] ?? '' }}</div>
                                    <div class="small text-secondary">{{ $strength['desc'] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="soft-surface p-3 h-100">
                            <div class="small fw-bold mb-2 d-flex align-items-center gap-2" style="color: var(--coral-dark);">
                                <i data-lucide="lightbulb" style="width:16px;height:16px;"></i>
                                <span>Satu Hal yang Perlu Diperhatikan</span>
                            </div>
                            @php $firstBlindspot = ($type->blindspots_json ?? [])[0] ?? null; @endphp
                            @if($firstBlindspot)
                                <div class="fw-semibold small">{{ $firstBlindspot['title'] ?? '' }}</div>
                                <div class="small text-secondary">{{ $firstBlindspot['desc'] ?? '' }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shareable Story (9:16) & Feed (4:5) Card Preview & Download -->
            @php
                $storyVer = \App\Support\PublicAsset::mtime(app_path('Services/StoryCardService.php'));
                $story9x16Download = route('hasil.story', ['testSession' => $session, 'format' => '9x16', 'v' => $storyVer]);
                $story9x16Preview = route('hasil.story', ['testSession' => $session, 'format' => '9x16', 'preview' => 1, 'v' => $storyVer]);
                $feed4x5Download = route('hasil.story', ['testSession' => $session, 'format' => '4x5', 'v' => $storyVer]);
                $feed4x5Preview = route('hasil.story', ['testSession' => $session, 'format' => '4x5', 'preview' => 1, 'v' => $storyVer]);
            @endphp
            <div id="bagikan-story" class="paper-card p-4 p-md-5 mb-4">
                <div class="row g-4 align-items-center">
                    <div class="col-md-5 text-center">
                        <div class="d-inline-flex gap-2 p-1 rounded-pill mb-3" style="background-color: var(--violet-soft);">
                            <button type="button" class="btn btn-sm rounded-pill btn-forest px-3" data-card-format-btn="9x16">
                                Story 9:16
                            </button>
                            <button type="button" class="btn btn-sm rounded-pill px-3" style="color: var(--violet-dark); background: transparent; border: 0;" data-card-format-btn="4x5">
                                Feed 4:5
                            </button>
                        </div>
                        <div>
                            <a id="storyPreviewLink" href="{{ $story9x16Download }}" title="Klik untuk mengunduh kartu hasil">
                                <img
                                    id="storyPreviewImg"
                                    src="{{ $story9x16Preview }}"
                                    data-preview-story="{{ $story9x16Preview }}"
                                    data-preview-feed="{{ $feed4x5Preview }}"
                                    data-download-story="{{ $story9x16Download }}"
                                    data-download-feed="{{ $feed4x5Download }}"
                                    alt="Pratinjau Kartu Hasil {{ $type->type_code }} untuk {{ $preferredName }}"
                                    class="img-fluid rounded-4 shadow"
                                    style="max-width: 245px; width: 100%; height: auto; aspect-ratio: 9 / 16; object-fit: cover; background-color: var(--violet-soft);"
                                    loading="lazy"
                                >
                            </a>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <span class="badge rounded-pill mb-2 px-3 py-2" style="background-color: var(--sunshine-soft); color: var(--ink); font-weight: 700;">
                            Siap Bagikan · Format 9:16 &amp; 4:5
                        </span>
                        <h2 class="h4 mb-2">Bagikan ke Story WhatsApp, Instagram &amp; Feed</h2>
                        <p class="small text-secondary mb-3">
                            Tersedia dua ukuran siap pakai: <strong>Story 9:16 (1080×1920)</strong> untuk Status WA / IG Story dan <strong>Feed 4:5 (1080×1350)</strong> untuk postingan Feed Instagram. Lengkap dengan namamu, tipe <strong>{{ $type->type_code }} ({{ $type->nickname }})</strong>, empat dimensi, kekuatan utama, dan tipe paling cocok.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ $story9x16Download }}" class="btn btn-peach">
                                <i data-lucide="smartphone" style="width:17px;height:17px;"></i>
                                <span>Unduh Card 9:16</span>
                            </a>
                            <a href="{{ $feed4x5Download }}" class="btn btn-outline-forest">
                                <i data-lucide="image" style="width:17px;height:17px;"></i>
                                <span>Unduh Card 4:5</span>
                            </a>
                            <button
                                type="button"
                                id="shareStoryBtn"
                                class="btn btn-forest"
                                data-story-url="{{ $story9x16Preview }}"
                                data-download-url="{{ $story9x16Download }}"
                                data-file-name="TipeKamu-Story-{{ $type->type_code }}.png"
                                data-type-code="{{ $type->type_code }}"
                                data-share-title="Tipe Kepribadianku: {{ $type->type_code }} ({{ $type->nickname }})"
                                data-share-text="Aku baru saja menyelesaikan tes 16 tipe kepribadian di TipeKamu dan hasilnya {{ $type->type_code }} ({{ $type->nickname }})! Yuk cek tipe kepribadianmu juga."
                            >
                                <i data-lucide="share-2" style="width:17px;height:17px;"></i>
                                <span>Bagikan ke WA / IG</span>
                            </button>
                        </div>
                        <div class="small text-secondary mt-3">
                            Tips: Pilih <strong>9:16</strong> untuk Status WA / IG Story, atau <strong>4:5</strong> untuk postingan Feed agar tidak terpotong.
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center small text-secondary">
                <a href="{{ route('dashboard') }}" class="text-secondary">&larr; Kembali ke Dashboard</a>
                <span class="mx-2">&middot;</span>
                <span>{{ $siteSettings['disclaimer_text'] ?? 'Hasil bersifat reflektif dan non-klinis.' }}</span>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const btn = document.getElementById('shareStoryBtn');
            const previewImg = document.getElementById('storyPreviewImg');
            const previewLink = document.getElementById('storyPreviewLink');
            const formatButtons = document.querySelectorAll('[data-card-format-btn]');

            formatButtons.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    const fmt = tab.dataset.cardFormatBtn === '4x5' ? '4x5' : '9x16';

                    formatButtons.forEach(function (other) {
                        const isActive = other.dataset.cardFormatBtn === fmt;
                        other.classList.toggle('btn-forest', isActive);
                        if (isActive) {
                            other.style.color = '';
                            other.style.background = '';
                        } else {
                            other.style.color = 'var(--violet-dark)';
                            other.style.background = 'transparent';
                        }
                    });

                    if (previewImg) {
                        const nextPreview = fmt === '4x5'
                            ? previewImg.getAttribute('data-preview-feed')
                            : previewImg.getAttribute('data-preview-story');
                        const nextDownload = fmt === '4x5'
                            ? previewImg.getAttribute('data-download-feed')
                            : previewImg.getAttribute('data-download-story');
                        if (nextPreview) {
                            previewImg.src = nextPreview;
                        }
                        previewImg.style.aspectRatio = fmt === '4x5' ? '4 / 5' : '9 / 16';
                        previewImg.style.maxWidth = fmt === '4x5' ? '280px' : '245px';
                        if (previewLink && nextDownload) {
                            previewLink.href = nextDownload;
                        }
                        if (btn && nextPreview && nextDownload) {
                            const code = btn.dataset.typeCode || 'TIPEKAMU';
                            btn.dataset.storyUrl = nextPreview;
                            btn.dataset.downloadUrl = nextDownload;
                            btn.dataset.fileName = fmt === '4x5'
                                ? 'TipeKamu-Feed-4x5-' + code + '.png'
                                : 'TipeKamu-Story-' + code + '.png';
                        }
                    }
                });
            });

            if (!btn) return;

            btn.addEventListener('click', async function () {
                const storyUrl = btn.dataset.storyUrl;
                const downloadUrl = btn.dataset.downloadUrl;
                const fileName = btn.dataset.fileName || 'TipeKamu-Story.png';
                const shareTitle = btn.dataset.shareTitle || 'Hasil TipeKamu';
                const shareText = btn.dataset.shareText || '';

                if (navigator.share && navigator.canShare) {
                    const originalHtml = btn.innerHTML;
                    btn.disabled = true;
                    try {
                        const res = await fetch(storyUrl, { credentials: 'same-origin' });
                        const blob = await res.blob();
                        const file = new File([blob], fileName, { type: 'image/png' });

                        if (navigator.canShare({ files: [file] })) {
                            await navigator.share({
                                title: shareTitle,
                                text: shareText,
                                files: [file],
                            });
                            return;
                        }
                    } catch (err) {
                        if (err && err.name === 'AbortError') {
                            return;
                        }
                    } finally {
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                    }
                }

                window.location.href = downloadUrl;
            });
        })();
    </script>
@endpush
