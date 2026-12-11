@extends('layouts.admin')

@section('page_title', 'إدارة المستخدمين')

@section('content')
<div class="space-y-6 fade-in-up">

    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600/20 to-purple-600/20 flex items-center justify-center">
                <i class="fas fa-users text-blue-400 text-2xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-white">إدارة المستخدمين</h1>
                <p class="text-gray-500 text-sm">عرض وإدارة جميع مستخدمي النظام</p>
            </div>
        </div>
        <button onclick="document.getElementById('addUserModal').classList.remove('hidden')"
                class="btn-premium-primary text-sm inline-flex items-center justify-center px-6 py-3">
            <i class="fas fa-user-plus ml-2"></i> إضافة مستخدم
        </button>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="stat-premium text-center p-3">
            <p class="text-gray-400 text-xs">الإجمالي</p>
            <p class="text-white text-xl font-bold">{{ $stats['total'] }}</p>
        </div>
        <div class="stat-premium text-center p-3">
            <p class="text-gray-400 text-xs">نشط</p>
            <p class="text-green-400 text-xl font-bold">{{ $stats['active'] }}</p>
        </div>
        <div class="stat-premium text-center p-3">
            <p class="text-gray-400 text-xs">موقف</p>
            <p class="text-red-400 text-xl font-bold">{{ $stats['inactive'] }}</p>
        </div>
        <div class="stat-premium text-center p-3">
            <p class="text-gray-400 text-xs">موثق</p>
            <p class="text-blue-400 text-xl font-bold">{{ $stats['verified'] ?? 0 }}</p>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="gradient-card-premium">
        <form method="GET" class="flex flex-wrap gap-3 items-center">
            <div class="flex-1 min-w-[180px]">
                <input type="text" name="search" class="input-premium" placeholder="🔍 بحث باسم أو بريد..."
                       value="{{ request('search') }}">
            </div>
            <select name="role" class="input-premium w-auto min-w-[120px]">
                <option value="all">كل الصلاحيات</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>مشرف</option>
                <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>مستخدم</option>
            </select>
            <select name="status" class="input-premium w-auto min-w-[120px]">
                <option value="all">كل الحالات</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>موقف</option>
            </select>
            <button type="submit" class="btn-premium-primary text-sm inline-flex items-center justify-center px-6 py-3">
                <i class="fas fa-search ml-2"></i> بحث
            </button>
            @if(request()->has('search') || request()->has('role') || request()->has('status'))
                <a href="{{ route('admin.users') }}" class="px-4 py-3 rounded-xl bg-gray-600/20 text-gray-400 hover:text-white hover:bg-gray-600/30 transition inline-flex items-center justify-center">
                    <i class="fas fa-times ml-2"></i> إلغاء
                </a>
            @endif
        </form>
    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="bg-green-600/20 border border-green-600/40 text-green-400 px-4 py-3 rounded-xl">
            <i class="fas fa-check-circle ml-2"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-600/20 border border-red-600/40 text-red-400 px-4 py-3 rounded-xl">
            <i class="fas fa-exclamation-circle ml-2"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Users Table -->
    <div class="gradient-card-premium overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-white/5">
                    <tr>
                        <th class="px-4 py-3 text-right text-gray-400 text-sm">#</th>
                        <th class="px-4 py-3 text-right text-gray-400 text-sm">المستخدم</th>
                        <th class="px-4 py-3 text-right text-gray-400 text-sm">البريد</th>
                        <th class="px-4 py-3 text-right text-gray-400 text-sm">الهاتف</th>
                        <th class="px-4 py-3 text-right text-gray-400 text-sm">الرصيد</th>
                        <th class="px-4 py-3 text-right text-gray-400 text-sm">المعاملات</th>
                        <th class="px-4 py-3 text-right text-gray-400 text-sm">Trust Score</th>
                        <th class="px-4 py-3 text-right text-gray-400 text-sm">الصلاحية</th>
                        <th class="px-4 py-3 text-right text-gray-400 text-sm">الحالة</th>
                        <th class="px-4 py-3 text-right text-gray-400 text-sm">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="border-t border-white/5 hover:bg-white/5 transition">
                            <td class="px-4 py-3 text-gray-400 text-sm">{{ $user->id }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center text-white text-xs font-bold">
                                        {{ substr($user->name, 0, 2) }}
                                    </div>
                                    <span class="text-white text-sm flex items-center gap-1">
                                        {{ $user->name }}
                                        @if($user->isVerified())
                                            <span class="text-blue-400 text-[10px]" title="✅ موثق">
                                                <i class="fas fa-check-circle"></i>
                                            </span>
                                        @endif
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-gray-300 text-sm">{{ $user->email }}</td>
                            <td class="px-4 py-3 text-gray-400 text-sm">{{ $user->phone ?? '-' }}</td>
                            <td class="px-4 py-3 text-green-400 text-sm">{{ number_format($user->wallet->balance ?? 0, 2) }}</td>
                            <td class="px-4 py-3 text-gray-300 text-sm">{{ $user->transactions->count() }}</td>
                            <td class="px-4 py-3">
                                <span class="text-sm font-bold
                                    {{ ($user->trust_score_avg ?? 0) >= 80 ? 'text-green-400' :
                                       (($user->trust_score_avg ?? 0) >= 50 ? 'text-yellow-400' : 'text-red-400') }}">
                                    {{ number_format($user->trust_score_avg ?? 0, 1) }}%
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-lg text-xs
                                    {{ $user->role == 'admin' ? 'bg-purple-600/20 text-purple-400' : 'bg-blue-600/20 text-blue-400' }}">
                                    {{ $user->role == 'admin' ? '👑 مشرف' : '👤 مستخدم' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-lg text-xs
                                    {{ $user->is_active ? 'bg-green-600/20 text-green-400' : 'bg-red-600/20 text-red-400' }}">
                                    {{ $user->is_active ? '🟢 نشط' : '🔴 موقف' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <!-- View Details Button -->
                                    <a href="{{ route('admin.users.show', $user->id) }}"
                                       class="p-2 rounded-lg bg-blue-600/20 text-blue-400 hover:bg-blue-600/30 transition inline-flex items-center justify-center w-8 h-8"
                                       title="تفاصيل">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                       class="p-2 rounded-lg bg-blue-600/20 text-blue-400 hover:bg-blue-600/30 transition inline-flex items-center justify-center w-8 h-8"
                                       title="تعديل">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>

                                    <!-- Toggle Button -->
                                    @if($user->email !== 'admin@cyberbank.com')
                                        <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="p-2 rounded-lg {{ $user->is_active ? 'bg-red-600/20 text-red-400 hover:bg-red-600/30' : 'bg-green-600/20 text-green-400 hover:bg-green-600/30' }} transition inline-flex items-center justify-center w-8 h-8"
                                                    title="{{ $user->is_active ? 'تعطيل' : 'تفعيل' }}">
                                                <i class="fas {{ $user->is_active ? 'fa-ban' : 'fa-check' }} text-xs"></i>
                                            </button>
                                        </form>

                                        <!-- Delete Button -->
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline"
                                              onsubmit="return confirm('⚠️ هل أنت متأكد من حذف هذا المستخدم؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-2 rounded-lg bg-red-600/20 text-red-400 hover:bg-red-600/30 transition inline-flex items-center justify-center w-8 h-8"
                                                    title="حذف">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="p-2 rounded-lg bg-gray-600/20 text-gray-500 inline-flex items-center justify-center w-8 h-8" title="لا يمكن التعديل">
                                            <i class="fas fa-lock text-xs"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-12 text-gray-500">
                                <i class="fas fa-users text-4xl mb-3 block opacity-20"></i>
                                <p>لا يوجد مستخدمين</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-white/5">
            {{ $users->appends(request()->query())->links() }}
        </div>
    </div>

</div>

<!-- ===== Add User Modal ===== -->
<div id="addUserModal" class="fixed inset-0 bg-[#080b14]/90 backdrop-blur-xl z-50 hidden flex items-center justify-center">
    <div class="bg-[#1a1f2e] rounded-3xl p-8 max-w-lg w-full mx-4 border border-white/5 shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-white">
                <i class="fas fa-user-plus text-blue-400 ml-2"></i> إضافة مستخدم جديد
            </h3>
            <button onclick="document.getElementById('addUserModal').classList.add('hidden')"
                    class="text-gray-400 hover:text-white text-2xl">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">الاسم</label>
                    <input type="text" name="name" class="input-premium" placeholder="أدخل الاسم" required>
                    @error('name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">البريد الإلكتروني</label>
                    <input type="email" name="email" class="input-premium" placeholder="أدخل البريد" required>
                    @error('email')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">رقم الهاتف</label>
                    <input type="text" name="phone" class="input-premium" placeholder="أدخل رقم الهاتف">
                    @error('phone')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">كلمة المرور</label>
                    <input type="password" name="password" class="input-premium" placeholder="أدخل كلمة المرور" required>
                    @error('password')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" class="input-premium" placeholder="أعد إدخال كلمة المرور" required>
                </div>
                <div>
                    <label class="block text-gray-400 text-sm font-medium mb-1">الصلاحية</label>
                    <select name="role" class="input-premium" required>
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>👤 مستخدم</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>👑 مشرف</option>
                    </select>
                    @error('role')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="btn-premium-primary flex-1 inline-flex items-center justify-center">
                    <i class="fas fa-save ml-2"></i> إنشاء
                </button>
                <button type="button" onclick="document.getElementById('addUserModal').classList.add('hidden')"
                        class="flex-1 px-4 py-3 rounded-xl bg-white/5 text-gray-300 hover:text-white hover:bg-white/10 transition inline-flex items-center justify-center">
                    إلغاء
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Close modal on outside click
document.getElementById('addUserModal')?.addEventListener('click', function(e) {
    if (e.target === this) this.classList.add('hidden');
});

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.getElementById('addUserModal')?.classList.add('hidden');
    }
});
</script>
@endsection
