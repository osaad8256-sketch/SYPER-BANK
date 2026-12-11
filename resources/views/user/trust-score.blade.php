@extends('layouts.app')

@section('page_title', 'Trust Score')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 fade-in-up">

    <!-- Header -->
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-600/20 to-blue-600/20 flex items-center justify-center">
            <i class="fas fa-shield-alt text-purple-400 text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white">Trust Score</h1>
            <p class="text-gray-500 text-sm">تحليل مستوى الثقة والأمان الخاص بك</p>
        </div>
    </div>

    <!-- ===== Trust Score Overview ===== -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="gradient-card-premium text-center p-4">
            <p class="text-gray-400 text-xs">المتوسط</p>
            <p class="text-2xl font-bold text-blue-400">{{ number_format($stats['avg'], 1) }}%</p>
        </div>
        <div class="gradient-card-premium text-center p-4">
            <p class="text-gray-400 text-xs">الأعلى</p>
            <p class="text-2xl font-bold text-green-400">{{ number_format($stats['max'], 1) }}%</p>
        </div>
        <div class="gradient-card-premium text-center p-4">
            <p class="text-gray-400 text-xs">الأدنى</p>
            <p class="text-2xl font-bold text-red-400">{{ number_format($stats['min'], 1) }}%</p>
        </div>
        <div class="gradient-card-premium text-center p-4">
            <p class="text-gray-400 text-xs">عدد القياسات</p>
            <p class="text-2xl font-bold text-white">{{ $stats['count'] }}</p>
        </div>
    </div>

    <!-- ===== Trust Score Breakdown (التفاصيل) ===== -->
    <div class="gradient-card-premium">
        <h3 class="text-white font-bold mb-4 flex items-center gap-2">
            <i class="fas fa-chart-pie text-purple-400"></i> تحليل Trust Score بالتفصيل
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

    <!-- ===== Risk Distribution ===== -->
    <div class="gradient-card-premium">
        <h3 class="text-white font-bold mb-4">📊 توزيع المخاطر</h3>
        <div class="grid grid-cols-3 gap-4">
            <div class="text-center p-3 rounded-xl bg-green-600/10 border border-green-500/20">
                <p class="text-green-400 text-2xl font-bold">{{ $stats['low_risk'] }}</p>
                <p class="text-gray-400 text-xs">🟢 منخفض</p>
            </div>
            <div class="text-center p-3 rounded-xl bg-yellow-600/10 border border-yellow-500/20">
                <p class="text-yellow-400 text-2xl font-bold">{{ $stats['medium_risk'] }}</p>
                <p class="text-gray-400 text-xs">🟡 متوسط</p>
            </div>
            <div class="text-center p-3 rounded-xl bg-red-600/10 border border-red-500/20">
                <p class="text-red-400 text-2xl font-bold">{{ $stats['high_risk'] }}</p>
                <p class="text-gray-400 text-xs">🔴 مرتفع</p>
            </div>
        </div>
    </div>

    <!-- ===== Trust Score Chart ===== -->
    <div class="gradient-card-premium">
        <h3 class="text-white font-bold mb-4">📈 تطور Trust Score (آخر 7 أيام)</h3>
        <div class="relative" style="height: 250px;">
            <canvas id="trustChart"></canvas>
        </div>
    </div>

    <!-- ===== Trust Score History ===== -->
    <div class="gradient-card-premium">
        <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
            <i class="fas fa-history text-purple-400"></i> تاريخ Trust Score
        </h3>

        @if($scores->count() > 0)
            <div class="space-y-3 max-h-96 overflow-y-auto">
                @foreach($scores as $score)
                    <div class="flex justify-between items-center p-4 rounded-xl bg-white/5 hover:bg-white/10 transition">
                        <div>
                            <div class="text-sm text-white">{{ $score->created_at->diffForHumans() }}</div>
                            <div class="text-xs text-gray-500">الجلسة: {{ $score->session_id ?? 'غير معروف' }}</div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <div class="text-sm font-bold text-white">{{ $score->score }}%</div>
                                <div class="text-xs text-gray-500">الإجراء: {{ $score->triggered_action }}</div>
                            </div>
                            <span class="px-3 py-1 rounded-lg text-xs font-medium
                                {{ $score->risk_level == 'low' ? 'bg-green-600/20 text-green-400' :
                                   ($score->risk_level == 'medium' ? 'bg-yellow-600/20 text-yellow-400' :
                                   'bg-red-600/20 text-red-400') }}">
                                {{ $score->risk_level == 'low' ? '🟢 منخفض' :
                                   ($score->risk_level == 'medium' ? '🟡 متوسط' : '🔴 مرتفع') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 text-center text-sm text-gray-500">
                عرض {{ $scores->count() }} من أصل {{ \App\Models\TrustScore::where('user_id', $user->id)->count() }} سجل
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <i class="fas fa-inbox text-4xl mb-3 block opacity-20"></i>
                <p>لا توجد سجلات Trust Score حتى الآن</p>
                <p class="text-sm text-gray-600 mt-1">قم بإجراء بعض المعاملات لبناء ملف سلوكي</p>
            </div>
        @endif
    </div>

    <!-- ===== What is Trust Score ===== -->
    <div class="gradient-card-premium border-blue-500/20">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-600/20 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-info-circle text-blue-400 text-xl"></i>
            </div>
            <div>
                <h4 class="text-white font-bold">ما هو Trust Score؟</h4>
                <p class="text-gray-400 text-sm mt-1 leading-relaxed">
                    Trust Score هو مقياس أمان يعتمد على <span class="text-blue-400">CyberDNA</span>،
                    يحلل سلوكك الرقمي (سرعة الكتابة، حركة الماوس، نوع الجهاز، الموقع)
                    لتقييم مدى ثقة النظام في هويتك. كلما زادت النسبة، زادت ثقة النظام.
                </p>
                <div class="flex flex-wrap gap-2 mt-3">
                    <span class="px-3 py-1 rounded-full text-xs bg-green-600/20 text-green-400 border border-green-600/20">
                        🟢 80-100% آمن
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs bg-yellow-600/20 text-yellow-400 border border-yellow-600/20">
                        🟡 50-79% متوسط
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs bg-red-600/20 text-red-400 border border-red-600/20">
                        🔴 0-49% خطر
                    </span>
                </div>
            </div>
        </div>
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
