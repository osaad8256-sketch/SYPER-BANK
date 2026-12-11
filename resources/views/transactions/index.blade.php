@extends('layouts.app')

@section('content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">📊 سجل المعاملات</h1>
        <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white">
            <i class="fas fa-arrow-right ml-1"></i> العودة
        </a>
    </div>

    <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700">
        @if($transactions->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-right text-gray-300 text-sm">#</th>
                        <th class="px-6 py-3 text-right text-gray-300 text-sm">النوع</th>
                        <th class="px-6 py-3 text-right text-gray-300 text-sm">المبلغ</th>
                        <th class="px-6 py-3 text-right text-gray-300 text-sm">المرجع</th>
                        <th class="px-6 py-3 text-right text-gray-300 text-sm">الحالة</th>
                        <th class="px-6 py-3 text-right text-gray-300 text-sm">التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                        <tr class="border-b border-gray-700 hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4 text-gray-400 text-sm">{{ $transaction->id }}</td>
                            <td class="px-6 py-4 text-white">
                                @switch($transaction->type)
                                    @case('transfer') تحويل @break
                                    @case('bill_pay') دفع فاتورة @break
                                    @case('recharge') شحن @break
                                    @case('receive') استلام @break
                                    @default {{ $transaction->type }}
                                @endswitch
                            </td>
                            <td class="px-6 py-4 {{ $transaction->type == 'transfer' ? 'text-red-400' : 'text-green-400' }}">
                                {{ $transaction->type == 'transfer' ? '-' : '+' }}{{ number_format($transaction->amount, 2) }} EGP
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-sm">{{ $transaction->reference ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-lg text-xs
                                    {{ $transaction->status == 'completed' ? 'bg-green-600/20 text-green-400' : '' }}
                                    {{ $transaction->status == 'pending' ? 'bg-yellow-600/20 text-yellow-400' : '' }}
                                    {{ $transaction->status == 'failed' ? 'bg-red-600/20 text-red-400' : '' }}
                                    {{ $transaction->status == 'blocked' ? 'bg-red-600/20 text-red-400' : '' }}
                                ">
                                    {{ $transaction->status == 'completed' ? '✅ تمت' : '' }}
                                    {{ $transaction->status == 'pending' ? '⏳ معلقة' : '' }}
                                    {{ $transaction->status == 'failed' ? '❌ فشلت' : '' }}
                                    {{ $transaction->status == 'blocked' ? '🚫 محظورة' : '' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-sm">{{ $transaction->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">
                {{ $transactions->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-400">
                <i class="fas fa-inbox text-4xl mb-3 block"></i>
                <p>لا توجد معاملات حتى الآن</p>
                <a href="{{ route('transactions.create') }}" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                    <i class="fas fa-plus ml-1"></i> أول عملية تحويل
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
