<?php

namespace App\Http\Controllers;

use App\Services\BehavioralAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BehaviorController extends Controller
{
    protected $behavioralService;

    public function __construct(BehavioralAnalysisService $behavioralService)
    {
        $this->behavioralService = $behavioralService;
    }

    public function collect(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $behaviorData = $request->all();

        // تحديث الملف السلوكي للمستخدم
        $this->behavioralService->updateProfile($user);

        return response()->json([
            'status' => 'success',
            'message' => 'Behavior data collected successfully'
        ]);
    }

    public function getProfile(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $profile = $user->behavioralProfile;

        return response()->json([
            'status' => 'success',
            'data' => $profile,
        ]);
    }
}
