<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Services\BehavioralAnalysisService;
use App\Notifications\TransactionNotification;
use App\Helpers\SettingHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class TransactionController extends Controller
{
    protected $behavioralService;

    public function __construct(BehavioralAnalysisService $behavioralService)
    {
        $this->behavioralService = $behavioralService;
    }

    public function index(Request $request)
    {
        $query = Transaction::where('user_id', Auth::id());

        if ($request->has('type') && $request->type != 'all') {
            $query->where('type', $request->type);
        }

        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(10);

        $stats = [
            'total' => Transaction::where('user_id', Auth::id())->count(),
            'completed' => Transaction::where('user_id', Auth::id())->where('status', 'completed')->count(),
            'pending' => Transaction::where('user_id', Auth::id())->where('status', 'pending')->count(),
            'total_amount' => Transaction::where('user_id', Auth::id())->where('status', 'completed')->sum('amount'),
        ];

        return view('user.transactions.index', compact('transactions', 'stats'));
    }

    public function create()
    {
        return view('user.transactions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'reference' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $wallet = $user->wallet;

        if (!$wallet) {
            return back()->with('error', '❌ لا توجد محفظة مرتبطة بحسابك');
        }

        if ($wallet->balance < $request->amount) {
            return back()->with('error', '❌ الرصيد غير كافٍ. الرصيد المتاح: ' . number_format($wallet->balance, 2) . ' EGP');
        }

        $maxTransfer = SettingHelper::get('max_transfer_amount', 100000);
        if ($request->amount > $maxTransfer) {
            return back()->with('error', '❌ المبلغ يتجاوز الحد الأقصى للتحويل (' . number_format($maxTransfer, 2) . ' EGP)');
        }

        $behaviorData = $this->getBehaviorData($request);
        $analysis = $this->behavioralService->calculateTrustScore($user, $behaviorData);

        if ($analysis['risk_level'] === 'high') {
            $this->behavioralService->logSecurityEvent(
                $user,
                'suspicious_activity',
                'critical',
                'محاولة تحويل بقيمة ' . $request->amount . ' EGP - Trust Score: ' . $analysis['trust_score']
            );
            return back()->with('error', '🚫 تم حظر العملية بسبب نشاط مشبوه. تم إبلاغ فريق الأمان.');
        }

        if ($analysis['risk_level'] === 'medium') {
            session()->put('pending_transaction', [
                'type' => 'transfer',
                'reference' => $request->reference,
                'amount' => $request->amount,
                'description' => $request->description,
                'behavior_data' => $behaviorData,
            ]);

            $this->generateOTP($user);

            $this->behavioralService->logSecurityEvent(
                $user,
                'otp_sent',
                'warning',
                'تم إرسال OTP للتحقق من تحويل بقيمة ' . $request->amount . ' EGP'
            );

            return redirect()->route('transactions.verify-otp')
                ->with('info', '📱 تم إرسال كود التحقق إلى بريدك الإلكتروني');
        }

        return $this->executeTransaction($user, $wallet, $request, $analysis, 'transfer');
    }

    private function executeTransaction($user, $wallet, $request, $analysis, $type)
    {
        DB::beginTransaction();

        try {
            $wallet->balance -= $request->amount;
            $wallet->save();

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'type' => $type,
                'amount' => $request->amount,
                'fee' => SettingHelper::get('transaction_fee', 0),
                'status' => 'completed',
                'reference' => $request->reference ?? $request->account_number ?? 'N/A',
                'description' => $request->description ?? 'عملية بنكية',
                'trust_score' => $analysis['trust_score'],
                'risk_level' => $analysis['risk_level'],
                'ip_address' => $request->ip(),
                'device_fingerprint' => $request->userAgent(),
            ]);

            DB::commit();

            $this->behavioralService->logSecurityEvent(
                $user,
                'suspicious_activity',
                'info',
                'تم تنفيذ تحويل بقيمة ' . $request->amount . ' EGP - Trust Score: ' . $analysis['trust_score']
            );

            try {
                $user->notify(new TransactionNotification(
                    $transaction,
                    '✅ تم تحويل مبلغ ' . number_format($transaction->amount, 2) . ' EGP بنجاح'
                ));
            } catch (\Exception $e) {
                Log::warning('Notification failed: ' . $e->getMessage());
            }

            return redirect()->route('dashboard')->with('success', '✅ تم التحويل بنجاح!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Transaction Error: ' . $e->getMessage());
            return back()->with('error', '❌ حدث خطأ أثناء التحويل. يرجى المحاولة مرة أخرى.');
        }
    }

    public function billPay()
    {
        $billTypes = [
            'electricity' => '⚡ كهرباء',
            'gas' => '🔥 غاز',
            'water' => '💧 مياه',
            'internet' => '🌐 إنترنت',
            'phone' => '📱 تليفون',
        ];
        return view('user.transactions.bill-pay', compact('billTypes'));
    }

    public function payBill(Request $request)
    {
        $request->validate([
            'bill_type' => 'required|string|in:electricity,gas,water,internet,phone',
            'account_number' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $user = Auth::user();
        $wallet = $user->wallet;

        if (!$wallet || $wallet->balance < $request->amount) {
            return back()->with('error', '❌ الرصيد غير كافٍ');
        }

        $behaviorData = $this->getBehaviorData($request);
        $analysis = $this->behavioralService->calculateTrustScore($user, $behaviorData);

        if ($analysis['risk_level'] === 'high') {
            $this->behavioralService->logSecurityEvent(
                $user,
                'suspicious_activity',
                'critical',
                'محاولة دفع فاتورة بقيمة ' . $request->amount . ' EGP'
            );
            return back()->with('error', '🚫 تم حظر العملية بسبب نشاط مشبوه');
        }

        if ($analysis['risk_level'] === 'medium') {
            session()->put('pending_transaction', [
                'type' => 'bill_pay',
                'bill_type' => $request->bill_type,
                'account_number' => $request->account_number,
                'amount' => $request->amount,
                'behavior_data' => $behaviorData,
            ]);
            $this->generateOTP($user);
            return redirect()->route('transactions.verify-otp')
                ->with('info', '📱 تم إرسال كود التحقق إلى بريدك الإلكتروني');
        }

        return $this->executeTransaction($user, $wallet, $request, $analysis, 'bill_pay');
    }

    public function recharge()
    {
        return view('user.transactions.recharge');
    }

    public function doRecharge(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'card_number' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $wallet = $user->wallet;

        if (!$wallet) {
            return back()->with('error', '❌ لا توجد محفظة مرتبطة بحسابك');
        }

        $behaviorData = $this->getBehaviorData($request);
        $analysis = $this->behavioralService->calculateTrustScore($user, $behaviorData);

        if ($analysis['risk_level'] === 'high') {
            return back()->with('error', '🚫 تم حظر العملية');
        }

        if ($analysis['risk_level'] === 'medium') {
            session()->put('pending_transaction', [
                'type' => 'recharge',
                'amount' => $request->amount,
                'card_number' => $request->card_number,
                'behavior_data' => $behaviorData,
            ]);
            $this->generateOTP($user);
            return redirect()->route('transactions.verify-otp')
                ->with('info', '📱 تم إرسال كود التحقق إلى بريدك الإلكتروني');
        }

        DB::beginTransaction();
        try {
            $wallet->balance += $request->amount;
            $wallet->save();

            Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'type' => 'recharge',
                'amount' => $request->amount,
                'fee' => 0,
                'status' => 'completed',
                'reference' => $request->card_number,
                'description' => 'شحن رصيد',
                'trust_score' => $analysis['trust_score'],
                'risk_level' => $analysis['risk_level'],
                'ip_address' => $request->ip(),
                'device_fingerprint' => $request->userAgent(),
            ]);

            DB::commit();

            $this->behavioralService->logSecurityEvent(
                $user,
                'suspicious_activity',
                'info',
                'تم شحن رصيد بقيمة ' . $request->amount . ' EGP'
            );

            return redirect()->route('dashboard')->with('success', '✅ تم شحن الرصيد بنجاح!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Recharge Error: ' . $e->getMessage());
            return back()->with('error', '❌ حدث خطأ أثناء الشحن');
        }
    }

    public function receive()
    {
        return view('user.transactions.receive');
    }

    public function doReceive(Request $request)
    {
        $request->validate([
            'reference' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'sender' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $wallet = $user->wallet;

        if (!$wallet) {
            return back()->with('error', '❌ لا توجد محفظة مرتبطة بحسابك');
        }

        DB::beginTransaction();
        try {
            $wallet->balance += $request->amount;
            $wallet->save();

            Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'type' => 'receive',
                'amount' => $request->amount,
                'fee' => 0,
                'status' => 'completed',
                'reference' => $request->reference,
                'description' => 'استلام حوالة من ' . $request->sender,
                'trust_score' => 95,
                'risk_level' => 'low',
                'ip_address' => $request->ip(),
                'device_fingerprint' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('dashboard')->with('success', '✅ تم استلام الحوالة بنجاح!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Receive Error: ' . $e->getMessage());
            return back()->with('error', '❌ حدث خطأ أثناء استلام الحوالة');
        }
    }

    public function showVerifyOTP()
    {
        if (!session()->has('pending_transaction')) {
            return redirect()->route('dashboard')->with('error', 'لا توجد معاملة معلقة');
        }
        return view('user.transactions.verify-otp');
    }

    public function verifyOTP(Request $request)
    {
        $pending = session()->get('pending_transaction');
        if (!$pending) {
            return redirect()->route('dashboard')->with('error', 'لا توجد معاملة معلقة');
        }

        $request->validate(['otp' => 'required|numeric|digits:6']);

        $user = Auth::user();
        $otpRecord = \App\Models\OtpCode::where('user_id', $user->id)
            ->where('code', $request->otp)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otpRecord) {
            return back()->with('error', '❌ كود التحقق غير صحيح أو منتهي الصلاحية');
        }

        $otpRecord->is_used = true;
        $otpRecord->save();

        $wallet = $user->wallet;
        $analysis = $this->behavioralService->calculateTrustScore($user, $pending['behavior_data']);

        DB::beginTransaction();
        try {
            $transactionData = [
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'amount' => $pending['amount'],
                'fee' => 0,
                'status' => 'completed',
                'trust_score' => $analysis['trust_score'],
                'risk_level' => $analysis['risk_level'],
                'ip_address' => $request->ip(),
                'device_fingerprint' => $request->userAgent(),
            ];

            if ($pending['type'] === 'transfer') {
                $transactionData['type'] = 'transfer';
                $transactionData['reference'] = $pending['reference'];
                $transactionData['description'] = $pending['description'];
                $wallet->balance -= $pending['amount'];
            } elseif ($pending['type'] === 'bill_pay') {
                $transactionData['type'] = 'bill_pay';
                $transactionData['reference'] = $pending['account_number'];
                $transactionData['description'] = 'دفع فاتورة ' . ($pending['bill_type'] ?? '');
                $wallet->balance -= $pending['amount'];
            } elseif ($pending['type'] === 'recharge') {
                $transactionData['type'] = 'recharge';
                $transactionData['reference'] = $pending['card_number'];
                $transactionData['description'] = 'شحن رصيد';
                $wallet->balance += $pending['amount'];
            }

            $wallet->save();
            Transaction::create($transactionData);

            DB::commit();
            session()->forget('pending_transaction');

            $this->behavioralService->logSecurityEvent(
                $user,
                'suspicious_activity',
                'info',
                'تم تنفيذ عملية بعد التحقق من OTP'
            );

            return redirect()->route('dashboard')->with('success', '✅ تم تنفيذ العملية بنجاح!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('OTP Transaction Error: ' . $e->getMessage());
            return back()->with('error', '❌ حدث خطأ أثناء تنفيذ العملية');
        }
    }

    private function getBehaviorData($request)
    {
        return [
            'keystroke_speed' => $request->input('keystroke_speed', 45),
            'keystroke_variance' => $request->input('keystroke_variance', 5),
            'mouse_speed' => $request->input('mouse_speed', 50),
            'mouse_accuracy' => $request->input('mouse_accuracy', 90),
            'device_type' => $request->userAgent(),
            'os' => $this->getOS($request->userAgent()),
            'browser' => $this->getBrowser($request->userAgent()),
            'screen_resolution' => $request->input('screen_resolution', '1920x1080'),
            'timezone' => $request->input('timezone', 'Africa/Cairo'),
            'ip_address' => $request->ip(),
            'location' => 'Egypt, Cairo',
        ];
    }

    private function generateOTP($user)
    {
        $otp = rand(100000, 999999);

        \App\Models\OtpCode::create([
            'user_id' => $user->id,
            'code' => $otp,
            'type' => 'email',
            'expires_at' => now()->addMinutes(5),
            'is_used' => false,
        ]);

        try {
            $siteName = SettingHelper::get('site_name', 'CyberBank');
            $siteEmail = SettingHelper::get('site_email', 'info@cyberbank.com');

            Mail::send('emails.otp', [
                'user' => $user,
                'otp' => $otp,
                'siteName' => $siteName,
            ], function ($message) use ($user, $siteEmail, $siteName) {
                $message->to($user->email, $user->name)
                        ->from($siteEmail, $siteName)
                        ->subject('🔐 كود التحقق - ' . $siteName);
            });

            Log::info("📧 OTP sent to {$user->email}: $otp");

        } catch (\Exception $e) {
            Log::error('OTP Email Error: ' . $e->getMessage());
        }

        return $otp;
    }

    private function getOS($userAgent)
    {
        if (strpos($userAgent, 'Windows') !== false) return 'Windows';
        if (strpos($userAgent, 'Mac') !== false) return 'macOS';
        if (strpos($userAgent, 'Linux') !== false) return 'Linux';
        if (strpos($userAgent, 'Android') !== false) return 'Android';
        if (strpos($userAgent, 'iOS') !== false) return 'iOS';
        return 'Unknown';
    }

    private function getBrowser($userAgent)
    {
        if (strpos($userAgent, 'Chrome') !== false) return 'Chrome';
        if (strpos($userAgent, 'Firefox') !== false) return 'Firefox';
        if (strpos($userAgent, 'Safari') !== false) return 'Safari';
        if (strpos($userAgent, 'Edge') !== false) return 'Edge';
        if (strpos($userAgent, 'Opera') !== false) return 'Opera';
        return 'Unknown';
    }

    // ===== API METHODS =====

    public function apiStore(Request $request)
    {
        $request->validate([
            'reference' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $user = Auth::user();
        $wallet = $user->wallet;

        if (!$wallet || $wallet->balance < $request->amount) {
            return response()->json(['status' => 'error', 'message' => 'الرصيد غير كافٍ'], 400);
        }

        $behaviorData = $this->getBehaviorData($request);
        $analysis = $this->behavioralService->calculateTrustScore($user, $behaviorData);

        if ($analysis['risk_level'] === 'high') {
            return response()->json([
                'status' => 'blocked',
                'message' => 'تم حظر العملية',
                'trust_score' => $analysis['trust_score'],
            ], 403);
        }

        if ($analysis['risk_level'] === 'medium') {
            return response()->json([
                'status' => 'otp_required',
                'message' => 'مطلوب تحقق إضافي',
                'trust_score' => $analysis['trust_score'],
            ], 428);
        }

        DB::beginTransaction();
        try {
            $wallet->balance -= $request->amount;
            $wallet->save();

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'type' => 'transfer',
                'amount' => $request->amount,
                'fee' => 0,
                'status' => 'completed',
                'reference' => $request->reference,
                'description' => $request->description ?? 'تحويل عبر API',
                'trust_score' => $analysis['trust_score'],
                'risk_level' => $analysis['risk_level'],
                'ip_address' => $request->ip(),
                'device_fingerprint' => $request->userAgent(),
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'تم التحويل بنجاح',
                'transaction' => $transaction,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'حدث خطأ'], 500);
        }
    }

    public function apiIndex(Request $request)
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 10));

        return response()->json([
            'status' => 'success',
            'data' => $transactions,
        ]);
    }

    public function exportPDF()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.transactions', compact('transactions'));
        return $pdf->download('transactions-' . now()->format('Y-m-d') . '.pdf');
    }
}
