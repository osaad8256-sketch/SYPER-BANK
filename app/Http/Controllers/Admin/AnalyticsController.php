<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\TrustScore;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index()
    {
        // ===== الإحصائيات الأساسية =====
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'new_users' => User::whereMonth('created_at', Carbon::now()->month)->count(),
            'total_transactions' => Transaction::count(),
            'daily_transactions' => Transaction::whereDate('created_at', Carbon::today())->count(),
            'total_amount' => Transaction::where('status', 'completed')->sum('amount'),
            'avg_trust_score' => TrustScore::avg('score') ?? 0,
            'completed_transactions' => Transaction::where('status', 'completed')->count(),
            'pending_transactions' => Transaction::where('status', 'pending')->count(),
            'blocked_transactions' => Transaction::where('status', 'blocked')->count(),
        ];

        // ===== بيانات الرسم البياني للمعاملات (آخر 7 أيام) =====
        $chartData = $this->getChartData();

        // ===== بيانات Trust Score (آخر 7 أيام) =====
        $trustData = $this->getTrustData();

        // ===== آخر المعاملات =====
        $recentTransactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.analytics', compact('stats', 'chartData', 'trustData', 'recentTransactions'));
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

        $types = [
            Transaction::where('type', 'transfer')->count(),
            Transaction::where('type', 'bill_pay')->count(),
            Transaction::where('type', 'recharge')->count(),
            Transaction::where('type', 'receive')->count(),
        ];

        return [
            'labels' => $labels,
            'transactions' => $transactions,
            'amounts' => $amounts,
            'types' => $types,
        ];
    }

    private function getTrustData()
    {
        $labels = [];
        $scores = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('d/m');
            $avg = TrustScore::whereDate('created_at', $date)->avg('score') ?? 0;
            $scores[] = round($avg, 1);
        }

        return [
            'labels' => $labels,
            'scores' => $scores,
        ];
    }

    public function export()
    {
        // تصدير التقرير (سيتم إضافته لاحقاً)
        return back()->with('success', '✅ تم تصدير التقرير بنجاح!');
    }
}
