<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalClients = Client::count();
        $totalInvoices = Invoice::count();

        $amountColumn = Schema::hasColumn('invoices', 'total_amount')
            ? 'total_amount'
            : (Schema::hasColumn('invoices', 'amount') ? 'amount' : null);

        $hasStatus = Schema::hasColumn('invoices', 'status');
        $hasDueDate = Schema::hasColumn('invoices', 'due_date');
        $today = now()->toDateString();

        $overdueQuery = Invoice::query();
        if ($hasStatus) {
            $overdueQuery->where('status', '!=', 'paid')
                ->where(function ($q) use ($hasDueDate, $today) {
                    $q->where('status', 'overdue');
                    if ($hasDueDate) {
                        $q->orWhereDate('due_date', '<', $today);
                    }
                });
        } elseif ($hasDueDate) {
            $overdueQuery->whereDate('due_date', '<', $today);
        } else {
            $overdueQuery->whereRaw('1 = 0');
        }

        $paidInvoicesCount = $hasStatus
            ? Invoice::where('status', 'paid')->count()
            : 0;

        $overdueInvoicesCount = $overdueQuery->count();

        $unpaidInvoicesCount = $hasStatus
            ? Invoice::whereIn('status', ['sent', 'unpaid', 'pending'])
                ->when($hasDueDate, fn ($q) => $q->where(function ($sub) use ($today) {
                    $sub->whereNull('due_date')->orWhereDate('due_date', '>=', $today);
                }))
                ->count()
            : max(0, $totalInvoices - $paidInvoicesCount - $overdueInvoicesCount);

        $totalRevenue = $amountColumn
            ? (float) Invoice::sum($amountColumn)
            : 0.0;

        $paidAmount = ($amountColumn && $hasStatus)
            ? (float) Invoice::where('status', 'paid')->sum($amountColumn)
            : 0.0;

        $outstandingAmount = ($amountColumn && $hasStatus)
            ? (float) Invoice::where('status', '!=', 'paid')->sum($amountColumn)
            : max(0.0, $totalRevenue - $paidAmount);

        $recentInvoices = Invoice::with('client')
            ->latest()
            ->take(5)
            ->get();

        $recentClients = Client::latest()
            ->take(4)
            ->get();

        return view('dashboard', compact(
            'totalClients',
            'totalInvoices',
            'paidInvoicesCount',
            'overdueInvoicesCount',
            'unpaidInvoicesCount',
            'totalRevenue',
            'paidAmount',
            'outstandingAmount',
            'recentInvoices',
            'recentClients',
            'amountColumn',
            'hasStatus'
        ));
    }
}