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
            <h1 class="text-2xl font-bold text-white">تحويل أموال</h1>
            <p class="text-gray-400 text-sm">أرسل الأموال إلى حساب آخر بسرعة وأمان</p>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Balance Card -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-6 mb-6 shadow-xl shadow-blue-500/10">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-blue-100 text-sm">الرصيد المتاح</p>
                <p class="text-3xl font-bold text-white mt-1">
                    {{ number_format(auth()->user()->wallet->balance ?? 0, 2) }}
                    <span class="text-sm text-blue-200">EGP</span>
                </p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur flex items-center justify-center">
                <i class="fas fa-wallet text-white text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-[#1a1f2e] rounded-2xl p-6 border border-gray-700/50">
        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <!-- Recipient -->
            <div class="mb-5">
                <label class="block text-gray-300 text-sm font-medium mb-2">رقم الحساب المستلم</label>
                <div class="relative">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <i class="fas fa-user"></i>
                    </span>
                    {{-- الحقل بالخلفية الداكنة والنص الأبيض --}}
                    <input type="text" name="reference"
                           class="w-full bg-[#0d1117] border border-gray-700 rounded-xl py-3.5 pr-12 pl-4 text-white placeholder-gray-500 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition"
                           placeholder="أدخل رقم الحساب" value="{{ old('reference') }}" required>
                </div>
                @error('reference')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Amount -->
            <div class="mb-5">
                <label class="block text-gray-300 text-sm font-medium mb-2">المبلغ</label>
                <div class="relative">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <i class="fas fa-money-bill-wave"></i>
                    </span>
                    {{-- الحقل بالخلفية الداكنة والنص الأبيض --}}
                    <input type="number" name="amount" id="amount" step="0.01"
                           class="w-full bg-[#0d1117] border border-gray-700 rounded-xl py-3.5 pr-12 pl-16 text-white placeholder-gray-500 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition"
                           placeholder="0.00" value="{{ old('amount') }}" required>
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">EGP</span>
                </div>
                @error('amount')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror

                <!-- Quick Amounts -->
                <div class="flex flex-wrap gap-2 mt-3">
                    <button type="button" onclick="setAmount(100)" class="px-4 py-1.5 text-sm rounded-lg bg-[#0d1117] border border-gray-700 text-gray-300 hover:text-white hover:border-blue-500 transition">100</button>
                    <button type="button" onclick="setAmount(500)" class="px-4 py-1.5 text-sm rounded-lg bg-[#0d1117] border border-gray-700 text-gray-300 hover:text-white hover:border-blue-500 transition">500</button>
                    <button type="button" onclick="setAmount(1000)" class="px-4 py-1.5 text-sm rounded-lg bg-[#0d1117] border border-gray-700 text-gray-300 hover:text-white hover:border-blue-500 transition">1,000</button>
                    <button type="button" onclick="setAmount(5000)" class="px-4 py-1.5 text-sm rounded-lg bg-[#0d1117] border border-gray-700 text-gray-300 hover:text-white hover:border-blue-500 transition">5,000</button>
                    <button type="button" onclick="setMaxAmount()" class="px-4 py-1.5 text-sm rounded-lg bg-blue-500/20 border border-blue-500/30 text-blue-400 hover:bg-blue-500/30 transition">الحد الأقصى</button>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-medium mb-2">ملاحظات (اختياري)</label>
                {{-- الحقل بالخلفية الداكنة والنص الأبيض --}}
                <textarea name="description" rows="3"
                          class="w-full bg-[#0d1117] border border-gray-700 rounded-xl py-3.5 px-4 text-white placeholder-gray-500 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition resize-none"
                          placeholder="أضف ملاحظات">{{ old('description') }}</textarea>
            </div>

            <!-- CyberDNA -->
            <div class="bg-blue-500/5 border border-blue-500/20 rounded-xl p-4 mb-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center">
                            <i class="fas fa-shield-alt text-blue-400"></i>
                        </div>
                        <div>
                            <p class="text-white text-sm font-medium">🛡️ CyberDNA Protection</p>
                            <p class="text-gray-500 text-xs">تحليل سلوكي لحماية معاملتك</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        <span class="text-xs text-green-400">نشط</span>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-4 rounded-xl transition transform hover:scale-[1.01] shadow-lg shadow-blue-500/20 flex items-center justify-center gap-3 text-lg">
                <i class="fas fa-paper-plane"></i>
                تنفيذ التحويل
            </button>

            <!-- Cancel -->
            <div class="text-center mt-4">
                <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-300 text-sm transition">
                    <i class="fas fa-arrow-right ml-1"></i> العودة للرئيسية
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

    function setMaxAmount() {
        const balance = {{ auth()->user()->wallet->balance ?? 0 }};
        document.getElementById('amount').value = balance;
        document.getElementById('amount').focus();
    }
</script>
@endsection
