<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Helpers\SettingHelper;

class MaintenanceMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // التحقق من وضع الصيانة
        if (SettingHelper::isMaintenanceMode()) {
            // استثناء المشرفين
            if (auth()->check() && auth()->user()->role === 'admin') {
                return $next($request);
            }

            // عرض صفحة الصيانة
            return response()->view('errors.maintenance', [
                'message' => SettingHelper::get('maintenance_message', 'جاري تطوير الموقع، نعتذر عن الإزعاج'),
                'expected_time' => SettingHelper::get('maintenance_expected_time', 'قريباً'),
            ], 503);
        }

        return $next($request);
    }
}
