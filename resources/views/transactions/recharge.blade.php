@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">💳 شحن رصيد</h1>
        <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white">
            <i class="fas fa-arrow-right ml-1"></i> العودة
        </a>
    </div>

    @if(session('error'))
        <div class="bg-red-600/20 border border-red-600 text-red-400 px-4 py-3 rounded-lg mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-gray-800 rounded-xl p-8 border border-gray-700">
        <div class="text-center mb-6">
            <div class="bg-purple-600/20 w-20 h-20 rounded-full flex items-center justify-center mx-auto">
                <i class="fas fa-wallet text-purple-400 text-3xl"></i>
            </div>
            <p class="text-gray-400 mt-2">أدخل بيانات البطاقة لشحن الرصيد</p>
        </div>

        <form action="{{ route('transactions.do-recharge') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2" for="amount">
                    المبلغ
                </label>
                <input class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-purple-500 focus:outline-none transition"
                       id="amount" name="amount" type="number" step="0.01" placeholder="أدخل المبلغ" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-400 text-sm font-bold mb-2" for="card_number">
                    رقم البطاقة
                </label>
                <input class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-purple-500 focus:outline-none transition"
                       id="card_number" name="card_number" type="text" placeholder="XXXX-XXXX-XXXX-XXXX" required>
            </div>

            <div class="bg-gradient-to-r from-purple-600/20 to-pink-600/20 rounded-lg p-4 mb-6 border border-purple-500/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-300 text-sm">
                            <i class="fas fa-shield-alt text-purple-400 ml-1"></i>
                            CyberDNA Protection
                        </p>
                        <p class="text-gray-500 text-xs mt-1">سيتم تحليل سلوكك الرقمي لحماية عملية الشحن</p>
                    </div>
                    <div class="text-green-400">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-purple-800 hover:from-purple-700 hover:to-purple-900 text-white font-bold py-3 px-4 rounded-lg transition transform hover:scale-[1.02] shadow-lg shadow-purple-600/30">
                <i class="fas fa-plus-circle ml-2"></i> شحن الرصيد
            </button>
        </form>
    </div>
</div>
@endsection
