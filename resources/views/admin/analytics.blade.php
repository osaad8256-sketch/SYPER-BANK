@extends('layouts.admin')

@section('page_title', 'التحليلات والإحصائيات')

@section('content')
<div class="space-y-6 fade-in-up">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600/20 to-purple-600/20 flex items-center justify-center">
                <i class="fas fa-chart-line text-blue-400 text-2xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-white">التحليلات والإحصائيات</h1>
                <p class="text-gray-500 text-sm">نظرة شاملة على أداء الموقع</p>
            </div>
        </div>
        <a href="{{ route('admin.analytics.export') }}" class="btn-premium-primary text-sm">
            <i class="fas fa-file-export ml-2"></i> تصدير التقرير
        </a>
    </div>

    <!-- ===== STATS CARDS ===== -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-sm font-medium">إجمالي المستخدمين</p>
                    <p class="stat-value text-white mt-1">{{ $stats['total_users'] }}</p>
                </div>
                <div class="stat-icon bg-blue-600/20 text-blue-400">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-green-400">+{{ $stats['new_users'] ?? 0 }} هذا الشهر</div>
        </div>

        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-sm font-medium">المستخدمين النشطين</p>
                    <p class="stat-value text-green-400 mt-1">{{ $stats['active_users'] }}</p>
                </div>
                <div class="stat-icon bg-green-600/20 text-green-400">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-gray-500">{{ round(($stats['active_users'] / max($stats['total_users'], 1)) * 100) }}% من الإجمالي</div>
        </div>

        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-sm font-medium">إجمالي المعاملات</p>
                    <p class="stat-value text-white mt-1">{{ $stats['total_transactions'] }}</p>
                </div>
                <div class="stat-icon bg-purple-600/20 text-purple-400">
                    <i class="fas fa-exchange-alt"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-green-400">+{{ $stats['daily_transactions'] ?? 0 }} اليوم</div>
        </div>

        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-sm font-medium">إجمالي المبالغ</p>
                    <p class="stat-value text-yellow-400 mt-1">{{ number_format($stats['total_amount'], 0) }}</p>
                </div>
                <div class="stat-icon bg-yellow-600/20 text-yellow-400">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-gray-500">EGP</div>
        </div>
    </div>

    <!-- ===== SECOND ROW ===== -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-sm font-medium">متوسط Trust Score</p>
                    <p class="stat-value text-blue-400 mt-1">{{ number_format($stats['avg_trust_score'], 1) }}%</p>
                </div>
                <div class="stat-icon bg-blue-600/20 text-blue-400">
                    <i class="fas fa-shield-alt"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-gray-500">أعلى مستوى أمان</div>
        </div>

        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-sm font-medium">المعاملات المكتملة</p>
                    <p class="stat-value text-green-400 mt-1">{{ $stats['completed_transactions'] }}</p>
                </div>
                <div class="stat-icon bg-green-600/20 text-green-400">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-green-400">{{ round(($stats['completed_transactions'] / max($stats['total_transactions'], 1)) * 100) }}% نجاح</div>
        </div>

        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-sm font-medium">المعاملات المعلقة</p>
                    <p class="stat-value text-yellow-400 mt-1">{{ $stats['pending_transactions'] }}</p>
                </div>
                <div class="stat-icon bg-yellow-600/20 text-yellow-400">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            <div class="mt-2 text-xs text-yellow-400">بحاجة للمراجعة</div>
        </div>

        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-sm font-medium">المعاملات المحظورة</p>
                    <p class="stat-value text-red-400 mt-1">{{ $stats['blocked_transactions'] }}</p>
                </div>
                <div class="stat-icon bg-red-600/20 text-red-400">
                    <i class="fas fa-ban"></i>
                </div>
            </div>
            <div class="mt-2 text-xs {{ $stats['blocked_transactions'] > 0 ? 'text-red-400' : 'text-green-400' }}">
                {{ $stats['blocked_transactions'] > 0 ? '⚠️ تنبيه أمني' : '✅ آمن' }}
            </div>
        </div>
    </div>

    <!-- ===== CHARTS ===== -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Transactions Chart -->
        <div class="gradient-card-premium">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <i class="fas fa-chart-bar text-blue-400"></i> المعاملات اليومية
            </h3>
            <div class="relative" style="height: 280px; width: 100%;">
                <canvas id="transactionsChart"></canvas>
            </div>
        </div>

        <!-- Transaction Types -->
        <div class="gradient-card-premium">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <i class="fas fa-chart-pie text-purple-400"></i> توزيع المعاملات
            </h3>
            <div class="relative" style="height: 280px; width: 100%;">
                <canvas id="typesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- ===== THIRD ROW ===== -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Trust Score Trend -->
        <div class="gradient-card-premium">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <i class="fas fa-chart-line text-green-400"></i> متوسط Trust Score
            </h3>
            <div class="relative" style="height: 280px; width: 100%;">
                <canvas id="trustChart"></canvas>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="gradient-card-premium">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <i class="fas fa-history text-blue-400"></i> آخر المعاملات
            </h3>
            <div class="space-y-2 max-h-64 overflow-y-auto">
                @forelse($recentTransactions as $tx)
                    <div class="flex justify-between items-center p-3 rounded-xl bg-white/5 hover:bg-white/10 transition">
                        <div>
                            <div class="text-sm text-white">{{ $tx->user->name ?? 'مجهول' }}</div>
                            <div class="text-xs text-gray-500">{{ $tx->created_at->diffForHumans() }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-bold {{ $tx->type == 'transfer' ? 'text-red-400' : 'text-green-400' }}">
                                {{ $tx->type == 'transfer' ? '-' : '+' }}{{ number_format($tx->amount, 2) }} EGP
                            </div>
                            <div class="text-xs text-gray-500">{{ $tx->status }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">لا توجد معاملات</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- ===== SECURITY ALERTS ===== -->
    <div class="gradient-card-premium border-red-500/20">
        <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
            <i class="fas fa-shield-alt text-red-400"></i> التنبيهات الأمنية
        </h3>
        @php
            $alerts = \App\Models\SecurityLog::where('severity', 'critical')->orderBy('created_at', 'desc')->limit(5)->get();
        @endphp
        @if($alerts->count() > 0)
            <div class="space-y-2">
                @foreach($alerts as $alert)
                    <div class="flex justify-between items-center p-3 rounded-xl bg-red-600/10 border border-red-500/20">
                        <div>
                            <div class="text-red-400 text-sm">⚠️ {{ $alert->description }}</div>
                            <div class="text-xs text-gray-500">{{ $alert->user->name ?? 'مجهول' }}</div>
                        </div>
                        <div class="text-xs text-gray-500">{{ $alert->created_at->diffForHumans() }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-green-400 text-center py-4">✅ لا توجد تنبيهات أمنية</p>
        @endif
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ===== 1. Transactions Chart (Bar Chart) =====
        const ctx1 = document.getElementById('transactionsChart');
        if (ctx1) {
            new Chart(ctx1.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartData['labels']) !!},
                    datasets: [{
                        label: 'المعاملات',
                        data: {!! json_encode($chartData['transactions']) !!},
                        backgroundColor: 'rgba(59, 130, 246, 0.6)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                    }, {
                        label: 'المبالغ (EGP)',
                        data: {!! json_encode($chartData['amounts']) !!},
                        backgroundColor: 'rgba(139, 92, 246, 0.6)',
                        borderColor: 'rgba(139, 92, 246, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#9CA3AF',
                                font: { size: 12 }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#9CA3AF' },
                            grid: { color: 'rgba(255,255,255,0.05)' }
                        },
                        x: {
                            ticks: { color: '#9CA3AF' },
                            grid: { color: 'rgba(255,255,255,0.05)' }
                        }
                    }
                }
            });
        }

        // ===== 2. Types Chart (Doughnut Chart) =====
        const ctx2 = document.getElementById('typesChart');
        if (ctx2) {
            new Chart(ctx2.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['تحويل', 'دفع فواتير', 'شحن', 'استلام'],
                    datasets: [{
                        data: {!! json_encode($chartData['types']) !!},
                        backgroundColor: ['#3B82F6', '#10B981', '#8B5CF6', '#F59E0B'],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#9CA3AF',
                                font: { size: 12 },
                                padding: 16,
                            }
                        }
                    },
                    cutout: '60%',
                }
            });
        }

        // ===== 3. Trust Score Chart (Line Chart) =====
        const ctx3 = document.getElementById('trustChart');
        if (ctx3) {
            new Chart(ctx3.getContext('2d'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($trustData['labels']) !!},
                    datasets: [{
                        label: 'Trust Score',
                        data: {!! json_encode($trustData['scores']) !!},
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#10B981',
                        pointBorderColor: '#10B981',
                        pointRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#9CA3AF',
                                font: { size: 12 }
                            }
                        }
                    },
                    scales: {
                        y: {
                            min: 0,
                            max: 100,
                            ticks: { color: '#9CA3AF' },
                            grid: { color: 'rgba(255,255,255,0.05)' }
                        },
                        x: {
                            ticks: { color: '#9CA3AF' },
                            grid: { color: 'rgba(255,255,255,0.05)' }
                        }
                    }
                }
            });
        }

    });
</script>
@endpush
@endsection
