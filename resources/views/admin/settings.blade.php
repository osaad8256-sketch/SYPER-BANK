@extends('layouts.admin')

@section('page_title', 'إعدادات الموقع')

@section('content')
<div class="space-y-6 fade-in-up">

    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-600/20 to-pink-600/20 flex items-center justify-center">
                <i class="fas fa-cog text-purple-400 text-2xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-white">إعدادات الموقع</h1>
                <p class="text-gray-500 text-sm">تحكم في جميع إعدادات النظام من مكان واحد</p>
            </div>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-white transition">
            <i class="fas fa-arrow-right ml-1"></i> العودة
        </a>
    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="bg-green-600/20 border border-green-600/40 text-green-400 px-4 py-3 rounded-xl">
            <i class="fas fa-check-circle ml-2"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-600/20 border border-red-600/40 text-red-400 px-4 py-3 rounded-xl">
            <i class="fas fa-exclamation-circle ml-2"></i> {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- ===== General Settings ===== -->
            <div class="gradient-card-premium">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-globe text-blue-400"></i> الإعدادات العامة
                </h3>

                <div class="space-y-3">
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">اسم الموقع</label>
                        <input type="text" name="site_name" class="input-premium"
                               value="{{ $general['site_name'] ?? 'CyberBank' }}">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">وصف الموقع</label>
                        <input type="text" name="site_description" class="input-premium"
                               value="{{ $general['site_description'] ?? 'بنك رقمي آمن بتقنية CyberDNA' }}">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">البريد الإلكتروني</label>
                        <input type="email" name="site_email" class="input-premium"
                               value="{{ $general['site_email'] ?? 'info@cyberbank.com' }}">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">رقم الهاتف</label>
                        <input type="text" name="site_phone" class="input-premium"
                               value="{{ $general['site_phone'] ?? '01234567890' }}">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">العنوان</label>
                        <input type="text" name="site_address" class="input-premium"
                               value="{{ $general['site_address'] ?? 'مصر - القاهرة' }}">
                    </div>
                </div>
            </div>

            <!-- ===== Appearance Settings ===== -->
            <div class="gradient-card-premium">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-palette text-purple-400"></i> المظهر
                </h3>

                <div class="space-y-3">
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">اللون الأساسي</label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="primary_color" class="w-12 h-12 rounded-xl cursor-pointer"
                                   value="{{ $appearance['primary_color'] ?? '#2563eb' }}">
                            <input type="text" name="primary_color" class="input-premium flex-1"
                                   value="{{ $appearance['primary_color'] ?? '#2563eb' }}">
                        </div>
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">اللون الثانوي</label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="secondary_color" class="w-12 h-12 rounded-xl cursor-pointer"
                                   value="{{ $appearance['secondary_color'] ?? '#7c3aed' }}">
                            <input type="text" name="secondary_color" class="input-premium flex-1"
                                   value="{{ $appearance['secondary_color'] ?? '#7c3aed' }}">
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                        <span class="text-gray-400 text-sm">الوضع الداكن</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="dark_mode" value="1" class="sr-only peer"
                                   {{ ($appearance['dark_mode'] ?? 1) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-600 rounded-full peer peer-checked:bg-blue-600 transition"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- ===== System Settings ===== -->
            <div class="gradient-card-premium">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-server text-green-400"></i> إعدادات النظام
                </h3>

                <div class="space-y-3">
                    <!-- Maintenance Mode -->
                    <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                        <div>
                            <span class="text-gray-400 text-sm">وضع الصيانة</span>
                            @if(($system['maintenance_mode'] ?? 0) == 1)
                                <span class="block text-xs text-yellow-400">⚠️ الموقع في وضع الصيانة</span>
                            @endif
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="maintenance_mode" value="1" class="sr-only peer"
                                   {{ ($system['maintenance_mode'] ?? 0) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-600 rounded-full peer peer-checked:bg-red-600 transition"></div>
                        </label>
                    </div>

                    <!-- Maintenance Message -->
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">رسالة الصيانة</label>
                        <input type="text" name="maintenance_message" class="input-premium"
                               value="{{ $system['maintenance_message'] ?? 'جاري تطوير الموقع، نعتذر عن الإزعاج' }}">
                    </div>

                    <!-- Expected Time -->
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">الوقت المتوقع للانتهاء</label>
                        <input type="text" name="maintenance_expected_time" class="input-premium"
                               value="{{ $system['maintenance_expected_time'] ?? 'خلال ساعات' }}">
                    </div>

                    <!-- Registration -->
                    <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                        <span class="text-gray-400 text-sm">تفعيل التسجيل</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="registration_enabled" value="1" class="sr-only peer"
                                   {{ ($system['registration_enabled'] ?? 1) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-600 rounded-full peer peer-checked:bg-green-600 transition"></div>
                        </label>
                    </div>

                    <!-- Transaction Fee -->
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">رسوم المعاملة (%)</label>
                        <input type="number" name="transaction_fee" class="input-premium" step="0.01"
                               value="{{ $system['transaction_fee'] ?? 0 }}">
                    </div>

                    <!-- Max Transfer -->
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">الحد الأقصى للتحويل</label>
                        <input type="number" name="max_transfer_amount" class="input-premium"
                               value="{{ $system['max_transfer_amount'] ?? 100000 }}">
                    </div>
                </div>
            </div>

            <!-- ===== Security Settings ===== -->
            <div class="gradient-card-premium">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-shield-alt text-red-400"></i> إعدادات الأمان
                </h3>

                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                        <span class="text-gray-400 text-sm">تفعيل CyberDNA</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="cyberdna_enabled" value="1" class="sr-only peer"
                                   {{ ($security['cyberdna_enabled'] ?? 1) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-600 rounded-full peer peer-checked:bg-blue-600 transition"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                        <span class="text-gray-400 text-sm">طلب OTP</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="otp_required" value="1" class="sr-only peer"
                                   {{ ($security['otp_required'] ?? 1) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-600 rounded-full peer peer-checked:bg-yellow-600 transition"></div>
                        </label>
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">حد Trust Score للمخاطر</label>
                        <input type="number" name="trust_score_threshold" class="input-premium" min="0" max="100"
                               value="{{ $security['trust_score_threshold'] ?? 50 }}">
                        <p class="text-gray-500 text-xs mt-1">القيم الأقل من هذا الحد تعتبر عالية المخاطر</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- ===== Buttons ===== -->
        <div class="flex flex-wrap gap-4 mt-6">
            <button type="submit" class="btn-premium-primary inline-flex items-center justify-center px-8 py-3">
                <i class="fas fa-save ml-2"></i> حفظ الإعدادات
            </button>
            <button type="button" onclick="confirmReset()" class="px-6 py-3 rounded-xl bg-red-600/20 text-red-400 hover:bg-red-600/30 hover:text-red-300 transition border border-red-500/20 inline-flex items-center justify-center">
                <i class="fas fa-undo ml-2"></i> إعادة تعيين
            </button>
            <a href="{{ route('admin.dashboard') }}" class="px-6 py-3 rounded-xl bg-white/5 text-gray-300 hover:text-white hover:bg-white/10 transition inline-flex items-center justify-center">
                <i class="fas fa-arrow-right ml-2"></i> العودة
            </a>
        </div>

    </form>

    <!-- ===== Reset Form ===== -->
    <form id="resetForm" action="{{ route('admin.settings.reset') }}" method="POST" style="display: none;">
        @csrf
    </form>

</div>

<script>
function confirmReset() {
    if (confirm('⚠️ هل أنت متأكد من إعادة تعيين جميع الإعدادات إلى القيم الافتراضية؟')) {
        document.getElementById('resetForm').submit();
    }
}
</script>
@endsection
