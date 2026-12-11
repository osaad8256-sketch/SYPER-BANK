@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-gray-800 rounded-xl p-8 border border-gray-700 text-center">
        <div class="bg-yellow-600/20 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-shield-alt text-yellow-400 text-3xl"></i>
        </div>

        <h2 class="text-2xl font-bold text-white mb-2">🔐 تحقق أمني إضافي</h2>
        <p class="text-gray-400 mb-6">تم إرسال كود التحقق إلى بريدك الإلكتروني</p>

        @if(session('otp_sent'))
            <div class="bg-green-600/20 border border-green-600 text-green-400 px-4 py-3 rounded-lg mb-4">
                {{ session('otp_sent') }}
            </div>
        @endif

        @error('otp')
            <div class="bg-red-600/20 border border-red-600 text-red-400 px-4 py-3 rounded-lg mb-4">
                {{ $message }}
            </div>
        @endif

        <form action="{{ route('transactions.verify-otp') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block text-gray-400 text-sm font-bold mb-2" for="otp">
                    كود التحقق (6 أرقام)
                </label>
                <input class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white text-center text-2xl tracking-widest focus:border-yellow-500 focus:outline-none transition"
                       id="otp" name="otp" type="text" maxlength="6" placeholder="_ _ _ _ _ _" required>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-yellow-600 to-yellow-800 hover:from-yellow-700 hover:to-yellow-900 text-white font-bold py-3 px-4 rounded-lg transition transform hover:scale-[1.02] shadow-lg shadow-yellow-600/30">
                <i class="fas fa-check ml-2"></i> تأكيد
            </button>
        </form>

        <div class="mt-4">
            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-400 text-sm">
                <i class="fas fa-arrow-right ml-1"></i> العودة للرئيسية
            </a>
        </div>
    </div>
</div>
@endsection
