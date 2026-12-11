@extends('layouts.admin')

@section('page_title', 'تعديل مستخدم')

@section('content')
<div class="max-w-2xl mx-auto fade-in-up">

    <div class="flex items-center gap-3 mb-6">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600/20 to-purple-600/20 flex items-center justify-center">
            <i class="fas fa-user-edit text-blue-400 text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white">تعديل المستخدم</h1>
            <p class="text-gray-500 text-sm">تعديل بيانات المستخدم: {{ $user->name }}</p>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-600/20 border border-red-600/40 text-red-400 px-4 py-3 rounded-xl mb-4">
            <ul>
                @foreach($errors->all() as $error)
                    <li><i class="fas fa-exclamation-circle ml-2"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="gradient-card-premium">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">الاسم</label>
                    <input type="text" name="name" class="input-premium" value="{{ old('name', $user->name) }}" required>
                </div>

                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">البريد الإلكتروني</label>
                    <input type="email" name="email" class="input-premium" value="{{ old('email', $user->email) }}" required>
                </div>

                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">رقم الهاتف</label>
                    <input type="text" name="phone" class="input-premium" value="{{ old('phone', $user->phone) }}">
                </div>

                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">الصلاحية</label>
                    <select name="role" class="input-premium" required>
                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>👤 مستخدم</option>
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>👑 مشرف</option>
                    </select>
                </div>

                <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                    <span class="text-gray-400 text-sm">الحالة (نشط)</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                               {{ $user->is_active ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-600 rounded-full peer peer-checked:bg-green-600 transition"></div>
                    </label>
                </div>

                <div class="border-t border-white/5 pt-4">
                    <p class="text-gray-400 text-sm font-medium mb-2">تغيير كلمة المرور (اختياري)</p>
                    <div>
                        <label class="block text-gray-500 text-xs mb-1">كلمة المرور الجديدة</label>
                        <input type="password" name="password" class="input-premium" placeholder="أدخل كلمة المرور الجديدة">
                    </div>
                    <div class="mt-2">
                        <label class="block text-gray-500 text-xs mb-1">تأكيد كلمة المرور</label>
                        <input type="password" name="password_confirmation" class="input-premium" placeholder="أعد إدخال كلمة المرور">
                    </div>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="btn-premium-primary flex-1">
                    <i class="fas fa-save ml-2"></i> تحديث
                </button>
                <a href="{{ route('admin.users') }}" class="flex-1 px-4 py-3 rounded-xl bg-white/5 text-gray-300 hover:text-white hover:bg-white/10 transition text-center">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
