<?php

namespace App\Http\Controllers;

use App\Models\ReportPayment;
use App\Models\TestSession;
use App\Services\DokuPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class ReportPaymentController extends Controller
{
    public function show(Request $request, TestSession $testSession, DokuPaymentService $doku): View|RedirectResponse
    {
        $this->authorizeSession($request, $testSession);

        if (! $testSession->isCompleted()) {
            return redirect()->route('tes.quiz', $testSession);
        }

        $testSession->loadMissing(['result.personalityType', 'user', 'paidReportPayment']);
        $result = $testSession->result;

        if (! $result) {
            return redirect()->route('tes.analisis', $testSession);
        }

        $latestPayment = ReportPayment::query()
            ->where('test_session_id', $testSession->id)
            ->latest('id')
            ->first();

        $snapshot = $result->generated_report_snapshot_json;
        $preferredName = (string) ($snapshot['preferred_name'] ?? $testSession->preferred_name ?? $testSession->user?->name ?? 'Sahabat');

        return view('reports.payment', [
            'session' => $testSession,
            'result' => $result,
            'type' => $result->personalityType,
            'preferredName' => $preferredName,
            'hasPaidAccess' => $testSession->hasPaidPdfAccess(),
            'latestPayment' => $latestPayment,
            'pdfPrice' => $doku->pdfPrice(),
            'isDokuConfigured' => $doku->isConfigured(),
            'isProduction' => $doku->isProduction(),
        ]);
    }

    public function checkout(Request $request, TestSession $testSession, DokuPaymentService $doku): RedirectResponse
    {
        $this->authorizeSession($request, $testSession);

        if (! $testSession->isCompleted()) {
            return redirect()->route('tes.quiz', $testSession);
        }

        $testSession->loadMissing(['result', 'paidReportPayment']);
        if (! $testSession->result) {
            return redirect()->route('tes.analisis', $testSession);
        }

        if ($testSession->hasPaidPdfAccess()) {
            return redirect()->route('laporan.pdf', $testSession);
        }

        try {
            $payment = $doku->createOrReuseCheckout($testSession, $request->user());
        } catch (RuntimeException $exception) {
            return back()->with('swal_error', $exception->getMessage());
        }

        return redirect()->away((string) $payment->doku_payment_url);
    }

    public function callbackReturn(Request $request, TestSession $testSession, DokuPaymentService $doku): RedirectResponse
    {
        $this->authorizeSession($request, $testSession);

        if (! $testSession->isCompleted()) {
            return redirect()->route('tes.quiz', $testSession);
        }

        if ($testSession->hasPaidPdfAccess()) {
            return redirect()->route('laporan.pembayaran.show', $testSession)
                ->with('swal_success', 'Pembayaran berhasil dikonfirmasi! Laporan PDF Anda sudah siap diunduh.');
        }

        $latestPending = ReportPayment::query()
            ->where('test_session_id', $testSession->id)
            ->where('status', ReportPayment::STATUS_PENDING)
            ->latest('id')
            ->first();

        if ($latestPending) {
            $updated = $doku->syncPaymentStatus($latestPending);

            if ($updated->isPaid()) {
                return redirect()->route('laporan.pembayaran.show', $testSession)
                    ->with('swal_success', 'Pembayaran berhasil dikonfirmasi! Laporan PDF Anda sudah siap diunduh.');
            }
        }

        return redirect()->route('laporan.pembayaran.show', $testSession)
            ->with('swal_info', 'Status pembayaran masih menunggu konfirmasi. Jika Anda sudah membayar, klik "Cek Status Pembayaran".');
    }

    public function checkStatus(Request $request, TestSession $testSession, DokuPaymentService $doku): RedirectResponse
    {
        $this->authorizeSession($request, $testSession);

        if (! $testSession->isCompleted()) {
            return redirect()->route('tes.quiz', $testSession);
        }

        if ($testSession->hasPaidPdfAccess()) {
            return redirect()->route('laporan.pembayaran.show', $testSession)
                ->with('swal_success', 'Pembayaran sudah lunas. Anda dapat mengunduh laporan PDF sekarang.');
        }

        $latestPayment = ReportPayment::query()
            ->where('test_session_id', $testSession->id)
            ->latest('id')
            ->first();

        if (! $latestPayment) {
            return back()->with('swal_warning', 'Belum ada transaksi pembayaran untuk sesi ini.');
        }

        $updated = $doku->syncPaymentStatus($latestPayment);

        if ($updated->isPaid()) {
            return back()->with('swal_success', 'Pembayaran berhasil dikonfirmasi! Laporan PDF sekarang dapat diunduh.');
        }

        if ($updated->status === ReportPayment::STATUS_EXPIRED) {
            return back()->with('swal_warning', 'Tautan pembayaran telah kedaluwarsa. Silakan buat pembayaran baru.');
        }

        if ($updated->status === ReportPayment::STATUS_FAILED) {
            return back()->with('swal_error', 'Transaksi pembayaran gagal. Silakan coba lakukan pembayaran ulang.');
        }

        return back()->with('swal_info', 'Pembayaran masih berstatus menunggu (pending). Selesaikan pembayaran di DOKU lalu cek kembali.');
    }

    private function authorizeSession(Request $request, TestSession $testSession): void
    {
        $user = $request->user();
        if (! $user || ($testSession->user_id !== $user->id && ! $user->isAdmin())) {
            abort(403, 'Anda tidak berwenang mengakses pembayaran laporan ini.');
        }
    }
}
