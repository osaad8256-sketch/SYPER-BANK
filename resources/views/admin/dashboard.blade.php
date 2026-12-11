@extends('layouts.admin')

@section('page_title', 'الرئيسية')

@section('content')
<div class="space-y-6">

    <!-- Welcome Banner -->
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
                        {{ number_format($stats['total_amount'] ?? 0, 2) }}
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
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs sm:text-sm">المستخدمين</p>
                    <p class="text-xl sm:text-2xl font-bold text-white mt-1">{{ $stats['total_users'] }}</p>
                </div>
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-blue-600/20 flex items-center justify-center">
                    <i class="fas fa-users text-blue-400"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-green-400">+{{ $stats['new_users'] ?? 0 }} هذا الشهر</div>
        </div>

        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs sm:text-sm">المعاملات</p>
                    <p class="text-xl sm:text-2xl font-bold text-white mt-1">{{ $stats['total_transactions'] }}</p>
                </div>
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-purple-600/20 flex items-center justify-center">
                    <i class="fas fa-exchange-alt text-purple-400"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-green-400">+{{ $stats['daily_transactions'] ?? 0 }} اليوم</div>
        </div>

        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs sm:text-sm">Trust Score</p>
                    <p class="text-xl sm:text-2xl font-bold text-blue-400 mt-1">{{ number_format($stats['avg_trust_score'], 1) }}%</p>
                </div>
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-green-600/20 flex items-center justify-center">
                    <i class="fas fa-shield-alt text-green-400"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-gray-500">متوسط المستخدمين</div>
        </div>

        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs sm:text-sm">المخاطر</p>
                    <p class="text-xl sm:text-2xl font-bold text-red-400 mt-1">{{ $stats['blocked_transactions'] }}</p>
                </div>
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-red-600/20 flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-400"></i>
                </div>
            </div>
            <div class="mt-2 text-xs {{ $stats['blocked_transactions'] > 0 ? 'text-red-400' : 'text-green-400' }}">
                {{ $stats['blocked_transactions'] > 0 ? '⚠️ تنبيه' : '✅ آمن' }}
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
        <div class="gradient-card-premium">
            <h3 class="text-white font-bold mb-4">📊 المعاملات اليومية</h3>
            <div class="relative" style="height: 250px;">
                <canvas id="transactionsChart"></canvas>
            </div>
        </div>
        <div class="gradient-card-premium">
            <h3 class="text-white font-bold mb-4">🧩 توزيع المعاملات</h3>
            <div class="relative" style="height: 250px;">
                <canvas id="typesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
        <div class="gradient-card-premium">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-white font-bold">🕐 آخر المعاملات</h3>
                <a href="{{ route('admin.users') }}" class="text-xs text-blue-400 hover:text-blue-300">عرض الكل</a>
            </div>
            @forelse($recentTransactions ?? [] as $tx)
                <div class="flex justify-between items-center border-b border-white/5 py-2">
                    <div>
                        <div class="text-sm text-white">{{ $tx->user->name ?? 'مجهول' }}</div>
                        <div class="text-xs text-gray-500">{{ $tx->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="text-left">
                        <div class="text-sm font-bold {{ $tx->type == 'transfer' ? 'text-red-400' : 'text-green-400' }}">
                            {{ $tx->type == 'transfer' ? '-' : '+' }}{{ number_format($tx->amount, 2) }}
                        </div>
                        <div class="text-xs text-gray-500">{{ $tx->status }}</div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">لا توجد معاملات</p>
            @endforelse
        </div>

        <div class="gradient-card-premium">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-white font-bold">🚨 التنبيهات الأمنية</h3>
                <a href="{{ route('admin.security-logs') }}" class="text-xs text-blue-400 hover:text-blue-300">عرض الكل</a>
            </div>
            @php $alerts = \App\Models\SecurityLog::where('severity', 'critical')->orderBy('created_at', 'desc')->limit(5)->get(); @endphp
            @forelse($alerts as $alert)
                <div class="flex justify-between items-center border-b border-white/5 py-2">
                    <div>
                        <div class="text-red-400 text-sm">{{ $alert->description }}</div>
                        <div class="text-xs text-gray-500">{{ $alert->user->name ?? 'مجهول' }}</div>
                    </div>
                    <div class="text-xs text-gray-500">{{ $alert->created_at->diffForHumans() }}</div>
                </div>
            @empty
                <p class="text-green-400 text-center py-4">✅ لا توجد تنبيهات</p>
            @endforelse
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx1 = document.getElementById('transactionsChart');
    if (ctx1) {
        new Chart(ctx1.getContext('2d'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartData['labels'] ?? []) !!},
                datasets: [{
                    label: 'المعاملات',
                    data: {!! json_encode($chartData['transactions'] ?? []) !!},
                    backgroundColor: 'rgba(59, 130, 246, 0.6)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 2,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#9CA3AF' } }
                },
                scales: {
                    y: { ticks: { color: '#9CA3AF' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    x: { ticks: { color: '#9CA3AF' }, grid: { color: 'rgba(255,255,255,0.05)' } }
                }
            }
        });
    }

    const ctx2 = document.getElementById('typesChart');
    if (ctx2) {
        new Chart(ctx2.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['تحويل', 'فواتير', 'شحن', 'استلام'],
                datasets: [{
                    data: {!! json_encode($chartData['types'] ?? [0,0,0,0]) !!},
                    backgroundColor: ['#3B82F6', '#10B981', '#8B5CF6', '#F59E0B'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { color: '#9CA3AF' } }
                },
                cutout: '60%',
            }
        });
    }
});
</script>
@endpush
@endsection
