<?php

namespace App\Http\Controllers;

use App\Models\Attraction;
use App\Models\Ticket;
use App\Models\SecurityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class TicketController extends Controller
{
    public function create($attractionId)
    {
        $attraction = Attraction::findOrFail($attractionId);
        return view('tickets.create', compact('attraction'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'attraction_id' => 'required|exists:attractions,id',
            'visit_date' => 'required|date|after:today',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $attraction = Attraction::findOrFail($request->attraction_id);
        $totalPrice = $attraction->price * $request->quantity;

        // ===== CyberDNA Security Check =====
        $riskScore = $this->calculateRiskScore();
        $riskLevel = $this->getRiskLevel($riskScore);

        // تسجيل سجل الأمان
        SecurityLog::create([
            'user_id' => Auth::id(),
            'session_id' => Session::getId(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'device_type' => $this->getDeviceType($request->userAgent()),
            'browser' => $this->getBrowser($request->userAgent()),
            'risk_score' => $riskScore,
            'risk_level' => $riskLevel,
            'behavior_data' => json_encode([
                'action' => 'booking_ticket',
                'attraction' => $attraction->name,
                'quantity' => $request->quantity,
                'total_price' => $totalPrice,
            ]),
            'is_suspicious' => $riskScore > 70,
            'action' => 'ticket_booking',
        ]);

        // إذا كان الخطر عالي، نطلب تحقق إضافي
        if ($riskScore > 70) {
            return redirect()->route('tickets.verify', ['attraction_id' => $attraction->id])
                ->with('warning', '🛡️ Suspicious activity detected! Please verify your identity.');
        }

        // إنشاء التذكرة
        $ticket = Ticket::create([
            'user_id' => Auth::id(),
            'attraction_id' => $attraction->id,
            'ticket_reference' => Ticket::generateReference(),
            'qr_code' => Ticket::generateQRCode(),
            'visit_date' => $request->visit_date,
            'visit_time' => $request->visit_time ?? null,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'is_paid' => false,
            'is_used' => false,
        ]);

        return redirect()->route('tickets.payment', $ticket)
            ->with('success', '🎫 Ticket created! Please complete payment.');
    }

    public function payment(Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id()) {
            abort(403);
        }

        $riskScore = $this->calculateRiskScore();
        $riskLevel = $this->getRiskLevel($riskScore);

        return view('tickets.payment', compact('ticket', 'riskScore', 'riskLevel'));
    }

    public function processPayment(Request $request, Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id()) {
            abort(403);
        }

        // محاكاة الدفع
        $ticket->update([
            'is_paid' => true,
            'status' => 'confirmed',
        ]);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', '✅ Payment successful! Your ticket is ready.');
    }

    public function show(Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('tickets.show', compact('ticket'));
    }

    public function verify($attractionId)
    {
        $attraction = Attraction::findOrFail($attractionId);
        return view('tickets.verify', compact('attraction'));
    }

    public function verifySubmit(Request $request)
    {
        $request->validate([
            'attraction_id' => 'required|exists:attractions,id',
            'verification_code' => 'required|string',
        ]);

        // التحقق من الكود (مبسط)
        if ($request->verification_code === '123456') {
            return redirect()->route('tickets.create', $request->attraction_id)
                ->with('success', '✅ Identity verified! You can now book tickets.');
        }

        return back()->with('error', '❌ Invalid verification code. Please try again.');
    }

    // ===== دوال CyberDNA =====
    private function calculateRiskScore()
    {
        $score = 0;
        $user = Auth::user();
        $lastLog = SecurityLog::where('user_id', $user->id)->latest()->first();

        // 1. IP Address Check
        if ($lastLog && $lastLog->ip_address !== request()->ip()) {
            $score += 20;
        }

        // 2. Device Check
        if ($lastLog && $lastLog->user_agent !== request()->userAgent()) {
            $score += 25;
        }

        // 3. Time Check (الوقت غير المعتاد)
        $hour = now()->hour;
        if ($hour < 5 || $hour > 22) {
            $score += 15;
        }

        // 4. Rapid Activity
        $recentActivity = SecurityLog::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subMinutes(5))
            ->count();
        if ($recentActivity > 3) {
            $score += 20;
        }

        // 5. Failed Attempts
        $failedAttempts = SecurityLog::where('user_id', $user->id)
            ->where('action', 'failed_login')
            ->where('created_at', '>=', now()->subHours(1))
            ->count();
        if ($failedAttempts > 3) {
            $score += 20;
        }

        return min($score, 100);
    }

    private function getRiskLevel($score)
    {
        if ($score >= 70) return 'critical';
        if ($score >= 50) return 'high';
        if ($score >= 25) return 'medium';
        return 'low';
    }

    private function getDeviceType($userAgent)
    {
        if (str_contains($userAgent, 'Mobile')) return 'Mobile';
        if (str_contains($userAgent, 'Tablet')) return 'Tablet';
        return 'Desktop';
    }

    private function getBrowser($userAgent)
    {
        if (str_contains($userAgent, 'Chrome')) return 'Chrome';
        if (str_contains($userAgent, 'Firefox')) return 'Firefox';
        if (str_contains($userAgent, 'Safari')) return 'Safari';
        if (str_contains($userAgent, 'Edge')) return 'Edge';
        return 'Other';
    }
}
