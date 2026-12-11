<nav class="bg-gray-800 border-b border-gray-700 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <div class="bg-blue-600 rounded-lg p-2">
                    <i class="fas fa-university text-white text-xl"></i>
                </div>
                <span class="text-white text-xl font-bold">CyberBank</span>
            </div>

            <!-- Navigation Links -->
            <div class="hidden md:flex items-center space-x-1">
                <a href="{{ route('dashboard') }}" class="text-gray-300 hover:text-white hover:bg-gray-700 px-4 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-home ml-2"></i> الرئيسية
                </a>
                <a href="{{ route('transactions.index') }}" class="text-gray-300 hover:text-white hover:bg-gray-700 px-4 py-2 rounded-lg transition {{ request()->routeIs('transactions.*') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-exchange-alt ml-2"></i> المعاملات
                </a>
                <a href="{{ route('wallet.index') }}" class="text-gray-300 hover:text-white hover:bg-gray-700 px-4 py-2 rounded-lg transition {{ request()->routeIs('wallet.*') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-wallet ml-2"></i> المحفظة
                </a>
            </div>

            <!-- User Menu -->
            <div class="flex items-center space-x-3">
                <div class="hidden md:block text-left">
                    <div class="text-white text-sm font-medium">{{ Auth::user()->name }}</div>
                    <div class="text-gray-400 text-xs">مستخدم نشط</div>
                </div>
                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center">
                    <i class="fas fa-user text-white"></i>
                </div>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="text-gray-400 hover:text-white p-2">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute left-0 mt-2 w-48 bg-gray-700 rounded-lg shadow-xl py-2 z-50">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-600 hover:text-white transition">
                            <i class="fas fa-user-cog ml-2"></i> الملف الشخصي
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-right px-4 py-2 text-red-400 hover:bg-gray-600 hover:text-red-300 transition">
                                <i class="fas fa-sign-out-alt ml-2"></i> تسجيل الخروج
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
