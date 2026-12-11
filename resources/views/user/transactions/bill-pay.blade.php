@extends('layouts.app')

@section('page_title', 'دفع فواتير')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">

    <!-- Header -->
    <div class="flex items-center gap-4 mb-8">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg shadow-emerald-500/20">
            <i class="fas fa-file-invoice text-white text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                📄 دفع فواتير
                @if(Auth::user()->isVerified())
                    <span class="text-blue-400 text-sm" title="✅ حساب موثق">
                        <i class="fas fa-check-circle"></i>
                    </span>
                @endif
            </h1>
            <p class="text-gray-500 text-sm">ادفع جميع فواتيرك بسهولة وأمان</p>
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
            <p class="text-gray-400 text-sm">الرصيد المتاح</p>
            <p class="text-2xl font-bold text-white">
                {{ number_format(auth()->user()->wallet->balance ?? 0, 2) }}
                <span class="text-sm text-gray-500">EGP</span>
            </p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-600/30 to-teal-600/30 flex items-center justify-center border border-emerald-500/20">
            <i class="fas fa-wallet text-emerald-400 text-xl"></i>
        </div>
    </div>

    <!-- Bill Types Grid -->
    <div class="grid grid-cols-3 md:grid-cols-5 gap-3 mb-6">
        <button type="button" onclick="selectBill('electricity')" id="bill-electricity"
                class="p-3 rounded-xl bg-gray-800/50 border border-gray-700 hover:border-emerald-500/50 transition-all text-center group">
            <div class="text-2xl mb-1">⚡</div>
            <span class="text-xs text-gray-400 group-hover:text-white">كهرباء</span>
        </button>
        <button type="button" onclick="selectBill('gas')" id="bill-gas"
                class="p-3 rounded-xl bg-gray-800/50 border border-gray-700 hover:border-emerald-500/50 transition-all text-center group">
            <div class="text-2xl mb-1">🔥</div>
            <span class="text-xs text-gray-400 group-hover:text-white">غاز</span>
        </button>
        <button type="button" onclick="selectBill('water')" id="bill-water"
                class="p-3 rounded-xl bg-gray-800/50 border border-gray-700 hover:border-emerald-500/50 transition-all text-center group">
            <div class="text-2xl mb-1">💧</div>
            <span class="text-xs text-gray-400 group-hover:text-white">مياه</span>
        </button>
        <button type="button" onclick="selectBill('internet')" id="bill-internet"
                class="p-3 rounded-xl bg-gray-800/50 border border-gray-700 hover:border-emerald-500/50 transition-all text-center group">
            <div class="text-2xl mb-1">🌐</div>
            <span class="text-xs text-gray-400 group-hover:text-white">إنترنت</span>
        </button>
        <button type="button" onclick="selectBill('phone')" id="bill-phone"
                class="p-3 rounded-xl bg-gray-800/50 border border-gray-700 hover:border-emerald-500/50 transition-all text-center group">
            <div class="text-2xl mb-1">📱</div>
            <span class="text-xs text-gray-400 group-hover:text-white">تليفون</span>
        </button>
    </div>

    <!-- Bill Form -->
    <div class="gradient-card-premium">
        <form action="{{ route('transactions.pay-bill') }}" method="POST">
            @csrf

            <div class="space-y-4">
                <!-- Bill Type (hidden) -->
                <input type="hidden" name="bill_type" id="bill_type" value="{{ old('bill_type') }}">

                <!-- Account Number -->
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-2" for="account_number">
                        <i class="fas fa-hashtag ml-1"></i> رقم المشترك
                    </label>
                    <input class="input-premium" id="account_number" name="account_number" type="text"
                           placeholder="أدخل رقم المشترك" value="{{ old('account_number') }}" required>
                    @error('account_number')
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
                        <button type="button" onclick="setAmount(50)" class="text-xs px-3 py-1 rounded-lg bg-white/5 text-gray-400 hover:text-white hover:bg-white/10 transition">50</button>
                        <button type="button" onclick="setAmount(100)" class="text-xs px-3 py-1 rounded-lg bg-white/5 text-gray-400 hover:text-white hover:bg-white/10 transition">100</button>
                        <button type="button" onclick="setAmount(200)" class="text-xs px-3 py-1 rounded-lg bg-white/5 text-gray-400 hover:text-white hover:bg-white/10 transition">200</button>
                        <button type="button" onclick="setAmount(500)" class="text-xs px-3 py-1 rounded-lg bg-white/5 text-gray-400 hover:text-white hover:bg-white/10 transition">500</button>
                    </div>
                </div>
            </div>

            <!-- Selected Bill Display -->
            <div id="selectedBillDisplay" class="mt-4 p-3 rounded-xl bg-emerald-600/10 border border-emerald-500/20 hidden">
                <div class="flex items-center gap-3">
                    <span id="selectedBillIcon" class="text-2xl">⚡</span>
                    <div>
                        <p class="text-white text-sm font-medium">نوع الفاتورة</p>
                        <p id="selectedBillName" class="text-emerald-400 text-sm">كهرباء</p>
                    </div>
                </div>
            </div>

            <!-- CyberDNA Protection -->
            <div class="mt-6 p-4 rounded-xl bg-gradient-to-r from-emerald-600/10 to-teal-600/10 border border-emerald-500/20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-600/20 flex items-center justify-center">
                            <i class="fas fa-shield-alt text-emerald-400"></i>
                        </div>
                        <div>
                            <p class="text-sm text-white font-medium">🛡️ CyberDNA Protection</p>
                            <p class="text-xs text-gray-500">سيتم تحليل سلوكك الرقمي لحماية عملية الدفع</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        <span class="text-xs text-green-400">نشط</span>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full mt-6 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold py-4 rounded-xl transition transform hover:scale-[1.01] shadow-lg shadow-emerald-500/20 flex items-center justify-center gap-3 text-lg">
                <i class="fas fa-file-invoice"></i>
                دفع الفاتورة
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
    function selectBill(type) {
        // إزالة التحديد من الكل
        document.querySelectorAll('[id^="bill-"]').forEach(el => {
            el.classList.remove('border-emerald-500', 'bg-emerald-600/10');
            el.classList.add('border-gray-700');
        });

        // تحديد النوع المختار
        const selected = document.getElementById('bill-' + type);
        selected.classList.remove('border-gray-700');
        selected.classList.add('border-emerald-500', 'bg-emerald-600/10');

        // تعيين القيمة في الحقل المخفي
        document.getElementById('bill_type').value = type;

        // عرض الفاتورة المختارة
        const display = document.getElementById('selectedBillDisplay');
        display.classList.remove('hidden');

        const icons = {
            'electricity': '⚡',
            'gas': '🔥',
            'water': '💧',
            'internet': '🌐',
            'phone': '📱'
        };
        const names = {
            'electricity': 'كهرباء',
            'gas': 'غاز',
            'water': 'مياه',
            'internet': 'إنترنت',
            'phone': 'تليفون'
        };

        document.getElementById('selectedBillIcon').textContent = icons[type] || '📄';
        document.getElementById('selectedBillName').textContent = names[type] || 'غير معروف';
    }

    function setAmount(amount) {
        document.getElementById('amount').value = amount;
        document.getElementById('amount').focus();
    }

    // تفعيل الفاتورة المحددة مسبقاً (لو كانت موجودة)
    @if(old('bill_type'))
        selectBill('{{ old('bill_type') }}');
    @endif
</script>
@endsection
