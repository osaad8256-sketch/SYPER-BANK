<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Helpers\SettingHelper;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $general = SettingHelper::getGroup('general');
        $appearance = SettingHelper::getGroup('appearance');
        $system = SettingHelper::getGroup('system');
        $security = SettingHelper::getGroup('security');

        return view('admin.settings', compact('general', 'appearance', 'system', 'security'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'nullable|string|max:255',
            'site_description' => 'nullable|string|max:500',
            'site_email' => 'nullable|email',
            'site_phone' => 'nullable|string|max:20',
            'site_address' => 'nullable|string|max:255',
            'primary_color' => 'nullable|string|max:20',
            'secondary_color' => 'nullable|string|max:20',
            'dark_mode' => 'nullable|boolean',
            'maintenance_mode' => 'nullable|boolean',
            'maintenance_message' => 'nullable|string|max:500',
            'maintenance_expected_time' => 'nullable|string|max:100',
            'registration_enabled' => 'nullable|boolean',
            'transaction_fee' => 'nullable|numeric|min:0',
            'max_transfer_amount' => 'nullable|numeric|min:0',
            'cyberdna_enabled' => 'nullable|boolean',
            'otp_required' => 'nullable|boolean',
            'trust_score_threshold' => 'nullable|numeric|min:0|max:100',
        ]);

        // تحديث الإعدادات
        SettingHelper::set('site_name', $request->site_name ?? 'CyberBank', 'general');
        SettingHelper::set('site_description', $request->site_description ?? 'بنك رقمي آمن', 'general');
        SettingHelper::set('site_email', $request->site_email ?? 'info@cyberbank.com', 'general');
        SettingHelper::set('site_phone', $request->site_phone ?? '01234567890', 'general');
        SettingHelper::set('site_address', $request->site_address ?? 'مصر - القاهرة', 'general');

        SettingHelper::set('primary_color', $request->primary_color ?? '#2563eb', 'appearance');
        SettingHelper::set('secondary_color', $request->secondary_color ?? '#7c3aed', 'appearance');
        SettingHelper::set('dark_mode', $request->dark_mode ?? 1, 'appearance');

        SettingHelper::set('maintenance_mode', $request->maintenance_mode ?? 0, 'system');
        SettingHelper::set('maintenance_message', $request->maintenance_message ?? 'جاري تطوير الموقع، نعتذر عن الإزعاج', 'system');
        SettingHelper::set('maintenance_expected_time', $request->maintenance_expected_time ?? 'خلال ساعات', 'system');
        SettingHelper::set('registration_enabled', $request->registration_enabled ?? 1, 'system');
        SettingHelper::set('transaction_fee', $request->transaction_fee ?? 0, 'system');
        SettingHelper::set('max_transfer_amount', $request->max_transfer_amount ?? 100000, 'system');

        SettingHelper::set('cyberdna_enabled', $request->cyberdna_enabled ?? 1, 'security');
        SettingHelper::set('otp_required', $request->otp_required ?? 1, 'security');
        SettingHelper::set('trust_score_threshold', $request->trust_score_threshold ?? 50, 'security');

        return redirect()->route('admin.settings')
            ->with('success', '✅ تم تحديث إعدادات الموقع بنجاح!');
    }

    public function reset()
    {
        $defaults = [
            'site_name' => 'CyberBank',
            'site_description' => 'بنك رقمي آمن بتقنية CyberDNA',
            'site_email' => 'info@cyberbank.com',
            'site_phone' => '01234567890',
            'site_address' => 'مصر - القاهرة',
            'primary_color' => '#2563eb',
            'secondary_color' => '#7c3aed',
            'dark_mode' => 1,
            'maintenance_mode' => 0,
            'maintenance_message' => 'جاري تطوير الموقع، نعتذر عن الإزعاج',
            'maintenance_expected_time' => 'خلال ساعات',
            'registration_enabled' => 1,
            'transaction_fee' => 0,
            'max_transfer_amount' => 100000,
            'cyberdna_enabled' => 1,
            'otp_required' => 1,
            'trust_score_threshold' => 50,
        ];

        foreach ($defaults as $key => $value) {
            SettingHelper::set($key, $value);
        }

        return redirect()->route('admin.settings')
            ->with('success', '✅ تم إعادة تعيين الإعدادات إلى القيم الافتراضية!');
    }
}
