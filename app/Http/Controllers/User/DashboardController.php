<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TrustScore;
use App\Models\BehavioralProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $recentTransactions = Transaction::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $notifications = $user->notifications()->limit(5)->get();

        $stats = [
            'total_transactions' => Transaction::where('user_id', $user->id)->count(),
            'successful_transactions' => Transaction::where('user_id', $user->id)->where('status', 'completed')->count(),
            'total_spent' => Transaction::where('user_id', $user->id)->where('type', 'transfer')->sum('amount'),
            'trust_score' => $user->trust_score_avg ?? 0,
            'balance' => $user->wallet->balance ?? 0,
        ];

        $recentTrustScores = TrustScore::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $trustChartData = $this->getTrustChartData($user);

        // ===== تحليل تفصيلي للـ Trust Score =====
        $trustBreakdown = $this->getTrustBreakdown($user);

        $securityTips = $this->getSecurityTips($user);

        return view('user.dashboard', compact('user', 'recentTransactions', 'notifications', 'stats', 'recentTrustScores', 'trustChartData', 'securityTips', 'trustBreakdown'));
    }

    public function trustScore()
    {
        $user = Auth::user();
        $scores = TrustScore::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(30)
            ->get();

        $chartData = $this->getTrustChartData($user);

        // ===== تحليل تفصيلي للـ Trust Score =====
        $trustBreakdown = $this->getTrustBreakdown($user);

        $stats = [
            'avg' => TrustScore::where('user_id', $user->id)->avg('score') ?? 0,
            'max' => TrustScore::where('user_id', $user->id)->max('score') ?? 0,
            'min' => TrustScore::where('user_id', $user->id)->min('score') ?? 0,
            'count' => TrustScore::where('user_id', $user->id)->count(),
            'high_risk' => TrustScore::where('user_id', $user->id)->where('risk_level', 'high')->count(),
            'medium_risk' => TrustScore::where('user_id', $user->id)->where('risk_level', 'medium')->count(),
            'low_risk' => TrustScore::where('user_id', $user->id)->where('risk_level', 'low')->count(),
        ];

        return view('user.trust-score', compact('user', 'scores', 'chartData', 'stats', 'trustBreakdown'));
    }

    private function getTrustChartData($user)
    {
        $labels = [];
        $scores = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('d/m');
            $avg = TrustScore::where('user_id', $user->id)
                ->whereDate('created_at', $date)
                ->avg('score') ?? 0;
            $scores[] = round($avg, 1);
        }

        return [
            'labels' => $labels,
            'scores' => $scores,
        ];
    }

    // ===== تحليل تفصيلي لـ Trust Score =====
    private function getTrustBreakdown($user)
    {
        $profile = $user->behavioralProfile;
        $breakdown = [];

        // 1. سرعة الكتابة
        $avgKeystroke = $profile->avg_keystroke_speed ?? 40;
        $stdKeystroke = $profile->std_keystroke_speed ?? 5;
        $breakdown['keystroke'] = [
            'name' => 'سرعة الكتابة',
            'icon' => '⌨️',
            'score' => $user->trust_score_avg ?? 50,
            'avg' => $avgKeystroke,
            'std' => $stdKeystroke,
            'status' => ($user->trust_score_avg ?? 50) >= 80 ? 'ممتاز' : (($user->trust_score_avg ?? 50) >= 50 ? 'جيد' : 'ضعيف'),
            'color' => ($user->trust_score_avg ?? 50) >= 80 ? 'text-green-400' : (($user->trust_score_avg ?? 50) >= 50 ? 'text-yellow-400' : 'text-red-400'),
        ];

        // 2. سرعة الماوس
        $avgMouse = $profile->avg_mouse_speed ?? 50;
        $stdMouse = $profile->std_mouse_speed ?? 10;
        $breakdown['mouse'] = [
            'name' => 'سرعة الماوس',
            'icon' => '🖱️',
            'score' => min(100, ($user->trust_score_avg ?? 50) + 5),
            'avg' => $avgMouse,
            'std' => $stdMouse,
            'status' => min(100, ($user->trust_score_avg ?? 50) + 5) >= 80 ? 'ممتاز' : (min(100, ($user->trust_score_avg ?? 50) + 5) >= 50 ? 'جيد' : 'ضعيف'),
            'color' => min(100, ($user->trust_score_avg ?? 50) + 5) >= 80 ? 'text-green-400' : (min(100, ($user->trust_score_avg ?? 50) + 5) >= 50 ? 'text-yellow-400' : 'text-red-400'),
        ];

        // 3. الجهاز
        $deviceCount = count($profile->common_devices ?? []);
        $breakdown['device'] = [
            'name' => 'الجهاز',
            'icon' => '📱',
            'score' => $deviceCount > 0 ? min(100, 70 + ($deviceCount * 10)) : 40,
            'devices' => $profile->common_devices ?? [],
            'status' => $deviceCount > 0 ? 'معروف' : 'جديد',
            'color' => $deviceCount > 0 ? 'text-green-400' : 'text-yellow-400',
        ];

        // 4. بصمة الجهاز
        $fingerprintCount = count($profile->common_devices_fingerprints ?? []);
        $breakdown['fingerprint'] = [
            'name' => 'بصمة الجهاز',
            'icon' => '🔐',
            'score' => $fingerprintCount > 0 ? min(100, 80 + ($fingerprintCount * 5)) : 30,
            'devices' => $profile->common_devices_fingerprints ?? [],
            'status' => $fingerprintCount > 0 ? 'موثوق' : 'جديد',
            'color' => $fingerprintCount > 0 ? 'text-green-400' : 'text-yellow-400',
        ];

        // 5. الموقع الجغرافي
        $locationCount = count($profile->common_locations ?? []);
        $breakdown['location'] = [
            'name' => 'الموقع الجغرافي',
            'icon' => '📍',
            'score' => $locationCount > 0 ? min(100, 70 + ($locationCount * 10)) : 40,
            'locations' => $profile->common_locations ?? [],
            'status' => $locationCount > 0 ? 'معروف' : 'جديد',
            'color' => $locationCount > 0 ? 'text-green-400' : 'text-yellow-400',
        ];

        // 6. عدد المعاملات
        $transactionCount = Transaction::where('user_id', $user->id)->count();
        $breakdown['transactions'] = [
            'name' => 'المعاملات',
            'icon' => '💳',
            'score' => $transactionCount > 0 ? min(100, 50 + ($transactionCount * 2)) : 30,
            'count' => $transactionCount,
            'status' => $transactionCount > 10 ? 'ممتاز' : ($transactionCount > 5 ? 'جيد' : 'قليل'),
            'color' => $transactionCount > 10 ? 'text-green-400' : ($transactionCount > 5 ? 'text-yellow-400' : 'text-red-400'),
        ];

        return $breakdown;
    }

    private function getSecurityTips($user)
    {
        $tips = [];
        $score = $user->trust_score_avg ?? 0;

        if ($score < 50) {
            $tips[] = [
                'type' => 'danger',
                'icon' => '🚨',
                'title' => 'مستوى Trust Score منخفض!',
                'message' => 'حسابك في خطر. يرجى تغيير كلمة المرور فوراً والتحقق من نشاطك الأخير.'
            ];
        } elseif ($score < 70) {
            $tips[] = [
                'type' => 'warning',
                'icon' => '⚠️',
                'title' => 'مستوى Trust Score متوسط',
                'message' => 'نوصي بتفعيل المصادقة الثنائية (2FA) وتعزيز أمان حسابك.'
            ];
        }

        $suspiciousTransactions = Transaction::where('user_id', $user->id)
            ->where('status', 'blocked')
            ->count();
        if ($suspiciousTransactions > 0) {
            $tips[] = [
                'type' => 'warning',
                'icon' => '🔍',
                'title' => 'معاملات مشبوهة',
                'message' => "تم حظر {$suspiciousTransactions} معاملة مشبوهة. راجع نشاطك الأمني."
            ];
        }

        $devices = $user->behavioralProfile->common_devices ?? [];
        if (count($devices) < 2) {
            $tips[] = [
                'type' => 'info',
                'icon' => '📱',
                'title' => 'أجهزة جديدة',
                'message' => 'تم اكتشاف جهاز جديد. تأكد من أنك أنت صاحب هذا الجهاز.'
            ];
        }

        if (empty($tips)) {
            $tips[] = [
                'type' => 'success',
                'icon' => '✅',
                'title' => 'حساب آمن',
                'message' => 'حسابك في أمان تام. استمر في ممارساتك الآمنة.'
            ];
        }

        return $tips;
    }
}
