<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAdmin = Admin::count();
        
        return view('dashboard', compact('totalAdmin'));
    }

    public function getStats()
    {
        try {
            Log::info('Fetching dashboard stats');

            // Total revenue today
            $totalRevenue = Transaction::whereDate('created_at', today())
                ->where('status', 'completed')
                ->sum('total_amount') ?? 0;

            // Total transactions today
            $totalTransactions = Transaction::whereDate('created_at', today())->count() ?? 0;

            // Total active products
            $totalProducts = Product::where('status', 'active')->count() ?? 0;

            // Total users (admin + kasir)
            $totalAdmins = User::whereIn('level', ['super_admin', 'admin', 'kasir'])->count() ?? 0;

            Log::info('Dashboard stats fetched successfully', [
                'totalRevenue' => $totalRevenue,
                'totalTransactions' => $totalTransactions,
                'totalProducts' => $totalProducts,
                'totalAdmins' => $totalAdmins
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'totalRevenue' => (float) $totalRevenue,
                    'totalTransactions' => $totalTransactions,
                    'totalProducts' => $totalProducts,
                    'totalAdmins' => $totalAdmins,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to load dashboard stats: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load dashboard stats',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getRevenueData(Request $request)
    {
        try {
            Log::info('Fetching revenue data', ['days' => $request->get('days', 7)]);

            $days = $request->get('days', 7);
            $revenueData = [];

            for ($i = $days - 1; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $revenue = Transaction::whereDate('created_at', $date)
                    ->where('status', 'completed')
                    ->sum('total_amount') ?? 0;

                $revenueData[] = [
                    'date' => $date->toDateString(),
                    'amount' => (float) $revenue
                ];
            }

            Log::info('Revenue data fetched successfully');

            return response()->json([
                'success' => true,
                'data' => $revenueData
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to load revenue data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load revenue data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getRecentTransactions()
    {
        try {
            Log::info('Fetching recent transactions');

            $transactions = Transaction::with(['customer', 'user'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($transaction) {
                    return [
                        'id' => $transaction->id,
                        'transaction_code' => $transaction->transaction_code ?? 'N/A',
                        'customer_name' => $transaction->customer?->name ?? 'Customer',
                        'total_amount' => (float) ($transaction->total_amount ?? 0),
                        'status' => $transaction->status ?? 'pending',
                        'created_at' => $transaction->created_at?->toISOString() ?? now()->toISOString()
                    ];
                });

            Log::info('Recent transactions fetched successfully', ['count' => $transactions->count()]);

            return response()->json([
                'success' => true,
                'data' => $transactions
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to load recent transactions: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load recent transactions',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function exportReport()
    {
        try {
            Log::info('Exporting dashboard report');

            // Implement export logic here
            // This could generate Excel file using Laravel Excel

            $filename = 'dashboard-report-' . date('Y-m-d') . '.xlsx';
            $downloadUrl = url('storage/exports/' . $filename);

            return response()->json([
                'success' => true,
                'data' => [
                    'download_url' => $downloadUrl
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to export report: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to export report',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

