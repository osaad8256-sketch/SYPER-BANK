<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helpers\SettingHelper;

class SettingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // جلب إعدادات الموقع من قاعدة البيانات
        $siteName = SettingHelper::get('site_name', 'CyberBank');
        $siteDescription = SettingHelper::get('site_description', 'بنك رقمي آمن');
        $primaryColor = SettingHelper::get('primary_color', '#2563eb');
        $secondaryColor = SettingHelper::get('secondary_color', '#7c3aed');
        $darkMode = SettingHelper::get('dark_mode', 1);

        // تخزين الإعدادات في Config عشان تبقى متاحة في كل الموقع
        config(['app.name' => $siteName]);
        config(['app.description' => $siteDescription]);
        config(['app.primary_color' => $primaryColor]);
        config(['app.secondary_color' => $secondaryColor]);
        config(['app.dark_mode' => $darkMode]);

        // مشاركة الإعدادات مع جميع الـ Views
        view()->share('siteSettings', [
            'name' => $siteName,
            'description' => $siteDescription,
            'primary_color' => $primaryColor,
            'secondary_color' => $secondaryColor,
            'dark_mode' => $darkMode,
        ]);
    }
}
