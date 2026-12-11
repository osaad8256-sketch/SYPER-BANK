<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Models\BehavioralProfile;
use App\Models\SecurityLog;
use App\Models\Transaction;
use App\Models\TrustScore;
use App\Models\BehaviorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['wallet', 'transactions', 'behavioralProfile', 'trustScores']);

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
        }

        if ($request->has('role') && $request->role != 'all') {
            $query->where('role', $request->role);
        }

        if ($request->has('status') && $request->status != 'all') {
            $query->where('is_active', $request->status == 'active');
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);

        $stats = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
            'admins' => User::where('role', 'admin')->count(),
            'users' => User::where('role', 'user')->count(),
            'verified' => User::whereNotNull('email_verified_at')->count(),
            'unverified' => User::whereNull('email_verified_at')->count(),
        ];

        return view('admin.users', compact('users', 'stats'));
    }

    /**
     * عرض صفحة تفاصيل المستخدم (مع كل البيانات + تحليل Trust Score)
     */
    public function show($id)
    {
        $user = User::with([
            'wallet',
            'transactions' => function($q) {
                $q->orderBy('created_at', 'desc')->limit(20);
            },
            'behavioralProfile',
            'trustScores' => function($q) {
                $q->orderBy('created_at', 'desc')->limit(30);
            },
            'securityLogs' => function($q) {
                $q->orderBy('created_at', 'desc')->limit(20);
            },
            'behaviorLogs' => function($q) {
                $q->orderBy('created_at', 'desc')->limit(20);
            }
        ])->findOrFail($id);

        // إحصائيات إضافية
        $stats = [
            'total_transactions' => Transaction::where('user_id', $user->id)->count(),
            'completed_transactions' => Transaction::where('user_id', $user->id)->where('status', 'completed')->count(),
            'total_spent' => Transaction::where('user_id', $user->id)->where('type', 'transfer')->sum('amount'),
            'total_received' => Transaction::where('user_id', $user->id)->where('type', 'receive')->sum('amount'),
            'avg_trust_score' => TrustScore::where('user_id', $user->id)->avg('score') ?? 0,
            'trust_trend' => $this->getTrustTrend($user->id),
            'risk_distribution' => [
                'low' => TrustScore::where('user_id', $user->id)->where('risk_level', 'low')->count(),
                'medium' => TrustScore::where('user_id', $user->id)->where('risk_level', 'medium')->count(),
                'high' => TrustScore::where('user_id', $user->id)->where('risk_level', 'high')->count(),
            ],
        ];

        // بيانات الرسم البياني لـ Trust Score
        $chartData = $this->getTrustChartData($user->id);

        // ===== تحليل تفصيلي للـ Trust Score =====
        $trustBreakdown = $this->getTrustBreakdown($user);

        return view('admin.users-show', compact('user', 'stats', 'chartData', 'trustBreakdown'));
    }

    public function edit($id)
    {
        $user = User::with(['wallet'])->findOrFail($id);
        return view('admin.users-edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,user',
            'is_active' => 'nullable|boolean',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->role = $request->role;
        $user->is_active = $request->has('is_active') ? 1 : 0;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        SecurityLog::create([
            'user_id' => auth()->id(),
            'event_type' => 'suspicious_activity',
            'severity' => 'info',
            'description' => 'تم تحديث بيانات المستخدم: ' . $user->email,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.users')->with('success', '✅ تم تحديث بيانات المستخدم بنجاح!');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => true,
            'trust_score_avg' => 50,
        ]);

        Wallet::create([
            'user_id' => $user->id,
            'balance' => 0,
            'currency' => 'EGP',
        ]);

        BehavioralProfile::create([
            'user_id' => $user->id,
            'avg_keystroke_speed' => 40,
            'std_keystroke_speed' => 5,
            'avg_mouse_speed' => 50,
            'std_mouse_speed' => 10,
            'common_devices' => [],
            'common_devices_fingerprints' => [],
            'common_locations' => [],
            'common_login_times' => [],
        ]);

        SecurityLog::create([
            'user_id' => auth()->id(),
            'event_type' => 'suspicious_activity',
            'severity' => 'info',
            'description' => 'تم إنشاء حساب جديد للمستخدم: ' . $user->email . ' (صلاحية: ' . $request->role . ')',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.users')->with('success', '✅ تم إنشاء المستخدم بنجاح!');
    }

    public function toggle($id)
    {
        $user = User::findOrFail($id);

        if ($user->email === 'admin@cyberbank.com' && $user->is_active) {
            return back()->with('error', '❌ لا يمكن تعطيل المشرف الرئيسي!');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        SecurityLog::create([
            'user_id' => auth()->id(),
            'event_type' => 'suspicious_activity',
            'severity' => 'warning',
            'description' => 'تم ' . ($user->is_active ? 'تفعيل' : 'تعطيل') . ' حساب المستخدم: ' . $user->email,
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', '✅ تم ' . ($user->is_active ? 'تفعيل' : 'تعطيل') . ' المستخدم بنجاح!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->email === 'admin@cyberbank.com') {
            return back()->with('error', '❌ لا يمكن حذف المشرف الرئيسي!');
        }

        if ($user->wallet) {
            $user->wallet->delete();
        }

        if ($user->behavioralProfile) {
            $user->behavioralProfile->delete();
        }

        $userEmail = $user->email;
        $user->delete();

        SecurityLog::create([
            'user_id' => auth()->id(),
            'event_type' => 'suspicious_activity',
            'severity' => 'critical',
            'description' => 'تم حذف حساب المستخدم: ' . $userEmail,
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', '✅ تم حذف المستخدم بنجاح!');
    }

    // ===== Private Functions =====

    private function getTrustTrend($userId)
    {
        $lastMonth = TrustScore::where('user_id', $userId)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->avg('score') ?? 0;
        $thisMonth = TrustScore::where('user_id', $userId)
            ->whereMonth('created_at', now()->month)
            ->avg('score') ?? 0;

        return round($thisMonth - $lastMonth, 1);
    }

    private function getTrustChartData($userId)
    {
        $labels = [];
        $scores = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('d/m');
            $avg = TrustScore::where('user_id', $userId)
                ->whereDate('created_at', $date)
                ->avg('score') ?? 0;
            $scores[] = round($avg, 1);
        }

        return [
            'labels' => $labels,
            'scores' => $scores,
        ];
    }

    // ===== تحليل تفصيلي لـ Trust Score للمستخدم =====
    private function getTrustBreakdown($user)
    {
        $profile = $user->behavioralProfile;
        $breakdown = [];

        // 1. سرعة الكتابة
        $avgKeystroke = $profile->avg_keystroke_speed ?? 40;
        $stdKeystroke = $profile->std_keystroke_speed ?? 5;
        $keystrokeScore = $this->calculateMetricScoreFromAvg($avgKeystroke, 40, 5);
        $breakdown['keystroke'] = [
            'name' => 'سرعة الكتابة',
            'icon' => '⌨️',
            'score' => $keystrokeScore,
            'avg' => $avgKeystroke,
            'std' => $stdKeystroke,
            'status' => $keystrokeScore >= 80 ? 'ممتاز' : ($keystrokeScore >= 50 ? 'جيد' : 'ضعيف'),
            'color' => $keystrokeScore >= 80 ? 'text-green-400' : ($keystrokeScore >= 50 ? 'text-yellow-400' : 'text-red-400'),
        ];

        // 2. سرعة الماوس
        $avgMouse = $profile->avg_mouse_speed ?? 50;
        $stdMouse = $profile->std_mouse_speed ?? 10;
        $mouseScore = $this->calculateMetricScoreFromAvg($avgMouse, 50, 10);
        $breakdown['mouse'] = [
            'name' => 'سرعة الماوس',
            'icon' => '🖱️',
            'score' => $mouseScore,
            'avg' => $avgMouse,
            'std' => $stdMouse,
            'status' => $mouseScore >= 80 ? 'ممتاز' : ($mouseScore >= 50 ? 'جيد' : 'ضعيف'),
            'color' => $mouseScore >= 80 ? 'text-green-400' : ($mouseScore >= 50 ? 'text-yellow-400' : 'text-red-400'),
        ];

        // 3. الجهاز
        $deviceCount = count($profile->common_devices ?? []);
        $deviceScore = $deviceCount > 0 ? min(100, 70 + ($deviceCount * 10)) : 40;
        $breakdown['device'] = [
            'name' => 'الجهاز',
            'icon' => '📱',
            'score' => $deviceScore,
            'devices' => $profile->common_devices ?? [],
            'status' => $deviceCount > 0 ? 'معروف' : 'جديد',
            'color' => $deviceCount > 0 ? 'text-green-400' : 'text-yellow-400',
        ];

        // 4. بصمة الجهاز
        $fingerprintCount = count($profile->common_devices_fingerprints ?? []);
        $fingerprintScore = $fingerprintCount > 0 ? min(100, 80 + ($fingerprintCount * 5)) : 30;
        $breakdown['fingerprint'] = [
            'name' => 'بصمة الجهاز',
            'icon' => '🔐',
            'score' => $fingerprintScore,
            'devices' => $profile->common_devices_fingerprints ?? [],
            'status' => $fingerprintCount > 0 ? 'موثوق' : 'جديد',
            'color' => $fingerprintCount > 0 ? 'text-green-400' : 'text-yellow-400',
        ];

        // 5. الموقع الجغرافي
        $locationCount = count($profile->common_locations ?? []);
        $locationScore = $locationCount > 0 ? min(100, 70 + ($locationCount * 10)) : 40;
        $breakdown['location'] = [
            'name' => 'الموقع الجغرافي',
            'icon' => '📍',
            'score' => $locationScore,
            'locations' => $profile->common_locations ?? [],
            'status' => $locationCount > 0 ? 'معروف' : 'جديد',
            'color' => $locationCount > 0 ? 'text-green-400' : 'text-yellow-400',
        ];

        // 6. عدد المعاملات
        $transactionCount = Transaction::where('user_id', $user->id)->count();
        $transactionScore = $transactionCount > 0 ? min(100, 50 + ($transactionCount * 2)) : 30;
        $breakdown['transactions'] = [
            'name' => 'المعاملات',
            'icon' => '💳',
            'score' => $transactionScore,
            'count' => $transactionCount,
            'status' => $transactionCount > 10 ? 'ممتاز' : ($transactionCount > 5 ? 'جيد' : 'قليل'),
            'color' => $transactionCount > 10 ? 'text-green-400' : ($transactionCount > 5 ? 'text-yellow-400' : 'text-red-400'),
        ];

        // 7. متوسط Trust Score
        $avgTrustScore = TrustScore::where('user_id', $user->id)->avg('score') ?? 50;
        $breakdown['overall'] = [
            'name' => 'المتوسط العام',
            'icon' => '📊',
            'score' => round($avgTrustScore, 1),
            'status' => $avgTrustScore >= 80 ? 'ممتاز' : ($avgTrustScore >= 50 ? 'جيد' : 'ضعيف'),
            'color' => $avgTrustScore >= 80 ? 'text-green-400' : ($avgTrustScore >= 50 ? 'text-yellow-400' : 'text-red-400'),
        ];

        return $breakdown;
    }

    private function calculateMetricScoreFromAvg($currentValue, $avgValue, $stdValue)
    {
        $difference = abs($currentValue - $avgValue);
        $maxDifference = $stdValue * 3;

        if ($maxDifference == 0) return 100;

        $score = max(0, 100 - ($difference / $maxDifference * 100));
        return round($score, 1);
    }

    // ===== API Methods =====

    public function apiIndex()
    {
        $users = User::with(['wallet'])->get();
        return response()->json($users);
    }

    public function apiToggle($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        return response()->json([
            'status' => 'success',
            'is_active' => $user->is_active
        ]);
    }
}
