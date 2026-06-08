<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function getTransactions(Request $request)
    {
        try {
            $query = Transaction::with(['customer', 'user']);

            // Apply date filters
            if ($request->period === 'custom' && $request->start_date && $request->end_date) {
                $query->whereBetween('created_at', [
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59'
                ]);
            } else {
                $this->applyPeriodFilter($query, $request->period);
            }

            // Apply status filter
            if ($request->status !== 'all') {
                $query->where('status', $request->status);
            }

            // Get stats
            $stats = $this->getStats($query);

            // Get paginated transactions
            $transactions = $query->orderBy('created_at', 'desc')
                ->paginate(10)
                ->through(function ($transaction) {
                    return [
                        'id' => $transaction->id,
                        'transaction_code' => $transaction->transaction_code,
                        'customer_name' => $transaction->customer?->name ?? 'Customer',
                        'cashier_name' => $transaction->user?->name,
                        'total_amount' => $transaction->total_amount,
                        'status' => $transaction->status,
                        'created_at' => $transaction->created_at
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'stats' => $stats,
                    'transactions' => $transactions
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load transactions'
            ], 500);
        }
    }

    private function applyPeriodFilter($query, $period)
    {
        $today = Carbon::today();

        switch ($period) {
            case 'today':
                $query->whereDate('created_at', $today);
                break;
            case 'yesterday':
                $query->whereDate('created_at', $today->subDay());
                break;
            case 'week':
                $query->whereBetween('created_at', [
                    $today->subDays(7)->startOfDay(),
                    $today->endOfDay()
                ]);
                break;
            case 'month':
                $query->whereBetween('created_at', [
                    $today->firstOfMonth()->startOfDay(),
                    $today->endOfDay()
                ]);
                break;
        }
    }

    private function getStats($query)
    {
        $totalRevenue = (clone $query)->where('status', 'completed')->sum('total_amount');
        $totalTransactions = (clone $query)->count();
        $successfulTransactions = (clone $query)->where('status', 'completed')->count();
        $averageTransaction = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        return [
            'totalRevenue' => $totalRevenue,
            'totalTransactions' => $totalTransactions,
            'averageTransaction' => $averageTransaction,
            'successfulTransactions' => $successfulTransactions
        ];
    }

    public function exportReport(Request $request)
    {
        try {
            // Implement Excel export using Laravel Excel
            // This is a simplified version

            $filename = 'laporan-penjualan-' . date('Y-m-d') . '.xlsx';
            $downloadUrl = url('storage/exports/' . $filename);

            return response()->json([
                'success' => true,
                'data' => [
                    'download_url' => $downloadUrl
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export report'
            ], 500);
        }
    }
}