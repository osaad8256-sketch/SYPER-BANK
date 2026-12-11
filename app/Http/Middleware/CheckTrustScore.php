<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\BehavioralAnalysisService;
use Illuminate\Support\Facades\Auth;

class CheckTrustScore
{
    protected $behavioralService;

    public function __construct(BehavioralAnalysisService $behavioralService)
    {
        $this->behavioralService = $behavioralService;
    }

    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        // جلب بيانات السلوك من الـ Request
        $behaviorData = $request->input('behavior_data', []);

        if (!empty($behaviorData)) {
            $result = $this->behavioralService->calculateTrustScore($user, $behaviorData);

            // إذا كان مستوى المخاطر مرتفع
            if ($result['risk_level'] === 'high') {
                if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'blocked',
                        'message' => 'تم حظر العملية بسبب نشاط مشبوه',
                        'trust_score' => $result['trust_score'],
                        'risk_level' => $result['risk_level'],
                    ], 403);
                }

                return redirect()->back()->with('error', '🚫 تم حظر العملية بسبب نشاط مشبوه');
            }
        }

        return $next($request);
    }
}
