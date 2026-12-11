@extends('layouts.app')

@section('page_title', 'استلام حوالات')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">

    <!-- Header -->
    <div class="flex items-center gap-4 mb-8">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-lg shadow-amber-500/20">
            <i class="fas fa-download text-white text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                📥 استلام حوالات
                @if(Auth::user()->isVerified())
                    <span class="text-blue-400 text-sm" title="✅ حساب موثق">
                        <i class="fas fa-check-circle"></i>
                    </span>
                @endif
            </h1>
            <p class="text-gray-500 text-sm">استلم حوالاتك من أي مكان بسرعة وأمان</p>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('error'))
        <div class="bg-red-600/20 border border-red-600/40 text-red-400 px-4 py-3 rounded-xl mb-4 flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-lg"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-600/20 border border-green-600/40 text-green-400 px-4 py-3 rounded-xl mb-4 flex items-center gap-3">
            <i class="fas fa-check-circle text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Balance Card -->
    <div class="gradient-card-premium mb-6 p-4 flex items-center justify-between">
        <div>
            <p class="text-gray-400 text-sm">الرصيد الحالي</p>
            <p class="text-2xl font-bold text-white">
                {{ number_format(auth()->user()->wallet->balance ?? 0, 2) }}
                <span class="text-sm text-gray-500">EGP</span>
            </p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-600/30 to-orange-600/30 flex items-center justify-center border border-amber-500/20">
            <i class="fas fa-wallet text-amber-400 text-xl"></i>
        </div>
    </div>

    <!-- Receive Form -->
    <div class="gradient-card-premium">
        <div class="text-center mb-6">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-amber-600/20 to-orange-600/20 flex items-center justify-center mx-auto border border-amber-500/20">
                <i class="fas fa-money-bill-wave text-amber-400 text-3xl"></i>
            </div>
            <p class="text-gray-400 text-sm mt-3">أدخل بيانات الحوالة لاستلامها</p>
        </div>

        <form action="{{ route('transactions.do-receive') }}" method="POST">
            @csrf

            <div class="space-y-4">
                <!-- Reference -->
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-2" for="reference">
                        <i class="fas fa-hashtag ml-1"></i> رقم الحوالة
                    </label>
                    <input class="input-premium" id="reference" name="reference" type="text"
                           placeholder="أدخل رقم الحوالة" value="{{ old('reference') }}" required>
                    @error('reference')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sender -->
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-2" for="sender">
                        <i class="fas fa-user ml-1"></i> اسم المرسل
                    </label>
                    <input class="input-premium" id="sender" name="sender" type="text"
                           placeholder="أدخل اسم المرسل" value="{{ old('sender') }}" required>
                    @error('sender')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Amount -->
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-2" for="amount">
                        <i class="fas fa-money-bill ml-1"></i> المبلغ
                    </label>
                    <div class="relative">
                        <input class="input-premium" id="amount" name="amount" type="number" step="0.01"
                               placeholder="أدخل المبلغ" value="{{ old('amount') }}" required>
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-bold">EGP</span>
                    </div>
                    @error('amount')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- CyberDNA Protection -->
            <div class="mt-6 p-4 rounded-xl bg-gradient-to-r from-amber-600/10 to-orange-600/10 border border-amber-500/20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-amber-600/20 flex items-center justify-center">
                            <i class="fas fa-shield-alt text-amber-400"></i>
                        </div>
                        <div>
                            <p class="text-sm text-white font-medium">🛡️ CyberDNA Protection</p>
                            <p class="text-xs text-gray-500">سيتم تحليل سلوكك الرقمي لحماية عملية الاستلام</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        <span class="text-xs text-green-400">نشط</span>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full mt-6 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white font-bold py-4 rounded-xl transition transform hover:scale-[1.01] shadow-lg shadow-amber-500/20 flex items-center justify-center gap-3 text-lg">
                <i class="fas fa-download"></i>
                استلام الحوالة
            </button>

            <!-- Cancel Link -->
            <div class="text-center mt-4">
                <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-400 text-sm transition">
                    <i class="fas fa-arrow-right ml-1"></i> العودة إلى الرئيسية
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
