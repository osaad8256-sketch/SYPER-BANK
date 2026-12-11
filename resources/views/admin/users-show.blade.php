@extends('layouts.admin')

@section('page_title', 'تفاصيل المستخدم')

@section('content')
<div class="space-y-6 fade-in-up">

    <!-- Back Button -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600/20 to-purple-600/20 flex items-center justify-center">
                <i class="fas fa-user text-blue-400 text-2xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-white">{{ $user->name }}</h1>
                <p class="text-gray-500 text-sm">{{ $user->email }}</p>
            </div>
        </div>
        <a href="{{ route('admin.users') }}" class="text-gray-400 hover:text-white transition">
            <i class="fas fa-arrow-right ml-1"></i> العودة للقائمة
        </a>
    </div>

    <!-- ===== STATS CARDS ===== -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs">الرصيد</p>
                    <p class="text-2xl font-bold text-green-400 mt-1">{{ number_format($user->wallet->balance ?? 0, 2) }} EGP</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-green-600/20 flex items-center justify-center">
                    <i class="fas fa-wallet text-green-400"></i>
                </div>
            </div>
        </div>
        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs">المعاملات</p>
                    <p class="text-2xl font-bold text-white mt-1">{{ $stats['total_transactions'] }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-600/20 flex items-center justify-center">
                    <i class="fas fa-exchange-alt text-blue-400"></i>
                </div>
            </div>
            <div class="mt-1 text-xs text-gray-500">{{ $stats['completed_transactions'] }} مكتملة</div>
        </div>
        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs">متوسط Trust Score</p>
                    <p class="text-2xl font-bold text-purple-400 mt-1">{{ number_format($stats['avg_trust_score'], 1) }}%</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-purple-600/20 flex items-center justify-center">
                    <i class="fas fa-shield-alt text-purple-400"></i>
                </div>
            </div>
            <div class="mt-1 text-xs {{ $stats['trust_trend'] >= 0 ? 'text-green-400' : 'text-red-400' }}">
                {{ $stats['trust_trend'] >= 0 ? '📈' : '📉' }} {{ abs($stats['trust_trend']) }}% هذا الشهر
            </div>
        </div>
        <div class="stat-premium">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-400 text-xs">الحالة</p>
                    <p class="text-2xl font-bold {{ $user->is_active ? 'text-green-400' : 'text-red-400' }} mt-1">
                        {{ $user->is_active ? '🟢 نشط' : '🔴 موقف' }}
                    </p>
                </div>
                <div class="w-10 h-10 rounded-xl {{ $user->is_active ? 'bg-green-600/20' : 'bg-red-600/20' }} flex items-center justify-center">
                    <i class="fas {{ $user->is_active ? 'fa-user-check' : 'fa-user-slash' }} {{ $user->is_active ? 'text-green-400' : 'text-red-400' }}"></i>
                </div>
            </div>
            <div class="mt-1 text-xs text-gray-500">
                {{ $user->isVerified() ? '✅ موثق' : '⚠️ غير موثق' }}
            </div>
        </div>
    </div>

    <!-- ===== TRUST SCORE BREAKDOWN (التفاصيل) ===== -->
    <div class="gradient-card-premium">
        <h3 class="text-white font-bold mb-4 flex items-center gap-2">
            <i class="fas fa-chart-pie text-purple-400"></i> تحليل Trust Score للمستخدم
        </h3>
        <div class="space-y-3">
            @foreach($trustBreakdown as $key => $item)
                <div class="p-4 rounded-xl bg-white/5 hover:bg-white/10 transition">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl">{{ $item['icon'] }}</span>
                            <span class="text-white font-bold">{{ $item['name'] }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-bold {{ $item['color'] }}">{{ $item['score'] }}%</span>
                            <span class="px-2 py-1 rounded-lg text-xs
                                {{ $item['color'] == 'text-green-400' ? 'bg-green-600/20 text-green-400' : '' }}
                                {{ $item['color'] == 'text-yellow-400' ? 'bg-yellow-600/20 text-yellow-400' : '' }}
                                {{ $item['color'] == 'text-red-400' ? 'bg-red-600/20 text-red-400' : '' }}
                            ">
                                {{ $item['status'] }}
                            </span>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="w-full bg-gray-700 rounded-full h-2.5">
                        <div class="h-2.5 rounded-full transition-all duration-1000
                            {{ $item['score'] >= 80 ? 'bg-green-500' : '' }}
                            {{ $item['score'] >= 50 && $item['score'] < 80 ? 'bg-yellow-500' : '' }}
                            {{ $item['score'] < 50 ? 'bg-red-500' : '' }}
                        " style="width: {{ $item['score'] }}%"></div>
                    </div>

                    <!-- تفاصيل إضافية -->
                    <div class="mt-2 text-xs text-gray-500">
                        @if(isset($item['avg']))
                            <span>المتوسط: {{ $item['avg'] }}</span>
                            <span class="mx-2">|</span>
                            <span>الانحراف: {{ $item['std'] }}</span>
                        @endif
                        @if(isset($item['devices']) && count($item['devices']) > 0)
                            <span>الأجهزة: {{ implode(', ', $item['devices']) }}</span>
                        @endif
                        @if(isset($item['locations']) && count($item['locations']) > 0)
                            <span>المواقع: {{ implode(', ', $item['locations']) }}</span>
                        @endif
                        @if(isset($item['count']))
                            <span>عدد المعاملات: {{ $item['count'] }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- ===== PERSONAL INFO ===== -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="gradient-card-premium">
            <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                <i class="fas fa-id-card text-blue-400"></i> المعلومات الشخصية
            </h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between border-b border-white/5 py-2">
                    <span class="text-gray-400">الاسم</span>
                    <span class="text-white">{{ $user->name }}</span>
                </div>
                <div class="flex justify-between border-b border-white/5 py-2">
                    <span class="text-gray-400">البريد الإلكتروني</span>
                    <span class="text-white">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between border-b border-white/5 py-2">
                    <span class="text-gray-400">رقم الهاتف</span>
                    <span class="text-white">{{ $user->phone ?? '-' }}</span>
                </div>
                <div class="flex justify-between border-b border-white/5 py-2">
                    <span class="text-gray-400">الصلاحية</span>
                    <span class="text-purple-400">{{ $user->role == 'admin' ? '👑 مشرف' : '👤 مستخدم' }}</span>
                </div>
                <div class="flex justify-between border-b border-white/5 py-2">
                    <span class="text-gray-400">تاريخ التسجيل</span>
                    <span class="text-white">{{ $user->created_at->format('Y-m-d H:i') }}</span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-gray-400">آخر تسجيل دخول</span>
                    <span class="text-white">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'غير معروف' }}</span>
                </div>
            </div>
        </div>

        <div class="gradient-card-premium">
            <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                <i class="fas fa-chart-pie text-purple-400"></i> توزيع المخاطر
            </h3>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-center p-3 rounded-xl bg-green-600/10 border border-green-500/20">
                    <p class="text-green-400 text-2xl font-bold">{{ $stats['risk_distribution']['low'] }}</p>
                    <p class="text-gray-400 text-xs">🟢 منخفض</p>
                </div>
                <div class="text-center p-3 rounded-xl bg-yellow-600/10 border border-yellow-500/20">
                    <p class="text-yellow-400 text-2xl font-bold">{{ $stats['risk_distribution']['medium'] }}</p>
                    <p class="text-gray-400 text-xs">🟡 متوسط</p>
                </div>
                <div class="text-center p-3 rounded-xl bg-red-600/10 border border-red-500/20">
                    <p class="text-red-400 text-2xl font-bold">{{ $stats['risk_distribution']['high'] }}</p>
                    <p class="text-gray-400 text-xs">🔴 مرتفع</p>
                </div>
            </div>

            <div class="mt-4 p-3 rounded-xl bg-white/5">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-400">إجمالي المصروف</span>
                    <span class="text-red-400">{{ number_format($stats['total_spent'], 2) }} EGP</span>
                </div>
                <div class="flex justify-between text-sm mt-1">
                    <span class="text-gray-400">إجمالي المكاسب</span>
                    <span class="text-green-400">{{ number_format($stats['total_received'], 2) }} EGP</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TRUST SCORE CHART ===== -->
    <div class="gradient-card-premium">
        <h3 class="text-white font-bold mb-4 flex items-center gap-2">
            <i class="fas fa-chart-line text-purple-400"></i> تطور Trust Score (آخر 7 أيام)
        </h3>
        <div class="relative" style="height: 250px;">
            <canvas id="trustChart"></canvas>
        </div>
    </div>

    <!-- ===== BEHAVIORAL PROFILE ===== -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="gradient-card-premium">
            <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                <i class="fas fa-brain text-blue-400"></i> الملف السلوكي (CyberDNA)
            </h3>
            @if($user->behavioralProfile)
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between border-b border-white/5 py-2">
                        <span class="text-gray-400">متوسط سرعة الكتابة</span>
                        <span class="text-white">{{ $user->behavioralProfile->avg_keystroke_speed ?? 'غير معروف' }} wpm</span>
                    </div>
                    <div class="flex justify-between border-b border-white/5 py-2">
                        <span class="text-gray-400">انحراف سرعة الكتابة</span>
                        <span class="text-white">{{ $user->behavioralProfile->std_keystroke_speed ?? 'غير معروف' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-white/5 py-2">
                        <span class="text-gray-400">متوسط سرعة الماوس</span>
                        <span class="text-white">{{ $user->behavioralProfile->avg_mouse_speed ?? 'غير معروف' }} px/s</span>
                    </div>
                    <div class="flex justify-between border-b border-white/5 py-2">
                        <span class="text-gray-400">انحراف سرعة الماوس</span>
                        <span class="text-white">{{ $user->behavioralProfile->std_mouse_speed ?? 'غير معروف' }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-400">آخر تحديث</span>
                        <span class="text-white">{{ $user->behavioralProfile->last_updated ? $user->behavioralProfile->last_updated->diffForHumans() : 'غير معروف' }}</span>
                    </div>
                </div>
            @else
                <p class="text-gray-500 text-center py-6">لا يوجد ملف سلوكي لهذا المستخدم</p>
            @endif
        </div>

        <div class="gradient-card-premium">
            <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                <i class="fas fa-history text-yellow-400"></i> آخر 10 أحداث أمنية
            </h3>
            @if($user->securityLogs->count() > 0)
                <div class="space-y-2 max-h-64 overflow-y-auto">
                    @foreach($user->securityLogs as $log)
                        <div class="flex justify-between items-center p-2 rounded-lg bg-white/5 hover:bg-white/10 transition">
                            <div>
                                <div class="text-xs text-white">{{ $log->description }}</div>
                                <div class="text-[10px] text-gray-500">{{ $log->created_at->diffForHumans() }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-lg text-[10px]
                                {{ $log->severity == 'critical' ? 'bg-red-600/20 text-red-400' : '' }}
                                {{ $log->severity == 'warning' ? 'bg-yellow-600/20 text-yellow-400' : '' }}
                                {{ $log->severity == 'info' ? 'bg-blue-600/20 text-blue-400' : '' }}
                            ">
                                {{ $log->severity }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-6">لا توجد أحداث أمنية</p>
            @endif
        </div>
    </div>

    <!-- ===== RECENT TRANSACTIONS ===== -->
    <div class="gradient-card-premium">
        <h3 class="text-white font-bold mb-4 flex items-center gap-2">
            <i class="fas fa-exchange-alt text-blue-400"></i> آخر المعاملات
        </h3>
        @if($user->transactions->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-white/5">
                        <tr>
                            <th class="px-4 py-2 text-right text-gray-400">#</th>
                            <th class="px-4 py-2 text-right text-gray-400">النوع</th>
                            <th class="px-4 py-2 text-right text-gray-400">المبلغ</th>
                            <th class="px-4 py-2 text-right text-gray-400">الحالة</th>
                            <th class="px-4 py-2 text-right text-gray-400">Trust Score</th>
                            <th class="px-4 py-2 text-right text-gray-400">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user->transactions as $tx)
                            <tr class="border-t border-white/5 hover:bg-white/5 transition">
                                <td class="px-4 py-2 text-gray-400">{{ $tx->id }}</td>
                                <td class="px-4 py-2">
                                    @switch($tx->type)
                                        @case('transfer') تحويل @break
                                        @case('bill_pay') فاتورة @break
                                        @case('recharge') شحن @break
                                        @case('receive') استلام @break
                                        @default {{ $tx->type }}
                                    @endswitch
                                </td>
                                <td class="px-4 py-2 {{ $tx->type == 'transfer' || $tx->type == 'bill_pay' ? 'text-red-400' : 'text-green-400' }}">
                                    {{ $tx->type == 'transfer' || $tx->type == 'bill_pay' ? '-' : '+' }}{{ number_format($tx->amount, 2) }} EGP
                                </td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-0.5 rounded-lg text-xs
                                        {{ $tx->status == 'completed' ? 'bg-green-600/20 text-green-400' : '' }}
                                        {{ $tx->status == 'pending' ? 'bg-yellow-600/20 text-yellow-400' : '' }}
                                        {{ $tx->status == 'blocked' ? 'bg-red-600/20 text-red-400' : '' }}
                                    ">
                                        {{ $tx->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-blue-400">{{ $tx->trust_score ?? '-' }}%</td>
                                <td class="px-4 py-2 text-gray-400 text-xs">{{ $tx->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-6">لا توجد معاملات</p>
        @endif
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('trustChart');
        if (ctx) {
            new Chart(ctx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartData['labels']) !!},
                    datasets: [{
                        label: 'Trust Score',
                        data: {!! json_encode($chartData['scores']) !!},
                        borderColor: '#8B5CF6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#8B5CF6',
                        pointBorderColor: '#8B5CF6',
                        pointRadius: 5,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: { color: '#9CA3AF' }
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
