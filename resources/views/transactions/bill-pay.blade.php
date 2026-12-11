@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">📄 دفع فاتورة</h1>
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
        <form action="{{ route('transactions.pay-bill') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2" for="bill_type">
                    نوع الفاتورة
                </label>
                <select class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-blue-500 focus:outline-none transition"
                        id="bill_type" name="bill_type" required>
                    <option value="">اختر نوع الفاتورة</option>
                    <option value="electricity">⚡ كهرباء</option>
                    <option value="gas">🔥 غاز</option>
                    <option value="water">💧 مياه</option>
                    <option value="internet">🌐 إنترنت</option>
                    <option value="phone">📱 تليفون</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2" for="account_number">
                    رقم المشترك
                </label>
                <input class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-blue-500 focus:outline-none transition"
                       id="account_number" name="account_number" type="text" placeholder="أدخل رقم المشترك" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-400 text-sm font-bold mb-2" for="amount">
                    المبلغ
                </label>
                <input class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-blue-500 focus:outline-none transition"
                       id="amount" name="amount" type="number" step="0.01" placeholder="أدخل المبلغ" required>
            </div>

            <div class="bg-gradient-to-r from-green-600/20 to-blue-600/20 rounded-lg p-4 mb-6 border border-green-500/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-300 text-sm">
                            <i class="fas fa-shield-alt text-green-400 ml-1"></i>
                            CyberDNA Protection
                        </p>
                        <p class="text-gray-500 text-xs mt-1">سيتم تحليل سلوكك الرقمي لحماية عملية الدفع</p>
                    </div>
                    <div class="text-green-400">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-800 hover:from-green-700 hover:to-green-900 text-white font-bold py-3 px-4 rounded-lg transition transform hover:scale-[1.02] shadow-lg shadow-green-600/30">
                <i class="fas fa-file-invoice ml-2"></i> دفع الفاتورة
            </button>
        </form>
    </div>
</div>
@endsection
