@extends('layouts.app')

@section('page_title', 'تأكيد البريد الإلكتروني')

@section('content')
<div class="max-w-md mx-auto fade-in-up">
    <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700 text-center">

        <!-- Icon -->
        <div class="w-20 h-20 rounded-full bg-blue-600/20 flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-envelope text-blue-400 text-3xl"></i>
        </div>

        <!-- Title -->
        <h2 class="text-2xl font-bold text-white mb-2">📧 تأكيد البريد الإلكتروني</h2>
        <p class="text-gray-400 text-sm mb-6">
            تم إرسال رابط تأكيد إلى بريدك الإلكتروني.<br>
            يرجى الضغط على الرابط لتفعيل حسابك.
        </p>

        <!-- Success Message -->
        @if (session('resent'))
            <div class="bg-green-600/20 border border-green-600/40 text-green-400 px-4 py-3 rounded-xl mb-4">
                ✅ تم إرسال رابط تأكيد جديد إلى بريدك الإلكتروني
            </div>
        @endif

        <!-- Resend Form -->
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-3 rounded-xl transition transform hover:scale-[1.02] shadow-lg shadow-blue-600/20">
                <i class="fas fa-redo ml-2"></i> إعادة إرسال رابط التأكيد
            </button>
        </form>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="text-gray-500 hover:text-gray-300 text-sm transition">
                <i class="fas fa-sign-out-alt ml-1"></i> تسجيل الخروج
            </button>
        </form>
    </div>
</div>
@endsection
