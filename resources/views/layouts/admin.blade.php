<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CyberBank') }} - لوحة التحكم</title>

    <style>
        :root {
            --primary-color: {{ config('app.primary_color', '#2563eb') }};
            --secondary-color: {{ config('app.secondary_color', '#7c3aed') }};
        }
        .gradient-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }
    </style>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css'])
</head>
<body class="font-arabic antialiased bg-[#080b14] text-white">

    <div class="min-h-screen flex">

        <!-- ===== SIDEBAR ===== -->
        <aside class="sidebar-premium fixed right-0 top-0 h-full w-72 z-50 hidden lg:block overflow-y-auto">
            <div class="p-6 h-full flex flex-col">
                <!-- Logo -->
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center shadow-2xl shadow-blue-600/30">
                        <i class="fas fa-university text-white text-xl"></i>
                    </div>
                    <div>
                        <span class="text-white text-xl font-extrabold tracking-tight">{{ config('app.name', 'CyberBank') }}</span>
                        <span class="text-[10px] text-gray-600 block font-medium tracking-wider">لوحة المشرف</span>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="icon"><i class="fas fa-home"></i></span>
                        <span>الرئيسية</span>
                    </a>
                    <a href="{{ route('admin.users') }}" class="sidebar-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                        <span class="icon"><i class="fas fa-users"></i></span>
                        <span>المستخدمين</span>
                        <span class="mr-auto text-xs bg-blue-600/20 text-blue-400 px-2 py-0.5 rounded-full">{{ \App\Models\User::count() }}</span>
                    </a>
                    <a href="{{ route('admin.analytics') }}" class="sidebar-item {{ request()->routeIs('admin.analytics') ? 'active' : '' }}">
                        <span class="icon"><i class="fas fa-chart-line"></i></span>
                        <span>التحليلات</span>
                    </a>
                    <a href="{{ route('admin.security-logs') }}" class="sidebar-item {{ request()->routeIs('admin.security-logs') ? 'active' : '' }}">
                        <span class="icon"><i class="fas fa-shield-alt"></i></span>
                        <span>سجل الأمان</span>
                        @php $critical = \App\Models\SecurityLog::where('severity', 'critical')->count(); @endphp
                        @if($critical > 0)
                            <span class="mr-auto text-xs bg-red-600/20 text-red-400 px-2 py-0.5 rounded-full">{{ $critical }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.settings') }}" class="sidebar-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                        <span class="icon"><i class="fas fa-cog"></i></span>
                        <span>الإعدادات</span>
                    </a>

                    <div class="border-t border-white/5 my-4"></div>

                    <a href="{{ route('dashboard') }}" class="sidebar-item text-gray-500 hover:text-white">
                        <span class="icon"><i class="fas fa-arrow-right"></i></span>
                        <span>العودة للـ User</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full sidebar-item text-red-400 hover:text-red-300 hover:bg-red-600/10">
                            <span class="icon"><i class="fas fa-sign-out-alt"></i></span>
                            <span>تسجيل الخروج</span>
                        </button>
                    </form>
                </nav>

                <div class="badge-cyber w-full justify-center text-xs mt-4">
                    <span class="pulse-dot"></span>
                    CyberDNA Active
                </div>
            </div>
        </aside>

        <!-- ===== MAIN CONTENT ===== -->
        <main class="flex-1 lg:mr-72">

            <!-- ===== TOP BAR ===== -->
            <header class="nav-premium sticky top-0 z-40">
                <div class="flex flex-wrap items-center justify-between px-4 sm:px-6 py-3 gap-3">

                    <!-- Left Side -->
                    <div class="flex items-center gap-3">
                        <button id="mobileMenuBtn" class="lg:hidden text-gray-400 hover:text-white text-xl">
                            <i class="fas fa-bars"></i>
                        </button>
                        <div>
                            <h2 class="text-lg sm:text-xl font-bold text-white tracking-tight">@yield('page_title', 'لوحة التحكم')</h2>
                            <p class="text-xs text-gray-600 hidden sm:block">{{ config('app.description', 'نظام مصرفي رقمي آمن') }}</p>
                        </div>
                    </div>

                    <!-- Right Side -->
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
                                <div class="text-[10px] text-gray-500">{{ ucfirst(Auth::user()->role ?? 'admin') }}</div>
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

                                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-gray-300 hover:text-white hover:bg-white/5 transition text-sm">
                                        <i class="fas fa-home text-green-400 w-5"></i> لوحة المستخدم
                                    </a>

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

            <!-- ===== PAGE CONTENT ===== -->
            <div class="p-4 sm:p-6 lg:p-8">
                @yield('content')
            </div>

            <!-- ===== FOOTER ===== -->
            <footer class="border-t border-white/5 py-4 px-6 text-center">
                <p class="text-gray-600 text-sm">© 2026 {{ config('app.name', 'CyberBank') }}. جميع الحقوق محفوظة</p>
                <p class="text-gray-700 text-xs mt-1 flex items-center justify-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                    CyberDNA Protected
                </p>
            </footer>
        </main>
    </div>

    <!-- ===== MOBILE MENU ===== -->
    <div id="mobileMenu" class="fixed inset-0 bg-[#080b14]/98 backdrop-blur-2xl z-50 hidden">
        <div class="p-6">
            <button id="closeMobileMenu" class="text-gray-400 hover:text-white mb-8 text-2xl">
                <i class="fas fa-times"></i>
            </button>
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block text-white text-lg font-bold px-4 py-3 rounded-2xl hover:bg-white/5">🏠 الرئيسية</a>
                <a href="{{ route('admin.users') }}" class="block text-gray-400 text-lg px-4 py-3 rounded-2xl hover:bg-white/5 hover:text-white">👥 المستخدمين</a>
                <a href="{{ route('admin.analytics') }}" class="block text-gray-400 text-lg px-4 py-3 rounded-2xl hover:bg-white/5 hover:text-white">📊 التحليلات</a>
                <a href="{{ route('admin.security-logs') }}" class="block text-gray-400 text-lg px-4 py-3 rounded-2xl hover:bg-white/5 hover:text-white">🛡️ سجل الأمان</a>
                <a href="{{ route('admin.settings') }}" class="block text-gray-400 text-lg px-4 py-3 rounded-2xl hover:bg-white/5 hover:text-white">⚙️ الإعدادات</a>
                <div class="border-t border-white/5 my-4"></div>
                <a href="{{ route('dashboard') }}" class="block text-blue-400 text-lg px-4 py-3 rounded-2xl hover:bg-white/5">📱 العودة للـ User</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-right text-red-400 text-lg px-4 py-3 rounded-2xl hover:bg-white/5">🚪 تسجيل الخروج</button>
                </form>
            </nav>
        </div>
    </div>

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
