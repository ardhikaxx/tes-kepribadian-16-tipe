<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReportPayment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentManagementController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $query = ReportPayment::query()
            ->with([
                'user:id,name,email,phone',
                'testSession:id,session_uuid',
                'testSession.result:id,test_session_id,result_type_code',
            ]);

        if (in_array($status, [
            ReportPayment::STATUS_PAID,
            ReportPayment::STATUS_PENDING,
            ReportPayment::STATUS_EXPIRED,
            ReportPayment::STATUS_FAILED,
        ], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('payment_channel', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search): void {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $payments = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(15)->withQueryString();

        $paidCount = ReportPayment::query()->where('status', ReportPayment::STATUS_PAID)->count();
        $paidRevenue = (int) ReportPayment::query()->where('status', ReportPayment::STATUS_PAID)->sum('amount');
        $pendingCount = ReportPayment::query()->where('status', ReportPayment::STATUS_PENDING)->count();

        return view('admin.payments.index', [
            'payments' => $payments,
            'status' => $status,
            'search' => $search,
            'paidCount' => $paidCount,
            'paidRevenue' => $paidRevenue,
            'pendingCount' => $pendingCount,
        ]);
    }
}
