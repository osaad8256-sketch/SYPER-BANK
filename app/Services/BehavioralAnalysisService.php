<?php

namespace App\Services;

use App\Models\User;
use App\Models\BehaviorLog;
use App\Models\BehavioralProfile;
use App\Models\TrustScore;
use App\Models\SecurityLog;
use App\Notifications\TrustScoreAlert;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class BehavioralAnalysisService
{
    /**
     * حساب Trust Score للمستخدم
     */
    public function calculateTrustScore(User $user, array $behaviorData): array
    {
        // جلب من Cache
        $cacheKey = 'trust_score_' . $user->id . '_' . session()->getId();

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        // 1. جلب الملف السلوكي
        $profile = $this->getOrCreateProfile($user);

        // 2. حساب الدرجات لكل مقياس
        $scores = [];

        // سرعة الكتابة
        if (isset($behaviorData['keystroke_speed']) && $profile->avg_keystroke_speed) {
            $scores['keystroke'] = $this->calculateMetricScore(
                $behaviorData['keystroke_speed'],
                $profile->avg_keystroke_speed,
                $profile->std_keystroke_speed ?? 5
            );
        }

        // سرعة الماوس
        if (isset($behaviorData['mouse_speed']) && $profile->avg_mouse_speed) {
            $scores['mouse'] = $this->calculateMetricScore(
                $behaviorData['mouse_speed'],
                $profile->avg_mouse_speed,
                $profile->std_mouse_speed ?? 10
            );
        }

        // الجهاز
        if (isset($behaviorData['device_type'])) {
            $scores['device'] = $this->checkDeviceMatch(
                $behaviorData['device_type'],
                $profile->common_devices ?? []
            );
        }

        // ===== Device Fingerprinting =====
        if (isset($behaviorData['device_fingerprint'])) {
            $scores['fingerprint'] = $this->checkFingerprintMatch(
                $behaviorData['device_fingerprint'],
                $profile->common_devices_fingerprints ?? []
            );

            // تسجيل الجهاز الجديد
            if ($scores['fingerprint'] < 70) {
                $user->addDeviceFingerprint($behaviorData['device_fingerprint']);
            }
        }

        // الموقع الجغرافي (محسّن)
        if (isset($behaviorData['location'])) {
            $scores['location'] = $this->checkLocationMatch(
                $behaviorData['location'],
                $profile->common_locations ?? []
            );
        }

        // ===== تحليل ML (إذا كان متاحاً) =====
        $mlResult = $this->analyzeWithML($behaviorData);
        if ($mlResult && isset($mlResult['anomaly'])) {
            $scores['ml'] = $mlResult['anomaly'] == 1 ? 90 : 30;
        }

        // 3. حساب Trust Score الكلي
        $totalScore = empty($scores) ? 50 : array_sum($scores) / count($scores);
        $totalScore = round($totalScore, 2);

        // 4. تحديد مستوى المخاطر
        $riskLevel = $this->determineRiskLevel($totalScore);

        // 5. تسجيل الـ Trust Score
        TrustScore::create([
            'user_id' => $user->id,
            'session_id' => session()->getId(),
            'score' => $totalScore,
            'risk_level' => $riskLevel,
            'triggered_action' => $this->determineAction($riskLevel),
        ]);

        // 6. تحديث متوسط Trust Score للمستخدم
        $this->updateUserTrustScore($user);

        // 7. تسجيل السلوك
        $this->logBehavior($user, $behaviorData, $totalScore);

        // 8. تسجيل الأمان في حالة المخاطر العالية
        if ($riskLevel === 'high') {
            $this->logSecurityEvent($user, 'suspicious_activity', 'critical', 'تم اكتشاف نشاط مشبوه - Trust Score: ' . $totalScore);
        }

        // 9. إرسال إشعار عند انخفاض Trust Score
        if ($riskLevel === 'high' || $riskLevel === 'medium') {
            try {
                $user->notify(new TrustScoreAlert($totalScore, $riskLevel));
            } catch (\Exception $e) {
                Log::warning('Trust Score notification failed: ' . $e->getMessage());
            }
        }

        $result = [
            'trust_score' => $totalScore,
            'risk_level' => $riskLevel,
            'action' => $this->determineAction($riskLevel),
            'details' => $scores,
        ];

        // تخزين في Cache لمدة 5 دقائق
        Cache::put($cacheKey, $result, 300);

        return $result;
    }

    /**
     * حساب درجة مقياس معين
     */
    private function calculateMetricScore($currentValue, $avgValue, $stdValue): float
    {
        $difference = abs($currentValue - $avgValue);
        $maxDifference = $stdValue * 3;

        if ($maxDifference == 0) {
            return 100;
        }

        $score = max(0, 100 - ($difference / $maxDifference * 100));
        return round($score, 2);
    }

    /**
     * التحقق من تطابق الجهاز
     */
    private function checkDeviceMatch($currentDevice, array $commonDevices): float
    {
        if (empty($commonDevices)) {
            return 50;
        }

        return in_array($currentDevice, $commonDevices) ? 100 : 30;
    }

    /**
     * التحقق من تطابق بصمة الجهاز (Device Fingerprinting)
     */
    private function checkFingerprintMatch($currentFingerprint, array $knownFingerprints): float
    {
        if (empty($knownFingerprints)) {
            return 50; // مستخدم جديد
        }
        return in_array($currentFingerprint, $knownFingerprints) ? 100 : 40;
    }

    /**
     * التحقق من تطابق الموقع الجغرافي (محسّن)
     */
    private function checkLocationMatch($currentLocation, array $commonLocations): float
    {
        if (empty($commonLocations)) {
            return 50; // مستخدم جديد
        }

        // تحقق من تطابق الموقع بالضبط
        if (in_array($currentLocation, $commonLocations)) {
            return 100;
        }

        // تحقق من الموقع التقريبي (نفس البلد)
        $currentCountry = explode(',', $currentLocation)[0] ?? '';
        foreach ($commonLocations as $location) {
            $country = explode(',', $location)[0] ?? '';
            if ($currentCountry === $country) {
                return 70; // نفس البلد لكن مدينة مختلفة
            }
        }

        return 30; // بلد مختلف
    }

    /**
     * تحديد مستوى المخاطر
     */
    private function determineRiskLevel(float $score): string
    {
        if ($score >= 80) {
            return 'low';
        } elseif ($score >= 50) {
            return 'medium';
        } else {
            return 'high';
        }
    }

    /**
     * تحديد الإجراء المناسب
     */
    private function determineAction(string $riskLevel): string
    {
        return match($riskLevel) {
            'low' => 'allow',
            'medium' => 'otp',
            'high' => 'block',
            default => 'allow',
        };
    }

    /**
     * الحصول على أو إنشاء ملف سلوكي
     */
    private function getOrCreateProfile(User $user): BehavioralProfile
    {
        $profile = BehavioralProfile::where('user_id', $user->id)->first();

        if (!$profile) {
            $profile = BehavioralProfile::create([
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
        }

        return $profile;
    }

    /**
     * تحديث متوسط Trust Score للمستخدم
     */
    private function updateUserTrustScore(User $user): void
    {
        $avgScore = TrustScore::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->avg('score');

        $user->trust_score_avg = round($avgScore ?? 50, 2);
        $user->save();
    }

    /**
     * تسجيل بيانات السلوك
     */
    private function logBehavior(User $user, array $data, float $score): void
    {
        BehaviorLog::create([
            'user_id' => $user->id,
            'session_id' => session()->getId(),
            'keystroke_speed' => $data['keystroke_speed'] ?? null,
            'keystroke_variance' => $data['keystroke_variance'] ?? null,
            'mouse_speed' => $data['mouse_speed'] ?? null,
            'mouse_accuracy' => $data['mouse_accuracy'] ?? null,
            'device_type' => $data['device_type'] ?? null,
            'os' => $data['os'] ?? null,
            'browser' => $data['browser'] ?? null,
            'screen_resolution' => $data['screen_resolution'] ?? null,
            'timezone' => $data['timezone'] ?? null,
            'ip_address' => $data['ip_address'] ?? request()->ip(),
            'location' => $data['location'] ?? null,
            'login_time' => now(),
        ]);
    }

    /**
     * تسجيل حدث أمني
     */
    public function logSecurityEvent(User $user, string $type, string $severity, string $description): void
    {
        SecurityLog::create([
            'user_id' => $user->id,
            'event_type' => $type,
            'severity' => $severity,
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }

    /**
     * تحديث الملف السلوكي للمستخدم
     */
    public function updateProfile(User $user): void
    {
        $logs = BehaviorLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        if ($logs->count() < 5) {
            return;
        }

        $profile = $this->getOrCreateProfile($user);

        $avgKeystrokeSpeed = $logs->avg('keystroke_speed');
        $stdKeystrokeSpeed = $this->calculateStdDev($logs->pluck('keystroke_speed')->filter()->toArray());
        $avgMouseSpeed = $logs->avg('mouse_speed');
        $stdMouseSpeed = $this->calculateStdDev($logs->pluck('mouse_speed')->filter()->toArray());

        // جلب الأجهزة والبصمات
        $commonDevices = $this->getCommonDevices($user);
        $commonFingerprints = $this->getCommonFingerprints($user);

        $profile->update([
            'avg_keystroke_speed' => $avgKeystrokeSpeed ?? $profile->avg_keystroke_speed,
            'std_keystroke_speed' => $stdKeystrokeSpeed ?? $profile->std_keystroke_speed,
            'avg_mouse_speed' => $avgMouseSpeed ?? $profile->avg_mouse_speed,
            'std_mouse_speed' => $stdMouseSpeed ?? $profile->std_mouse_speed,
            'common_devices' => $commonDevices,
            'common_devices_fingerprints' => $commonFingerprints,
            'common_locations' => $this->getCommonLocations($user),
            'last_updated' => now(),
        ]);
    }

    /**
     * حساب الانحراف المعياري
     */
    private function calculateStdDev(array $values): float
    {
        $count = count($values);
        if ($count < 2) return 0;

        $mean = array_sum($values) / $count;
        $variance = array_reduce($values, function($carry, $val) use ($mean) {
            return $carry + pow($val - $mean, 2);
        }, 0) / ($count - 1);

        return sqrt($variance);
    }

    /**
     * جلب الأجهزة الأكثر استخداماً
     */
    private function getCommonDevices(User $user): array
    {
        return BehaviorLog::where('user_id', $user->id)
            ->whereNotNull('device_type')
            ->selectRaw('device_type, count(*) as count')
            ->groupBy('device_type')
            ->orderBy('count', 'desc')
            ->limit(3)
            ->pluck('device_type')
            ->toArray();
    }

    /**
     * جلب بصمات الأجهزة الأكثر استخداماً
     */
    private function getCommonFingerprints(User $user): array
    {
        $fingerprints = BehaviorLog::where('user_id', $user->id)
            ->whereNotNull('device_fingerprint')
            ->selectRaw('device_fingerprint, count(*) as count')
            ->groupBy('device_fingerprint')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->pluck('device_fingerprint')
            ->toArray();

        // إذا كان الملف السلوكي يحتوي على بصمات مسجلة
        $profile = $user->behavioralProfile;
        if ($profile && $profile->common_devices_fingerprints) {
            $existingFingerprints = $profile->common_devices_fingerprints;
            foreach ($existingFingerprints as $fp) {
                if (!in_array($fp, $fingerprints)) {
                    $fingerprints[] = $fp;
                }
            }
        }

        return $fingerprints;
    }

    /**
     * جلب المواقع الأكثر استخداماً
     */
    private function getCommonLocations(User $user): array
    {
        return BehaviorLog::where('user_id', $user->id)
            ->whereNotNull('location')
            ->selectRaw('location, count(*) as count')
            ->groupBy('location')
            ->orderBy('count', 'desc')
            ->limit(3)
            ->pluck('location')
            ->toArray();
    }

    /**
     * جلب الموقع من IP (استخدام API خارجي)
     */
    public function getLocationFromIP($ip): string
    {
        try {
            // استخدام ip-api.com (مجاني)
            $response = Http::timeout(3)->get("http://ip-api.com/json/{$ip}");

            if ($response->successful()) {
                $data = $response->json();
                if ($data && $data['status'] === 'success') {
                    return $data['city'] . ', ' . $data['country'];
                }
            }
        } catch (\Exception $e) {
            Log::warning('Location API Error: ' . $e->getMessage());
        }

        return 'Unknown, Unknown';
    }

    /**
     * تحليل السلوك باستخدام Machine Learning
     */
    private function analyzeWithML(array $behaviorData): ?array
    {
        try {
            $response = Http::timeout(2)->post('http://localhost:5000/analyze', [
                'features' => [
                    $behaviorData['keystroke_speed'] ?? 45,
                    $behaviorData['mouse_speed'] ?? 50,
                    $behaviorData['keystroke_variance'] ?? 5,
                ]
            ]);

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::warning('ML Service unavailable: ' . $e->getMessage());
        }

        return null;
    }
}
