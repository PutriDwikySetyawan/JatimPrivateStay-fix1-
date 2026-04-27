<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $start = (string) $request->query('start', '');
        $end = (string) $request->query('end', '');
        $settledStatuses = [
            Booking::STATUS_APPROVED,
            Booking::STATUS_ONGOING,
            Booking::STATUS_COMPLETED,
            Booking::STATUS_LEGACY_CONFIRMED,
        ];

        $transactionsQuery = Booking::query()
            ->with(['property:id,name', 'user:id,name'])
            ->whereIn('status', $settledStatuses);

        if ($start !== '') {
            $transactionsQuery->whereDate('created_at', '>=', $start);
        }

        if ($end !== '') {
            $transactionsQuery->whereDate('created_at', '<=', $end);
        }

        $transactions = $transactionsQuery
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $allPaidTransactions = Booking::query()
            ->whereIn('status', $settledStatuses);

        $totalRevenue = (float) $allPaidTransactions->sum('subtotal');
        $totalAdminCommission = (float) $allPaidTransactions->sum('service_fee');
        $totalTransactions = (int) $allPaidTransactions->count();
        $paidTransactions = $totalTransactions;
        $pendingTransactions = (int) Booking::query()
            ->where('status', Booking::STATUS_PENDING)
            ->count();

        $filteredSubtotal = (float) (clone $transactionsQuery)->sum('subtotal');
        $filteredCommission = (float) (clone $transactionsQuery)->sum('service_fee');
        $filteredGrandTotal = $filteredSubtotal + $filteredCommission;

        return view('admin.transaction.report', [
            'transactions' => $transactions,
            'filters' => [
                'start' => $start,
                'end' => $end,
            ],
            'stats' => [
                'total_revenue' => $totalRevenue,
                'total_admin_commission' => $totalAdminCommission,
                'total_transactions' => $totalTransactions,
                'paid_transactions' => $paidTransactions,
                'pending_transactions' => $pendingTransactions,
                'filtered_subtotal' => $filteredSubtotal,
                'filtered_commission' => $filteredCommission,
                'filtered_grand_total' => $filteredGrandTotal,
            ],
        ]);
    }
}
