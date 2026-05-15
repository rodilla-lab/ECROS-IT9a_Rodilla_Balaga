<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

class EarningsReportController extends Controller
{
   public function index(): \Illuminate\Contracts\View\View
    {
        // 1. REAL-TIME TOTAL REVENUE
        $totalEarnings = \App\Models\Booking::whereIn('status', ['completed', 'active'])
            ->sum('total_price');

        // 2. REAL-TIME MONTHLY GROWTH
        $thisMonthRevenue = \App\Models\Booking::whereIn('status', ['completed', 'active'])
            ->whereMonth('created_at', \Carbon\Carbon::now()->month)
            ->whereYear('created_at', \Carbon\Carbon::now()->year)
            ->sum('total_price');

        $lastMonthRevenue = \App\Models\Booking::whereIn('status', ['completed', 'active'])
            ->whereMonth('created_at', \Carbon\Carbon::now()->subMonth()->month)
            ->whereYear('created_at', \Carbon\Carbon::now()->subMonth()->year)
            ->sum('total_price');

        $monthlyGrowth = 0;
        if ($lastMonthRevenue > 0) {
            $monthlyGrowth = (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100;
        }

        // 3. REAL-TIME ACTIVE USERS
        $activeUsers = \App\Models\User::count();

        // 4. REAL-TIME AVG TRIP VALUE
        $completedBookingsCount = \App\Models\Booking::whereIn('status', ['completed', 'active'])->count();
        $avgTripValue = $completedBookingsCount > 0 ? ($totalEarnings / $completedBookingsCount) : 0;

        // 5. FETCH RECENT TRANSACTIONS FOR THE TABLE (This was missing!)
        $recentTransactions = \App\Models\Booking::with(['user', 'vehicle'])
            ->whereIn('status', ['completed', 'active'])
            ->latest('start_at')
            ->take(10)
            ->get();

        return view('admin.earnings.index', compact(
            'totalEarnings', 
            'monthlyGrowth', 
            'activeUsers', 
            'avgTripValue', 
            'completedBookingsCount',
            'recentTransactions'
        ));
    }
    // ==========================================
    // NEW: CSV Export Logic
    // ==========================================
    public function downloadCsv()
    {
        $transactions = Booking::with(['user', 'vehicle'])
            ->whereIn('status', ['completed', 'active'])
            ->latest('start_at')
            ->get();

        $csvFileName = 'ecros-earnings-report-' . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($transactions) {
            $file = fopen('php://output', 'w');
            
            // Write CSV Headers
            fputcsv($file, ['Reference ID', 'Customer Name', 'Customer Email', 'Vehicle', 'Start Date', 'Amount (PHP)', 'Status']);

            // Write Row Data
            foreach ($transactions as $tx) {
                fputcsv($file, [
                    '#' . substr($tx->id, 0, 8),
                    $tx->user->name ?? 'Deleted User',
                    $tx->user->email ?? 'N/A',
                    $tx->vehicle->name ?? 'Deleted Vehicle',
                    $tx->start_at ? $tx->start_at->format('Y-m-d H:i') : 'N/A',
                    $tx->total_price,
                    ucfirst($tx->status)
                ]);
            }
            fclose($file);
        };

        // Uses Laravel's streamed response to handle large data sets without crashing memory
        return response()->stream($callback, 200, $headers);
    }
}