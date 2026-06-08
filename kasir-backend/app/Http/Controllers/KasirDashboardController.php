<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KasirDashboardController extends Controller
{
    public function getDashboardStats(Request $request)
    {
        try {
            $cashierId = $request->query('cashier_id');
            $today = Carbon::today();
            
            // Total transaksi hari ini
            $totalTransactionsToday = DB::table('transactions')
                ->where('cashier_id', $cashierId)
                ->whereDate('created_at', $today)
                ->count();
            
            // Pendapatan hari ini
            $revenueToday = DB::table('transactions')
                ->where('cashier_id', $cashierId)
                ->whereDate('created_at', $today)
                ->sum('total_amount');
            
            // Produk terjual hari ini
            $productsSold = DB::table('transaction_items')
                ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
                ->where('transactions.cashier_id', $cashierId)
                ->whereDate('transactions.created_at', $today)
                ->sum('transaction_items.quantity');
            
            // Transaksi berhasil
            $successfulTransactions = DB::table('transactions')
                ->where('cashier_id', $cashierId)
                ->whereDate('created_at', $today)
                ->where('status', 'completed')
                ->count();
            
            // Total produk
            $totalProducts = DB::table('products')
                ->where('status', 'active')
                ->count();
            
            // Rata-rata transaksi
            $averageTransaction = $totalTransactionsToday > 0 ? $revenueToday / $totalTransactionsToday : 0;
            
            // Total profit (asumsi 30% profit margin)
            $totalProfit = $revenueToday * 0.3;
            
            // Produk stok rendah
            $lowStockProducts = DB::table('products')
                ->where('stock', '<=', 10)
                ->where('status', 'active')
                ->count();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'totalTransactionsToday' => $totalTransactionsToday,
                    'revenueToday' => $revenueToday,
                    'productsSold' => $productsSold,
                    'averageTransaction' => $averageTransaction,
                    'totalProducts' => $totalProducts,
                    'successfulTransactions' => $successfulTransactions,
                    'totalProfit' => $totalProfit,
                    'lowStockProducts' => $lowStockProducts,
                    'cashierName' => auth()->user()->name
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load dashboard stats',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function getRecentTransactions(Request $request)
    {
        try {
            $cashierId = $request->query('cashier_id');
            $limit = $request->query('limit', 5);
            
            $transactions = DB::table('transactions')
                ->where('cashier_id', $cashierId)
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get(['id', 'total_amount', 'status', 'created_at', 'cashier_name']);
            
            return response()->json([
                'success' => true,
                'data' => $transactions
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load recent transactions',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function getLowStockProducts(Request $request)
    {
        try {
            $threshold = $request->query('threshold', 10);
            
            $products = DB::table('products')
                ->where('stock', '<=', $threshold)
                ->where('status', 'active')
                ->orderBy('stock', 'asc')
                ->get(['id', 'name', 'price', 'stock', 'photo_url', 'category_name']);
            
            return response()->json([
                'success' => true,
                'data' => $products
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load low stock products',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function getRevenueData(Request $request)
    {
        try {
            $cashierId = $request->query('cashier_id');
            $days = $request->query('days', 7);
            
            $revenueData = DB::table('transactions')
                ->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('DAYNAME(created_at) as day'),
                    DB::raw('SUM(total_amount) as revenue')
                )
                ->where('cashier_id', $cashierId)
                ->where('created_at', '>=', Carbon::now()->subDays($days))
                ->groupBy('date', 'day')
                ->orderBy('date', 'asc')
                ->get();
            
            // Format data untuk chart
            $formattedData = $revenueData->map(function ($item) {
                return [
                    'date' => Carbon::parse($item->date)->format('d M'),
                    'day' => $item->day,
                    'day_short' => Carbon::parse($item->date)->format('D'),
                    'revenue' => $item->revenue
                ];
            });
            
            return response()->json([
                'success' => true,
                'data' => $formattedData
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load revenue data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function updateProfile(Request $request)
    {
        try {
            $user = auth()->user();
            
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone' => 'nullable|string|max:20',
                'bio' => 'nullable|string|max:500'
            ]);
            
            $user->update($validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'data' => $user
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}