@extends('layouts.app')

@section('page_title', 'شحن الرصيد')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">

    <!-- Header -->
    <div class="flex items-center gap-4 mb-8">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center shadow-lg shadow-purple-500/20">
            <i class="fas fa-plus-circle text-white text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                💳 شحن الرصيد
                @if(Auth::user()->isVerified())
                    <span class="text-blue-400 text-sm" title="✅ حساب موثق">
                        <i class="fas fa-check-circle"></i>
                    </span>
                @endif
            </h1>
            <p class="text-gray-500 text-sm">قم بشحن رصيد محفظتك بسهولة وأمان</p>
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
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-600/30 to-pink-600/30 flex items-center justify-center border border-purple-500/20">
            <i class="fas fa-wallet text-purple-400 text-xl"></i>
        </div>
    </div>

    <!-- Recharge Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <button type="button" onclick="setAmount(100)" class="p-4 rounded-xl bg-gray-800/50 border border-gray-700 hover:border-purple-500/50 transition-all text-center group">
            <p class="text-xl font-bold text-white group-hover:text-purple-400">100</p>
            <p class="text-xs text-gray-500">EGP</p>
        </button>
        <button type="button" onclick="setAmount(500)" class="p-4 rounded-xl bg-gray-800/50 border border-gray-700 hover:border-purple-500/50 transition-all text-center group">
            <p class="text-xl font-bold text-white group-hover:text-purple-400">500</p>
            <p class="text-xs text-gray-500">EGP</p>
        </button>
        <button type="button" onclick="setAmount(1000)" class="p-4 rounded-xl bg-gray-800/50 border border-gray-700 hover:border-purple-500/50 transition-all text-center group">
            <p class="text-xl font-bold text-white group-hover:text-purple-400">1,000</p>
            <p class="text-xs text-gray-500">EGP</p>
        </button>
        <button type="button" onclick="setAmount(5000)" class="p-4 rounded-xl bg-gray-800/50 border border-gray-700 hover:border-purple-500/50 transition-all text-center group">
            <p class="text-xl font-bold text-white group-hover:text-purple-400">5,000</p>
            <p class="text-xs text-gray-500">EGP</p>
        </button>
    </div>

    <!-- Recharge Form -->
    <div class="gradient-card-premium">
        <div class="text-center mb-6">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-purple-600/20 to-pink-600/20 flex items-center justify-center mx-auto border border-purple-500/20">
                <i class="fas fa-credit-card text-purple-400 text-3xl"></i>
            </div>
            <p class="text-gray-400 text-sm mt-3">أدخل بيانات البطاقة لشحن الرصيد</p>
        </div>

        <form action="{{ route('transactions.do-recharge') }}" method="POST">
            @csrf

            <div class="space-y-4">
                <!-- Amount -->
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-2" for="amount">
                        <i class="fas fa-money-bill ml-1"></i> المبلغ المراد شحنه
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

                <!-- Card Number -->
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-2" for="card_number">
                        <i class="fas fa-credit-card ml-1"></i> رقم البطاقة
                    </label>
                    <input class="input-premium" id="card_number" name="card_number" type="text"
                           placeholder="XXXX-XXXX-XXXX-XXXX" value="{{ old('card_number') }}" required>
                    @error('card_number')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- CyberDNA Protection -->
            <div class="mt-6 p-4 rounded-xl bg-gradient-to-r from-purple-600/10 to-pink-600/10 border border-purple-500/20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-purple-600/20 flex items-center justify-center">
                            <i class="fas fa-shield-alt text-purple-400"></i>
                        </div>
                        <div>
                            <p class="text-sm text-white font-medium">🛡️ CyberDNA Protection</p>
                            <p class="text-xs text-gray-500">سيتم تحليل سلوكك الرقمي لحماية عملية الشحن</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        <span class="text-xs text-green-400">نشط</span>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full mt-6 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-4 rounded-xl transition transform hover:scale-[1.01] shadow-lg shadow-purple-500/20 flex items-center justify-center gap-3 text-lg">
                <i class="fas fa-plus-circle"></i>
                شحن الرصيد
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

<script>
    function setAmount(amount) {
        document.getElementById('amount').value = amount;
        document.getElementById('amount').focus();
    }
</script>
@endsection
