<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CyberBank') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-color: {{ config('app.primary_color', '#2563eb') }};
            --secondary-color: {{ config('app.secondary_color', '#7c3aed') }};
        }
        .gradient-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-arabic antialiased bg-[#0a0e17] text-white">
    <div class="min-h-screen flex">

        <!-- ===== SIDEBAR ===== -->
        <aside class="fixed right-0 top-0 h-full w-72 z-50 hidden md:block overflow-y-auto" style="background: linear-gradient(180deg, #0a0e17 0%, #111827 100%); border-left: 1px solid rgba(255,255,255,0.05);">
            <div class="p-6 h-full flex flex-col">

                <!-- Logo -->
                <div class="flex items-center gap-3 mb-8 pb-6 border-b border-white/5">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center shadow-lg shadow-blue-600/20">
                        <i class="fas fa-university text-white text-xl"></i>
                    </div>
                    <div>
                        <span class="text-white text-xl font-bold">{{ config('app.name', 'CyberBank') }}</span>
                        <span class="text-[10px] text-gray-500 block">v2.0 Pro</span>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200 {{ request()->routeIs('dashboard') ? 'text-white bg-blue-600/10 border border-blue-500/20' : '' }}">
                        <i class="fas fa-home w-5 text-center {{ request()->routeIs('dashboard') ? 'text-blue-400' : '' }}"></i>
                        <span class="text-sm font-medium">الرئيسية</span>
                        @if(request()->routeIs('dashboard'))
                            <span class="mr-auto w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                        @endif
                    </a>

                    <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200 {{ request()->routeIs('transactions.index') ? 'text-white bg-blue-600/10 border border-blue-500/20' : '' }}">
                        <i class="fas fa-exchange-alt w-5 text-center {{ request()->routeIs('transactions.index') ? 'text-blue-400' : '' }}"></i>
                        <span class="text-sm font-medium">المعاملات</span>
                    </a>

                    <a href="{{ route('wallet.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200 {{ request()->routeIs('wallet.*') ? 'text-white bg-blue-600/10 border border-blue-500/20' : '' }}">
                        <i class="fas fa-wallet w-5 text-center {{ request()->routeIs('wallet.*') ? 'text-blue-400' : '' }}"></i>
                        <span class="text-sm font-medium">المحفظة</span>
                    </a>

                    <a href="{{ route('trust-score') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all duration-200 {{ request()->routeIs('trust-score') ? 'text-white bg-blue-600/10 border border-blue-500/20' : '' }}">
                        <i class="fas fa-shield-alt w-5 text-center {{ request()->routeIs('trust-score') ? 'text-blue-400' : '' }}"></i>
                        <span class="text-sm font-medium">Trust Score</span>
                    </a>

                    <div class="relative my-4">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-white/5"></div>
                        </div>
                        <div class="relative flex justify-center">
                            <span class="bg-[#111827] px-3 text-[10px] text-gray-600 font-bold tracking-wider">الخدمات السريعة</span>
                        </div>
                    </div>

                    <a href="{{ route('transactions.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-blue-400 hover:text-blue-300 hover:bg-blue-600/10 transition-all duration-200">
                        <i class="fas fa-paper-plane w-5 text-center text-blue-400"></i>
                        <span class="text-sm font-medium">تحويل أموال</span>
                    </a>

                    <a href="{{ route('transactions.bill-pay') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-400 hover:text-emerald-300 hover:bg-emerald-600/10 transition-all duration-200">
                        <i class="fas fa-file-invoice w-5 text-center text-emerald-400"></i>
                        <span class="text-sm font-medium">دفع فواتير</span>
                    </a>

                    <a href="{{ route('transactions.recharge') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-purple-400 hover:text-purple-300 hover:bg-purple-600/10 transition-all duration-200">
                        <i class="fas fa-plus-circle w-5 text-center text-purple-400"></i>
                        <span class="text-sm font-medium">شحن رصيد</span>
                    </a>

                    <a href="{{ route('transactions.receive') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-amber-400 hover:text-amber-300 hover:bg-amber-600/10 transition-all duration-200">
                        <i class="fas fa-download w-5 text-center text-amber-400"></i>
                        <span class="text-sm font-medium">استلام حوالة</span>
                    </a>

                    <div class="relative my-4">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-white/5"></div>
                        </div>
                    </div>

                    @if(auth()->user()->role == 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-purple-400 hover:text-purple-300 hover:bg-purple-600/10 transition-all duration-200">
                            <i class="fas fa-shield-alt w-5 text-center text-purple-400"></i>
                            <span class="text-sm font-medium">لوحة المشرف</span>
                            <span class="mr-auto text-[8px] bg-purple-600/20 text-purple-400 px-2 py-0.5 rounded-full">Admin</span>
                        </a>
                    @endif
                </nav>

                <div class="mt-4 pt-4 border-t border-white/5">
                    <div class="flex items-center justify-center gap-2 bg-blue-600/10 border border-blue-500/20 rounded-xl px-4 py-2.5">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        <span class="text-[11px] text-gray-400 font-medium">CyberDNA Active</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- ===== MAIN CONTENT ===== -->
        <main class="flex-1 md:mr-72">

            <header class="sticky top-0 z-40 bg-[#0a0e17]/80 backdrop-blur-xl border-b border-white/5">
                <div class="flex flex-wrap items-center justify-between px-4 sm:px-6 py-3 gap-3">

                    <div class="flex items-center gap-3">
                        <button id="mobileMenuBtn" class="md:hidden text-gray-400 hover:text-white text-xl">
                            <i class="fas fa-bars"></i>
                        </button>
                        <div>
                            <h2 class="text-lg sm:text-xl font-bold text-white">@yield('page_title', config('app.name', 'CyberBank'))</h2>
                            <p class="text-xs text-gray-600 hidden sm:block">{{ config('app.description', 'نظام مصرفي رقمي آمن') }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-4 flex-wrap">

                        <!-- Notifications -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="relative text-gray-400 hover:text-white transition p-2 rounded-lg hover:bg-white/5">
                                <i class="fas fa-bell text-lg sm:text-xl"></i>
                                @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                                @if($unreadCount > 0)
                                    <span class="absolute -top-0.5 -right-0.5 w-5 h-5 bg-gradient-to-br from-red-500 to-pink-500 rounded-full text-[10px] flex items-center justify-center text-white font-bold shadow-lg shadow-red-500/30">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </button>

                            <div x-show="open" @click.away="open = false"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 transform scale-95"
                                 x-transition:enter-end="opacity-100 transform scale-100"
                                 class="absolute left-0 mt-2 w-72 sm:w-80 bg-[#1a1f2e] rounded-2xl shadow-2xl border border-white/5 py-2 z-50 max-h-96 overflow-y-auto">
                                <div class="px-4 py-2 border-b border-white/5 flex justify-between items-center">
                                    <span class="text-white font-bold text-sm">الإشعارات</span>
                                </div>
                                @php $notifications = auth()->user()->notifications()->limit(5)->get(); @endphp
                                @if($notifications->count() > 0)
                                    @foreach($notifications as $notification)
                                        <div class="px-4 py-3 hover:bg-white/5 transition border-b border-white/5 last:border-0">
                                            <div class="text-sm text-white">{{ $notification->data['message'] ?? 'إشعار جديد' }}</div>
                                            <div class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="px-4 py-6 text-center text-gray-500 text-sm">
                                        <i class="fas fa-inbox text-2xl mb-2 block opacity-30"></i>
                                        لا توجد إشعارات
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- ===== USER (مع علامة التوثيق) ===== -->
                        <div class="flex items-center gap-2 sm:gap-3">
                            <div class="text-left hidden sm:block">
                                <div class="text-sm font-bold text-white flex items-center gap-2">
                                    {{ Auth::user()->name }}
                                    @if(Auth::user()->isVerified())
                                        <span class="text-blue-400 text-xs" title="✅ حساب موثق">
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                    @else
                                        <span class="text-yellow-400 text-xs" title="⚠️ الحساب غير موثق">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </span>
                                    @endif
                                </div>
                                <div class="text-[10px] text-gray-500">{{ ucfirst(Auth::user()->role ?? 'user') }}</div>
                            </div>

                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center shadow-lg shadow-blue-600/20 ring-2 ring-blue-600/20 relative">
                                <span class="text-white font-bold text-xs sm:text-sm">{{ substr(Auth::user()->name, 0, 2) }}</span>
                                @if(Auth::user()->isVerified())
                                    <span class="absolute -bottom-0.5 -right-0.5 text-[10px] text-blue-400">
                                        <i class="fas fa-check-circle"></i>
                                    </span>
                                @endif
                            </div>

                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="text-gray-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition">
                                    <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                                </button>

                                <div x-show="open" @click.away="open = false"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 transform scale-95"
                                     x-transition:enter-end="opacity-100 transform scale-100"
                                     class="absolute left-0 mt-2 w-52 bg-[#1a1f2e] rounded-2xl shadow-2xl border border-white/5 py-2 z-50 overflow-hidden">

                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-gray-300 hover:text-white hover:bg-white/5 transition text-sm">
                                        <i class="fas fa-user-cog text-blue-400 w-5"></i> الملف الشخصي
                                    </a>

                                    @if(auth()->user()->role == 'admin')
                                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-purple-300 hover:text-white hover:bg-white/5 transition text-sm">
                                            <i class="fas fa-shield-alt text-purple-400 w-5"></i> لوحة المشرف
                                        </a>
                                    @endif

                                    <div class="border-t border-white/5 my-1"></div>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-right flex items-center gap-3 px-4 py-2.5 text-red-400 hover:text-red-300 hover:bg-white/5 transition text-sm">
                                            <i class="fas fa-sign-out-alt w-5"></i> تسجيل الخروج
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-4 sm:p-6">
                @yield('content')
            </div>

            <footer class="border-t border-white/5 py-4 px-6 text-center">
                <p class="text-gray-600 text-sm">© 2026 {{ config('app.name', 'CyberBank') }}. جميع الحقوق محفوظة</p>
                <p class="text-gray-700 text-xs mt-1 flex items-center justify-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                    CyberDNA Protected
                </p>
            </footer>
        </main>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="fixed inset-0 bg-[#0a0e17]/98 backdrop-blur-2xl z-50 hidden">
        <div class="p-6 h-full overflow-y-auto">
            <button id="closeMobileMenu" class="text-gray-400 hover:text-white mb-6 text-2xl">
                <i class="fas fa-times"></i>
            </button>

            <div class="flex items-center gap-3 mb-8 pb-6 border-b border-white/5">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center">
                    <span class="text-white font-bold text-lg">{{ substr(Auth::user()->name, 0, 2) }}</span>
                </div>
                <div>
                    <div class="text-white font-bold flex items-center gap-2">
                        {{ Auth::user()->name }}
                        @if(Auth::user()->isVerified())
                            <span class="text-blue-400 text-xs">
                                <i class="fas fa-check-circle"></i>
                            </span>
                        @endif
                    </div>
                    <div class="text-gray-500 text-sm">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="block text-white text-lg font-semibold px-4 py-3 rounded-xl hover:bg-white/5">🏠 الرئيسية</a>
                <a href="{{ route('transactions.index') }}" class="block text-gray-400 text-lg px-4 py-3 rounded-xl hover:bg-white/5 hover:text-white">📊 المعاملات</a>
                <a href="{{ route('wallet.index') }}" class="block text-gray-400 text-lg px-4 py-3 rounded-xl hover:bg-white/5 hover:text-white">💳 المحفظة</a>
                <a href="{{ route('trust-score') }}" class="block text-gray-400 text-lg px-4 py-3 rounded-xl hover:bg-white/5 hover:text-white">🛡️ Trust Score</a>

                <div class="border-t border-white/5 my-4"></div>
                <div class="text-xs text-gray-600 px-4 py-1 font-bold tracking-wider">الخدمات السريعة</div>

                <a href="{{ route('transactions.create') }}" class="block text-blue-400 text-lg px-4 py-3 rounded-xl hover:bg-white/5">📤 تحويل</a>
                <a href="{{ route('transactions.bill-pay') }}" class="block text-emerald-400 text-lg px-4 py-3 rounded-xl hover:bg-white/5">📄 فواتير</a>
                <a href="{{ route('transactions.recharge') }}" class="block text-purple-400 text-lg px-4 py-3 rounded-xl hover:bg-white/5">💳 شحن</a>
                <a href="{{ route('transactions.receive') }}" class="block text-amber-400 text-lg px-4 py-3 rounded-xl hover:bg-white/5">📥 استلام</a>

                @if(auth()->user()->role == 'admin')
                    <div class="border-t border-white/5 my-4"></div>
                    <a href="{{ route('admin.dashboard') }}" class="block text-purple-400 text-lg px-4 py-3 rounded-xl hover:bg-white/5">🛡️ لوحة المشرف</a>
                @endif

                <div class="border-t border-white/5 my-4"></div>
                <a href="{{ route('profile.edit') }}" class="block text-gray-400 text-lg px-4 py-3 rounded-xl hover:bg-white/5 hover:text-white">⚙️ الملف الشخصي</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-right text-red-400 text-lg px-4 py-3 rounded-xl hover:bg-white/5">🚪 تسجيل الخروج</button>
                </form>
            </nav>
        </div>
    </div>

    <!-- ===== TOAST NOTIFICATIONS ===== -->
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    toast: true,
                    position: 'top-end',
                    background: '#1a1f2e',
                    color: '#ffffff',
                    iconColor: '#10b981',
                    customClass: {
                        popup: 'rounded-2xl shadow-2xl border border-green-500/20'
                    }
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: '{{ session('error') }}',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true,
                    toast: true,
                    position: 'top-end',
                    background: '#1a1f2e',
                    color: '#ffffff',
                    iconColor: '#ef4444',
                    customClass: {
                        popup: 'rounded-2xl shadow-2xl border border-red-500/20'
                    }
                });
            });
        </script>
    @endif

    @if(session('warning'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'warning',
                    title: '{{ session('warning') }}',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    toast: true,
                    position: 'top-end',
                    background: '#1a1f2e',
                    color: '#ffffff',
                    iconColor: '#f59e0b',
                    customClass: {
                        popup: 'rounded-2xl shadow-2xl border border-yellow-500/20'
                    }
                });
            });
        </script>
    @endif

    @if(session('info'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'info',
                    title: '{{ session('info') }}',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    toast: true,
                    position: 'top-end',
                    background: '#1a1f2e',
                    color: '#ffffff',
                    iconColor: '#3b82f6',
                    customClass: {
                        popup: 'rounded-2xl shadow-2xl border border-blue-500/20'
                    }
                });
            });
        </script>
    @endif

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
            document.getElementById('mobileMenu').classList.remove('hidden');
        });
        document.getElementById('closeMobileMenu')?.addEventListener('click', function() {
            document.getElementById('mobileMenu').classList.add('hidden');
        });
        document.getElementById('mobileMenu')?.addEventListener('click', function(e) {
            if (e.target === this) this.classList.add('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>
