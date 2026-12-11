@extends('layouts.app')

@section('page_title', 'تحويل أموال')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">

    <!-- Header -->
    <div class="flex items-center gap-4 mb-8">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center shadow-lg shadow-blue-500/20">
            <i class="fas fa-paper-plane text-white text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                💸 تحويل أموال
                @if(Auth::user()->isVerified())
                    <span class="text-blue-400 text-sm" title="✅ حساب موثق">
                        <i class="fas fa-check-circle"></i>
                    </span>
                @endif
            </h1>
            <p class="text-gray-500 text-sm">أرسل الأموال إلى حساب آخر بسرعة وأمان</p>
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
            <p class="text-gray-400 text-sm">الرصيد المتاح للتحويل</p>
            <p class="text-2xl font-bold text-white">
                {{ number_format(auth()->user()->wallet->balance ?? 0, 2) }}
                <span class="text-sm text-gray-500">EGP</span>
            </p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600/30 to-purple-600/30 flex items-center justify-center border border-blue-500/20">
            <i class="fas fa-wallet text-blue-400 text-xl"></i>
        </div>
    </div>

    <!-- Transfer Form -->
    <div class="gradient-card-premium">
        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <div class="space-y-4">
                <!-- Recipient -->
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-2" for="reference">
                        <i class="fas fa-user ml-1"></i> رقم الحساب المستلم
                    </label>
                    <input class="input-premium" id="reference" name="reference" type="text"
                           placeholder="أدخل رقم الحساب" value="{{ old('reference') }}" required>
                    @error('reference')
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
                    <div class="flex gap-2 mt-2 flex-wrap">
                        <button type="button" onclick="setAmount(100)" class="text-xs px-3 py-1 rounded-lg bg-white/5 text-gray-400 hover:text-white hover:bg-white/10 transition">100</button>
                        <button type="button" onclick="setAmount(500)" class="text-xs px-3 py-1 rounded-lg bg-white/5 text-gray-400 hover:text-white hover:bg-white/10 transition">500</button>
                        <button type="button" onclick="setAmount(1000)" class="text-xs px-3 py-1 rounded-lg bg-white/5 text-gray-400 hover:text-white hover:bg-white/10 transition">1,000</button>
                        <button type="button" onclick="setAmount(5000)" class="text-xs px-3 py-1 rounded-lg bg-white/5 text-gray-400 hover:text-white hover:bg-white/10 transition">5,000</button>
                        <button type="button" onclick="setMaxAmount()" class="text-xs px-3 py-1 rounded-lg bg-blue-600/20 text-blue-400 hover:bg-blue-600/30 transition">الحد الأقصى</button>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-2" for="description">
                        <i class="fas fa-pen ml-1"></i> ملاحظات (اختياري)
                    </label>
                    <textarea class="input-premium" id="description" name="description" rows="3"
                              placeholder="أضف ملاحظات حول عملية التحويل">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- CyberDNA Protection -->
            <div class="mt-6 p-4 rounded-xl bg-gradient-to-r from-blue-600/10 to-purple-600/10 border border-blue-500/20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-600/20 flex items-center justify-center">
                            <i class="fas fa-shield-alt text-blue-400"></i>
                        </div>
                        <div>
                            <p class="text-sm text-white font-medium">🛡️ CyberDNA Protection</p>
                            <p class="text-xs text-gray-500">سيتم تحليل سلوكك الرقمي لحماية عملية التحويل</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        <span class="text-xs text-green-400">نشط</span>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full mt-6 btn-premium-primary text-lg inline-flex items-center justify-center gap-2">
                <i class="fas fa-paper-plane"></i>
                تنفيذ التحويل
            </button>

            <!-- Cancel Link -->
            <div class="text-center mt-4">
                <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-400 text-sm transition">
                    <i class="fas fa-arrow-right ml-1"></i> العودة إلى الرئيسية
                </a>
            </div>
        </form>
    </div>

    <!-- Quick Info -->
    <div class="grid grid-cols-2 gap-3 mt-4">
        <div class="gradient-card-premium p-3 text-center">
            <p class="text-xs text-gray-500">الحد الأقصى للتحويل</p>
            <p class="text-sm font-bold text-white">{{ number_format(100000, 0) }} EGP</p>
        </div>
        <div class="gradient-card-premium p-3 text-center">
            <p class="text-xs text-gray-500">رسوم التحويل</p>
            <p class="text-sm font-bold text-green-400">0.00 EGP</p>
        </div>
    </div>

</div>

<script>
    function setAmount(amount) {
        document.getElementById('amount').value = amount;
        document.getElementById('amount').focus();
    }

    function setMaxAmount() {
        const balance = {{ auth()->user()->wallet->balance ?? 0 }};
        document.getElementById('amount').value = balance;
        document.getElementById('amount').focus();
    }
</script>
@endsection
