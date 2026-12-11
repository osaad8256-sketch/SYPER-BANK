@extends('layouts.app')

@section('page_title', 'الملف الشخصي')

@section('content')
<div class="max-w-2xl mx-auto fade-in-up">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600/20 to-purple-600/20 flex items-center justify-center">
            <i class="fas fa-user-cog text-blue-400 text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white">الملف الشخصي</h1>
            <p class="text-gray-500 text-sm">تحديث بياناتك الشخصية</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-600/20 border border-green-600/40 text-green-400 px-4 py-3 rounded-xl mb-4">
            <i class="fas fa-check-circle ml-2"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-600/20 border border-red-600/40 text-red-400 px-4 py-3 rounded-xl mb-4">
            <i class="fas fa-exclamation-circle ml-2"></i> {{ session('error') }}
        </div>
    @endif

    <!-- ===== Update Profile Form ===== -->
    <div class="gradient-card-premium">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="space-y-4">
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">الاسم</label>
                    <input class="input-premium" name="name" type="text" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">البريد الإلكتروني</label>
                    <input class="input-premium" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">رقم الهاتف</label>
                    <input class="input-premium" name="phone" type="text" value="{{ old('phone', $user->phone) }}">
                    @error('phone')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="btn-premium-primary flex-1">
                    <i class="fas fa-save ml-2"></i> تحديث
                </button>
                <a href="{{ route('dashboard') }}" class="flex-1 px-4 py-3 rounded-xl bg-white/5 text-gray-300 hover:text-white hover:bg-white/10 transition text-center">
                    إلغاء
                </a>
            </div>
        </form>
    </div>

    <!-- ===== Logout All Devices ===== -->
    <div class="mt-6 p-4 rounded-xl bg-red-600/10 border border-red-500/20">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <h4 class="text-white font-bold text-sm">🔐 تسجيل الخروج من جميع الأجهزة</h4>
                <p class="text-gray-400 text-xs mt-1">سيتم تسجيل خروجك من جميع الأجهزة المتصلة</p>
            </div>
            <form action="{{ route('logout-all-devices') }}" method="POST"
                  onsubmit="return confirm('⚠️ هل أنت متأكد من تسجيل الخروج من جميع الأجهزة؟');">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl bg-red-600/20 text-red-400 hover:bg-red-600/30 transition text-sm whitespace-nowrap">
                    <i class="fas fa-sign-out-alt ml-1"></i> تسجيل الخروج من الكل
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
