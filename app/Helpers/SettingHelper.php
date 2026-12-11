<?php

namespace App\Helpers;

use App\Models\Setting;

class SettingHelper
{
    protected static $cache = [];

    /**
     * جلب إعداد معين
     */
    public static function get($key, $default = null)
    {
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }

        $setting = Setting::where('key', $key)->first();

        if ($setting) {
            self::$cache[$key] = $setting->value;
            return $setting->value;
        }

        return $default;
    }

    /**
     * تحديث أو إنشاء إعداد
     */
    public static function set($key, $value, $group = 'general')
    {
        $setting = Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );

        self::$cache[$key] = $value;
        return $setting;
    }

    /**
     * جلب إعدادات مجموعة معينة
     */
    public static function getGroup($group)
    {
        $settings = Setting::where('group', $group)->get();
        $result = [];

        foreach ($settings as $setting) {
            $result[$setting->key] = $setting->value;
        }

        return $result;
    }

    /**
     * التحقق من وضع الصيانة
     */
    public static function isMaintenanceMode()
    {
        return self::get('maintenance_mode', 0) == 1;
    }

    /**
     * التحقق من تفعيل التسجيل
     */
    public static function isRegistrationEnabled()
    {
        return self::get('registration_enabled', 1) == 1;
    }

    /**
     * جلب اسم الموقع
     */
    public static function getSiteName()
    {
        return self::get('site_name', 'CyberBank');
    }

    /**
     * جلب اللون الأساسي
     */
    public static function getPrimaryColor()
    {
        return self::get('primary_color', '#2563eb');
    }
}
