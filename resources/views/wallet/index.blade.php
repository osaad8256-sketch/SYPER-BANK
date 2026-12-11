@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold text-white mb-6">💳 محفظتي</h1>

    <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl p-8 text-white">
        <div class="text-center">
            <p class="text-blue-200 text-sm">الرصيد الحالي</p>
            <p class="text-5xl font-bold mt-2">{{ number_format($wallet->balance ?? 0, 2) }} EGP</p>
            <div class="mt-4 flex justify-center space-x-4">
                <span class="bg-white/20 px-4 py-1 rounded-full text-sm">{{ $wallet->currency ?? 'EGP' }}</span>
                <span class="bg-white/20 px-4 py-1 rounded-full text-sm">🟢 نشط</span>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-gray-800 rounded-xl p-6 border border-gray-700">
            <h3 class="text-gray-400 text-sm mb-2">إجمالي المعاملات</h3>
            <p class="text-white text-2xl font-bold">{{ auth()->user()->transactions->count() }}</p>
        </div>
        <div class="bg-gray-800 rounded-xl p-6 border border-gray-700">
            <h3 class="text-gray-400 text-sm mb-2">إجمالي المصروف</h3>
            <p class="text-red-400 text-2xl font-bold">{{ number_format(auth()->user()->transactions->where('type', 'transfer')->sum('amount'), 2) }} EGP</p>
        </div>
    </div>
</div>
@endsection
