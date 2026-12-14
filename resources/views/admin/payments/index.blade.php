@extends('layouts.admin')

@section('title', 'Pembayaran PDF (DOKU)')
@section('breadcrumb', 'Admin / Pembayaran PDF')
@section('breadcrumb_mobile', 'Admin / Transaksi')
@section('page_title', 'Transaksi Pembayaran PDF (DOKU)')
@section('page_title_mobile', 'Pembayaran PDF')

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="tk-kpi-tile">
                <div class="small text-secondary">Total Transaksi Lunas</div>
                <div class="h3 fw-bold mb-0">{{ number_format($paidCount) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="tk-kpi-tile">
                <div class="small text-secondary">Total Pendapatan PDF</div>
                <div class="h3 fw-bold mb-0" style="color: var(--violet);">Rp {{ number_format($paidRevenue, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="tk-kpi-tile">
                <div class="small text-secondary">Menunggu Pembayaran</div>
                <div class="h3 fw-bold mb-0">{{ number_format($pendingCount) }}</div>
            </div>
        </div>
    </div>

    <div class="paper-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.payments.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-editorial" placeholder="Cari invoice, channel, nama, atau email...">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-editorial">
                    <option value="">Semua Status</option>
                    <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Lunas (paid)</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Menunggu (pending)</option>
                    <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>Kedaluwarsa (expired)</option>
                    <option value="failed" {{ $status === 'failed' ? 'selected' : '' }}>Gagal (failed)</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-forest btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-forest btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="paper-card p-3 p-md-4">
        <div class="table-responsive tk-responsive-table">
            <table class="table align-middle mb-0">
                <thead class="small text-secondary">
                    <tr>
                        <th>Invoice</th>
                        <th>Pengguna</th>
                        <th>Tipe</th>
                        <th>Nominal</th>
                        <th>Channel</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th class="text-end">Sesi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <td data-label="Invoice" class="tk-cell-span-4 tk-order-5 small font-monospace fw-semibold">{{ $pay->invoice_number }}</td>
                            <td data-label="Pengguna" class="tk-cell-span-4 tk-order-1">
                                <div class="fw-semibold">{{ $pay->user?->name ?? '-' }}</div>
                                <div class="small text-secondary">{{ $pay->user?->email ?? '' }}</div>
                            </td>
                            <td data-label="Tipe" class="tk-cell-span-2 tk-cell-end tk-order-6">
                                @if($pay->testSession?->result)
                                    <span class="badge-editorial">{{ $pay->testSession->result->result_type_code }}</span>
                                @else
                                    <span class="small text-muted">-</span>
                                @endif
                            </td>
                            <td data-label="Nominal" class="tk-cell-span-3 tk-order-3 fw-semibold">{{ $pay->formattedAmount() }}</td>
                            <td data-label="Channel" class="tk-cell-span-3 tk-order-4 small text-secondary">{{ $pay->formattedPaymentChannel() }}</td>
                            <td data-label="Status" class="tk-cell-span-2 tk-cell-end tk-order-2 small">
                                @if($pay->status === 'paid')
                                    <span class="badge rounded-pill" style="background-color: var(--mint-soft); color: var(--ink);">Lunas</span>
                                @elseif($pay->status === 'pending')
                                    <span class="badge rounded-pill" style="background-color: var(--sunshine-soft); color: var(--ink);">Pending</span>
                                @else
                                    <span class="badge rounded-pill" style="background-color: var(--coral-soft); color: var(--ink);">{{ $pay->status }}</span>
                                @endif
                            </td>
                            <td data-label="Waktu" class="tk-cell-inline tk-order-7 small text-secondary">{{ ($pay->paid_at ?? $pay->created_at)?->translatedFormat('d M Y, H:i') }}</td>
                            <td data-label="Aksi" class="text-end tk-cell-actions tk-order-8">
                                @if($pay->testSession)
                                    <div class="d-inline-flex flex-wrap align-items-center justify-content-end gap-2">
                                        <a href="{{ route('admin.test-sessions.show', $pay->testSession) }}" class="btn btn-outline-forest btn-sm">Detail</a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">Belum ada transaksi pembayaran PDF.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $payments->onEachSide(1)->links('components.pagination-numbers') }}</div>
    </div>
@endsection
