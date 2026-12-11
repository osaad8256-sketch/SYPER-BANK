@extends('layouts.app')

@section('page_title', 'لوحة التحكم')

@section('content')
<div class="space-y-6 fade-in-up">

    <!-- Welcome -->
    <div class="gradient-hero rounded-2xl p-6 sm:p-8 relative overflow-hidden">
        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white flex items-center gap-3">
                    👋 مرحباً، {{ Auth::user()->name }}
                    @if(Auth::user()->isVerified())
                        <span class="text-blue-400 text-xl" title="✅ حساب موثق">
                            <i class="fas fa-check-circle"></i>
                        </span>
                    @else
                        <span class="text-yellow-400 text-xl" title="⚠️ الحساب غير موثق">
                            <i class="fas fa-exclamation-triangle"></i>
                        </span>
                    @endif
                </h1>
                <p class="text-gray-400 mt-1">نتمنى لك يوماً مصرفياً موفقاً</p>
            </div>
            <div class="flex items-center gap-4 bg-white/5 rounded-2xl px-4 sm:px-6 py-3 border border-white/5">
                <div>
                    <p class="text-gray-400 text-xs sm:text-sm">الرصيد الحالي</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-white">
                        {{ number_format(auth()->user()->wallet->balance ?? 0, 2) }}
                        <span class="text-xs text-gray-500">EGP</span>
                    </p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-gradient-to-br from-blue-600/30 to-purple-600/30 flex items-center justify-center border border-blue-500/20">
                    <i class="fas fa-wallet text-blue-400 text-lg sm:text-xl"></i>
                </div>
            </div>
        </div>
        <div class="absolute top-0 left-0 w-64 h-64 bg-blue-600/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-48 h-48 bg-purple-600/5 rounded-full blur-3xl"></div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs sm:text-sm">المعاملات</p>
                    <p class="text-xl sm:text-2xl font-bold text-white mt-1">{{ $stats['total_transactions'] }}</p>
                </div>
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-blue-600/20 flex items-center justify-center">
                    <i class="fas fa-exchange-alt text-blue-400"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-green-400">+{{ $stats['successful_transactions'] }} مكتملة</div>
        </div>

        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs sm:text-sm">المصروف</p>
                    <p class="text-xl sm:text-2xl font-bold text-red-400 mt-1">{{ number_format($stats['total_spent'], 0) }}</p>
                </div>
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-red-600/20 flex items-center justify-center">
                    <i class="fas fa-arrow-up text-red-400"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-gray-500">إجمالي المصروفات</div>
        </div>

        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs sm:text-sm">المكاسب</p>
                    <p class="text-xl sm:text-2xl font-bold text-green-400 mt-1">0</p>
                </div>
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-green-600/20 flex items-center justify-center">
                    <i class="fas fa-arrow-down text-green-400"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-gray-500">إجمالي المكاسب</div>
        </div>

        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs sm:text-sm">Trust Score</p>
                    <p class="text-xl sm:text-2xl font-bold text-blue-400 mt-1">{{ number_format($stats['trust_score'], 1) }}%</p>
                </div>
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-purple-600/20 flex items-center justify-center">
                    <i class="fas fa-shield-alt text-purple-400"></i>
                </div>
            </div>
            <div class="mt-2 text-xs {{ $stats['trust_score'] >= 80 ? 'text-green-400' : ($stats['trust_score'] >= 50 ? 'text-yellow-400' : 'text-red-400') }}">
                {{ $stats['trust_score'] >= 80 ? '🟢 منخفض المخاطر' : ($stats['trust_score'] >= 50 ? '🟡 متوسط المخاطر' : '🔴 مرتفع المخاطر') }}
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <a href="{{ route('transactions.create') }}" class="gradient-card-premium text-center p-4 hover:border-blue-500/40 transition-all group">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-600/20 to-blue-800/20 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                <i class="fas fa-paper-plane text-blue-400 text-2xl"></i>
            </div>
            <span class="text-sm font-medium text-white">تحويل</span>
        </a>
        <a href="{{ route('transactions.bill-pay') }}" class="gradient-card-premium text-center p-4 hover:border-green-500/40 transition-all group">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-green-600/20 to-green-800/20 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                <i class="fas fa-file-invoice text-green-400 text-2xl"></i>
            </div>
            <span class="text-sm font-medium text-white">فواتير</span>
        </a>
        <a href="{{ route('transactions.recharge') }}" class="gradient-card-premium text-center p-4 hover:border-purple-500/40 transition-all group">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-600/20 to-purple-800/20 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                <i class="fas fa-plus-circle text-purple-400 text-2xl"></i>
            </div>
            <span class="text-sm font-medium text-white">شحن</span>
        </a>
        <a href="{{ route('transactions.receive') }}" class="gradient-card-premium text-center p-4 hover:border-yellow-500/40 transition-all group">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-yellow-600/20 to-yellow-800/20 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                <i class="fas fa-download text-yellow-400 text-2xl"></i>
            </div>
            <span class="text-sm font-medium text-white">استلام</span>
        </a>
    </div>

    <!-- Recent Transactions -->
    <div class="gradient-card-premium">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-white">
                <i class="fas fa-history text-blue-400 ml-2"></i> آخر المعاملات
            </h3>
            <a href="{{ route('transactions.index') }}" class="text-sm text-blue-400 hover:text-blue-300">
                عرض الكل <i class="fas fa-arrow-left mr-1"></i>
            </a>
        </div>

        @if($recentTransactions->count() > 0)
            <div class="space-y-3">
                @foreach($recentTransactions as $transaction)
                    <div class="flex justify-between items-center p-3 rounded-xl bg-white/5 hover:bg-white/10 transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center
                                {{ $transaction->type == 'transfer' ? 'bg-blue-600/20' :
                                   ($transaction->type == 'bill_pay' ? 'bg-green-600/20' :
                                   ($transaction->type == 'recharge' ? 'bg-purple-600/20' : 'bg-yellow-600/20')) }}">
                                <i class="fas {{ $transaction->type == 'transfer' ? 'fa-paper-plane text-blue-400' :
                                    ($transaction->type == 'bill_pay' ? 'fa-file-invoice text-green-400' :
                                    ($transaction->type == 'recharge' ? 'fa-plus-circle text-purple-400' : 'fa-download text-yellow-400')) }}"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-white">
                                    {{ $transaction->type == 'transfer' ? 'تحويل' :
                                       ($transaction->type == 'bill_pay' ? 'دفع فاتورة' :
                                       ($transaction->type == 'recharge' ? 'شحن' : 'استلام')) }}
                                </div>
                                <div class="text-xs text-gray-500">{{ $transaction->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        <div class="text-left">
                            <div class="text-sm font-semibold {{ $transaction->type == 'transfer' || $transaction->type == 'bill_pay' ? 'text-red-400' : 'text-green-400' }}">
                                {{ $transaction->type == 'transfer' || $transaction->type == 'bill_pay' ? '-' : '+' }}
                                {{ number_format($transaction->amount, 2) }} EGP
                            </div>
                            <div class="text-xs {{ $transaction->status == 'completed' ? 'text-green-400' : 'text-yellow-400' }}">
                                {{ $transaction->status == 'completed' ? '✅ مكتملة' : '⏳ معلقة' }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <i class="fas fa-inbox text-4xl mb-3 block opacity-30"></i>
                <p>لا توجد معاملات حتى الآن</p>
                <a href="{{ route('transactions.create') }}" class="inline-block mt-4 btn-premium-primary">
                    <i class="fas fa-plus ml-1"></i> أول عملية تحويل
                </a>
            </div>
        @endif
    </div>

    <!-- Trust Score History -->
    <div class="gradient-card-premium">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-white">
                <i class="fas fa-chart-line text-purple-400 ml-2"></i> تاريخ Trust Score
            </h3>
            <a href="{{ route('trust-score') }}" class="text-sm text-purple-400 hover:text-purple-300">
                عرض الكل <i class="fas fa-arrow-left mr-1"></i>
            </a>
        </div>

        @if($recentTrustScores->count() > 0)
            <div class="space-y-2">
                @foreach($recentTrustScores as $score)
                    <div class="flex justify-between items-center p-2 rounded-lg bg-white/5">
                        <div>
                            <span class="text-gray-300 text-sm">{{ $score->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm text-white font-bold">{{ $score->score }}%</span>
                            <span class="px-2 py-1 rounded-lg text-xs
                                {{ $score->risk_level == 'low' ? 'bg-green-600/20 text-green-400' : '' }}
                                {{ $score->risk_level == 'medium' ? 'bg-yellow-600/20 text-yellow-400' : '' }}
                                {{ $score->risk_level == 'high' ? 'bg-red-600/20 text-red-400' : '' }}
                            ">
                                {{ $score->risk_level == 'low' ? '🟢 منخفض' : ($score->risk_level == 'medium' ? '🟡 متوسط' : '🔴 مرتفع') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400 text-center py-4">لا توجد بيانات Trust Score</p>
        @endif
    </div>

    <!-- ===== SECURITY TIPS (توصيات أمان مخصصة) ===== -->
    <div class="gradient-card-premium">
        <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
            <i class="fas fa-lightbulb text-yellow-400 ml-2"></i> توصيات أمان مخصصة
        </h3>
        <div class="space-y-3">
            @forelse($securityTips ?? [] as $tip)
                <div class="p-4 rounded-xl
                    {{ $tip['type'] == 'danger' ? 'bg-red-600/10 border border-red-500/20' : '' }}
                    {{ $tip['type'] == 'warning' ? 'bg-yellow-600/10 border border-yellow-500/20' : '' }}
                    {{ $tip['type'] == 'info' ? 'bg-blue-600/10 border border-blue-500/20' : '' }}
                    {{ $tip['type'] == 'success' ? 'bg-green-600/10 border border-green-500/20' : '' }}
                ">
                    <div class="flex items-start gap-3">
                        <div class="text-2xl">{{ $tip['icon'] }}</div>
                        <div>
                            <h4 class="text-white font-bold text-sm">{{ $tip['title'] }}</h4>
                            <p class="text-gray-400 text-sm mt-1">{{ $tip['message'] }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-4 text-gray-500">
                    <i class="fas fa-shield-alt text-2xl mb-2 block opacity-30"></i>
                    <p>لا توجد توصيات حالياً، حسابك آمن ✅</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                toast: true,
                position: 'top-end',
                background: '#1a1f2e',
                color: '#ffffff',
                iconColor: '#10b981',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-green-500/20'
                }
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: '{{ session('error') }}',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                toast: true,
                position: 'top-end',
                background: '#1a1f2e',
                color: '#ffffff',
                iconColor: '#ef4444',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-red-500/20'
                }
            });
        @endif

        @if(session('info'))
            Swal.fire({
                icon: 'info',
                title: '{{ session('info') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                toast: true,
                position: 'top-end',
                background: '#1a1f2e',
                color: '#ffffff',
                iconColor: '#3b82f6',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-blue-500/20'
                }
            });
        @endif
    });
</script>
@endpush
@endsection
