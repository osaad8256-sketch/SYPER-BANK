@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-white">🛡️ سجل الأمان</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-white">
            <i class="fas fa-arrow-right ml-1"></i> العودة
        </a>
    </div>

    <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700">
        <table class="w-full">
            <thead class="bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-right text-gray-300">#</th>
                    <th class="px-6 py-3 text-right text-gray-300">المستخدم</th>
                    <th class="px-6 py-3 text-right text-gray-300">الحدث</th>
                    <th class="px-6 py-3 text-right text-gray-300">الخطورة</th>
                    <th class="px-6 py-3 text-right text-gray-300">الوصف</th>
                    <th class="px-6 py-3 text-right text-gray-300">التاريخ</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                    <tr class="border-b border-gray-700 hover:bg-gray-700/50 transition">
                        <td class="px-6 py-4 text-gray-300">{{ $log->id }}</td>
                        <td class="px-6 py-4 text-white">{{ $log->user->name ?? 'مجهول' }}</td>
                        <td class="px-6 py-4 text-gray-300">{{ $log->event_type }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-lg text-xs
                                {{ $log->severity == 'critical' ? 'bg-red-600/20 text-red-400' : '' }}
                                {{ $log->severity == 'warning' ? 'bg-yellow-600/20 text-yellow-400' : '' }}
                                {{ $log->severity == 'info' ? 'bg-blue-600/20 text-blue-400' : '' }}
                            ">
                                {{ $log->severity }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-300">{{ $log->description }}</td>
                        <td class="px-6 py-4 text-gray-400 text-sm">{{ $log->created_at->diffForHumans() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
