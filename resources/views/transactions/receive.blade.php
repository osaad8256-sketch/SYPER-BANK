@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">📥 استلام حوالة</h1>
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
            <div class="bg-green-600/20 w-20 h-20 rounded-full flex items-center justify-center mx-auto">
                <i class="fas fa-money-bill-wave text-green-400 text-3xl"></i>
            </div>
            <p class="text-gray-400 mt-2">أدخل بيانات الحوالة لاستلامها</p>
        </div>

        <form action="{{ route('transactions.do-receive') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2" for="reference">
                    رقم الحوالة
                </label>
                <input class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-green-500 focus:outline-none transition"
                       id="reference" name="reference" type="text" placeholder="أدخل رقم الحوالة" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2" for="sender">
                    اسم المرسل
                </label>
                <input class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-green-500 focus:outline-none transition"
                       id="sender" name="sender" type="text" placeholder="أدخل اسم المرسل" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-400 text-sm font-bold mb-2" for="amount">
                    المبلغ
                </label>
                <input class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-green-500 focus:outline-none transition"
                       id="amount" name="amount" type="number" step="0.01" placeholder="أدخل المبلغ" required>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-800 hover:from-green-700 hover:to-green-900 text-white font-bold py-3 px-4 rounded-lg transition transform hover:scale-[1.02] shadow-lg shadow-green-600/30">
                <i class="fas fa-download ml-2"></i> استلام الحوالة
            </button>
        </form>
    </div>
</div>
@endsection
