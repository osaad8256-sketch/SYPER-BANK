<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\SecurityLog;
use App\Models\TrustScore;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'new_users' => User::whereDate('created_at', '>=', Carbon::now()->startOfMonth())->count(),
            'total_transactions' => Transaction::count(),
            'daily_transactions' => Transaction::whereDate('created_at', Carbon::today())->count(),
            'total_amount' => Transaction::where('status', 'completed')->sum('amount'),
            'daily_amount' => Transaction::whereDate('created_at', Carbon::today())->where('status', 'completed')->sum('amount'),
            'avg_trust_score' => TrustScore::avg('score') ?? 0,
            'trust_score_trend' => $this->getTrustScoreTrend(),
            'blocked_transactions' => Transaction::where('status', 'blocked')->count(), // ← ده اللي كان ناقص
        ];

        // بيانات الرسم البياني
        $chartData = $this->getChartData();

        // آخر المعاملات
        $recentTransactions = Transaction::with('user')->orderBy('created_at', 'desc')->limit(10)->get();

        // التنبيهات الأمنية
        $securityAlerts = SecurityLog::where('severity', 'critical')->orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'chartData', 'recentTransactions', 'securityAlerts'));
    }

    private function getChartData()
    {
        $labels = [];
        $transactions = [];
        $amounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('d/m');
            $transactions[] = Transaction::whereDate('created_at', $date)->count();
            $amounts[] = Transaction::whereDate('created_at', $date)->where('status', 'completed')->sum('amount');
        }

        return [
            'labels' => $labels,
            'transactions' => $transactions,
            'amounts' => $amounts,
            'types' => [
                Transaction::where('type', 'transfer')->count(),
                Transaction::where('type', 'bill_pay')->count(),
                Transaction::where('type', 'recharge')->count(),
                Transaction::where('type', 'receive')->count(),
            ],
        ];
    }

    private function getTrustScoreTrend()
    {
        $lastMonth = TrustScore::whereMonth('created_at', Carbon::now()->subMonth()->month)->avg('score') ?? 0;
        $thisMonth = TrustScore::whereMonth('created_at', Carbon::now()->month)->avg('score') ?? 0;

        return round($thisMonth - $lastMonth, 1);
    }
}
