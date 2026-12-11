<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CyberBank') }} - بنك رقمي آمن</title>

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
<body class="font-arabic bg-[#080b14] text-white">

    <!-- ===== NAVBAR ===== -->
    <nav class="fixed top-0 right-0 left-0 z-50 bg-[#080b14]/95 backdrop-blur-2xl border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center shadow-2xl shadow-blue-600/30">
                        <i class="fas fa-university text-white text-xl"></i>
                    </div>
                    <div>
                        <span class="text-white text-2xl font-extrabold tracking-tight">{{ config('app.name', 'CyberBank') }}</span>
                        <span class="text-[10px] text-gray-500 block font-medium tracking-wider">بالمصري</span>
                    </div>
                </div>

                <!-- Nav Links -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#home" class="text-gray-300 hover:text-white transition font-medium">الرئيسية</a>
                    <a href="#services" class="text-gray-300 hover:text-white transition font-medium">خدماتنا</a>
                    <a href="#features" class="text-gray-300 hover:text-white transition font-medium">مميزاتنا</a>
                    <a href="#stats" class="text-gray-300 hover:text-white transition font-medium">إحصائيات</a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-premium-primary text-sm">
                            <i class="fas fa-home ml-2"></i> لوحة التحكم
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition font-medium px-4 py-2 rounded-xl hover:bg-white/5">
                            <i class="fas fa-sign-in-alt ml-2"></i> تسجيل الدخول
                        </a>
                        <a href="{{ route('register') }}" class="btn-premium-primary text-sm">
                            <i class="fas fa-user-plus ml-2"></i> إنشاء حساب
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== HERO SECTION ===== -->
    <section id="home" class="min-h-screen flex items-center pt-20 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-blue-600/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-purple-600/5 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] bg-blue-500/5 rounded-full blur-3xl"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <!-- Left Content -->
                <div>
                    <div class="inline-flex items-center gap-2 bg-blue-600/10 border border-blue-500/20 rounded-full px-4 py-2 mb-6">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        <span class="text-xs text-green-400 font-medium">● نظام CyberDNA نشط</span>
                    </div>

                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight">
                        مستقبل <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">المصرفية</span>
                        <br>الرقمية في مصر
                    </h1>

                    <p class="text-gray-400 text-lg mt-6 leading-relaxed max-w-lg">
                        {{ config('app.description', 'بنك رقمي آمن بتقنية CyberDNA') }} يقدم لك تجربة مصرفية فريدة مع طبقة أمان ذكية تعتمد على
                        <span class="text-blue-400 font-semibold">تحليل السلوك الرقمي</span> لحماية أموالك.
                    </p>

                    <div class="flex flex-wrap gap-4 mt-8">
                        @guest
                            <a href="{{ route('register') }}" class="btn-premium-primary text-lg">
                                <i class="fas fa-user-plus ml-2"></i> افتح حسابك الآن
                            </a>
                            <a href="{{ route('login') }}" class="px-8 py-4 rounded-xl border border-white/10 text-gray-300 hover:text-white hover:bg-white/5 transition font-medium">
                                <i class="fas fa-sign-in-alt ml-2"></i> تسجيل الدخول
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn-premium-primary text-lg">
                                <i class="fas fa-home ml-2"></i> الذهاب للوحة التحكم
                            </a>
                        @endguest
                    </div>

                    <div class="flex items-center gap-6 mt-10 pt-8 border-t border-white/5">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-shield-alt text-green-400"></i>
                            <span class="text-sm text-gray-400">آمن 100%</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-bolt text-yellow-400"></i>
                            <span class="text-sm text-gray-400">تحويلات فورية</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-headset text-blue-400"></i>
                            <span class="text-sm text-gray-400">دعم 24/7</span>
                        </div>
                    </div>
                </div>

                <!-- Right Content -->
                <div class="relative">
                    <div class="gradient-card-premium p-6 rounded-3xl border border-white/10">
                        <div class="bg-gradient-to-br from-blue-600/10 to-purple-600/10 rounded-2xl p-6 border border-white/5">
                            <div class="flex justify-between items-center mb-4">
                                <div>
                                    <p class="text-gray-400 text-sm">الرصيد الحالي</p>
                                    <p class="text-3xl font-extrabold text-white">12,450 <span class="text-sm text-gray-500">EGP</span></p>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600/30 to-purple-600/30 flex items-center justify-center">
                                    <i class="fas fa-wallet text-blue-400 text-xl"></i>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-3 mt-4">
                                <div class="bg-white/5 rounded-xl p-3 text-center">
                                    <p class="text-xs text-gray-500">المعاملات</p>
                                    <p class="text-lg font-bold text-white">24</p>
                                </div>
                                <div class="bg-white/5 rounded-xl p-3 text-center">
                                    <p class="text-xs text-gray-500">Trust Score</p>
                                    <p class="text-lg font-bold text-green-400">94%</p>
                                </div>
                                <div class="bg-white/5 rounded-xl p-3 text-center">
                                    <p class="text-xs text-gray-500">الحالة</p>
                                    <p class="text-lg font-bold text-green-400">🟢</p>
                                </div>
                            </div>

                            <div class="flex gap-2 mt-4">
                                <button class="flex-1 btn-premium-primary text-sm py-2">
                                    <i class="fas fa-paper-plane ml-1"></i> تحويل
                                </button>
                                <button class="flex-1 bg-white/5 hover:bg-white/10 text-white text-sm py-2 rounded-xl transition">
                                    <i class="fas fa-file-invoice ml-1"></i> فواتير
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -top-4 -right-4 bg-gradient-to-br from-green-600 to-emerald-600 px-4 py-2 rounded-2xl shadow-2xl shadow-green-600/30 hidden lg:block">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-check-circle"></i>
                            <span class="text-sm font-bold">مصر الرقمية</span>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -left-4 bg-gradient-to-br from-purple-600 to-pink-600 px-4 py-2 rounded-2xl shadow-2xl shadow-purple-600/30 hidden lg:block">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-shield-alt"></i>
                            <span class="text-sm font-bold">CyberDNA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SERVICES SECTION ===== -->
    <section id="services" class="py-20 bg-gradient-to-b from-[#080b14] to-[#0f172a]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-blue-400 text-sm font-semibold tracking-wider">خدماتنا</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-white mt-2">كل ما تحتاجه في مصرفك الرقمي</h2>
                <p class="text-gray-400 mt-4 max-w-2xl mx-auto">نقدم لك مجموعة متكاملة من الخدمات البنكية بأعلى معايير الأمان</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="gradient-card-premium text-center p-8 hover:border-blue-500/40 transition-all">
                    <div class="w-16 h-16 rounded-2xl bg-blue-600/20 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-paper-plane text-blue-400 text-2xl"></i>
                    </div>
                    <h3 class="text-white font-bold text-lg">تحويل فوري</h3>
                    <p class="text-gray-400 text-sm mt-2">أرسل الأموال لأي حساب في ثوان</p>
                </div>

                <div class="gradient-card-premium text-center p-8 hover:border-green-500/40 transition-all">
                    <div class="w-16 h-16 rounded-2xl bg-green-600/20 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-invoice text-green-400 text-2xl"></i>
                    </div>
                    <h3 class="text-white font-bold text-lg">دفع فواتير</h3>
                    <p class="text-gray-400 text-sm mt-2">ادفع جميع فواتيرك بسهولة</p>
                </div>

                <div class="gradient-card-premium text-center p-8 hover:border-purple-500/40 transition-all">
                    <div class="w-16 h-16 rounded-2xl bg-purple-600/20 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-plus-circle text-purple-400 text-2xl"></i>
                    </div>
                    <h3 class="text-white font-bold text-lg">شحن رصيد</h3>
                    <p class="text-gray-400 text-sm mt-2">اشحن رصيد محفظتك بأمان</p>
                </div>

                <div class="gradient-card-premium text-center p-8 hover:border-yellow-500/40 transition-all">
                    <div class="w-16 h-16 rounded-2xl bg-yellow-600/20 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-download text-yellow-400 text-2xl"></i>
                    </div>
                    <h3 class="text-white font-bold text-lg">استلام حوالات</h3>
                    <p class="text-gray-400 text-sm mt-2">استلم حوالاتك من أي مكان</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FEATURES SECTION ===== -->
    <section id="features" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="text-purple-400 text-sm font-semibold tracking-wider">مميزاتنا</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-white mt-2">لماذا {{ config('app.name', 'CyberBank') }}؟</h2>

                    <div class="space-y-4 mt-6">
                        <div class="flex items-start gap-4 p-4 rounded-xl bg-white/5 hover:bg-white/10 transition">
                            <div class="w-10 h-10 rounded-xl bg-blue-600/20 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-shield-alt text-blue-400"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold">تقنية CyberDNA</h4>
                                <p class="text-gray-400 text-sm">نظام أمان ذكي يحلل سلوكك الرقمي لحماية حسابك</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 rounded-xl bg-white/5 hover:bg-white/10 transition">
                            <div class="w-10 h-10 rounded-xl bg-green-600/20 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-bolt text-green-400"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold">تحويلات فورية</h4>
                                <p class="text-gray-400 text-sm">تحويل الأموال في ثوانٍ بين الحسابات</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 rounded-xl bg-white/5 hover:bg-white/10 transition">
                            <div class="w-10 h-10 rounded-xl bg-purple-600/20 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-chart-line text-purple-400"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold">تحليلات ذكية</h4>
                                <p class="text-gray-400 text-sm">تقارير وتحليلات لحسابك وسلوكك المالي</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 rounded-xl bg-white/5 hover:bg-white/10 transition">
                            <div class="w-10 h-10 rounded-xl bg-yellow-600/20 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-headset text-yellow-400"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold">دعم فني 24/7</h4>
                                <p class="text-gray-400 text-sm">فريق دعم متخصص على مدار الساعة</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="gradient-card-premium p-8 rounded-3xl border border-white/10">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-purple-600/20 flex items-center justify-center">
                                <i class="fas fa-shield-alt text-purple-400 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-white font-bold">CyberDNA Protection</h3>
                                <p class="text-gray-500 text-sm">نشط 24 ساعة</p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-3 rounded-xl bg-white/5">
                                <span class="text-gray-400 text-sm">سرعة الكتابة</span>
                                <span class="text-green-400 text-sm font-medium">مطابقة ✅</span>
                            </div>
                            <div class="flex justify-between items-center p-3 rounded-xl bg-white/5">
                                <span class="text-gray-400 text-sm">حركة الماوس</span>
                                <span class="text-green-400 text-sm font-medium">مطابقة ✅</span>
                            </div>
                            <div class="flex justify-between items-center p-3 rounded-xl bg-white/5">
                                <span class="text-gray-400 text-sm">نوع الجهاز</span>
                                <span class="text-green-400 text-sm font-medium">معروف ✅</span>
                            </div>
                            <div class="flex justify-between items-center p-3 rounded-xl bg-white/5">
                                <span class="text-gray-400 text-sm">الموقع الجغرافي</span>
                                <span class="text-yellow-400 text-sm font-medium">جديد ⚠️</span>
                            </div>
                        </div>

                        <div class="mt-4 p-3 rounded-xl bg-green-600/10 border border-green-500/20">
                            <p class="text-green-400 text-sm text-center">✅ Trust Score: 94% - مستوى أمان مرتفع</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== STATS SECTION ===== -->
    <section id="stats" class="py-20 bg-gradient-to-b from-[#0f172a] to-[#080b14]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">+10K</div>
                    <p class="text-gray-400 mt-2">مستخدم نشط</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-400">+50K</div>
                    <p class="text-gray-400 mt-2">عملية يومية</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">+100M</div>
                    <p class="text-gray-400 mt-2">إجمالي المعاملات</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-400">99.9%</div>
                    <p class="text-gray-400 mt-2">نسبة الأمان</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA SECTION ===== -->
    <section class="py-20">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div class="gradient-card-premium p-12 rounded-3xl border border-white/10">
                <h2 class="text-3xl md:text-4xl font-extrabold text-white">جاهز لبدء رحلتك المصرفية؟</h2>
                <p class="text-gray-400 mt-4 text-lg">انضم إلى آلاف المستخدمين الذين يثقون في {{ config('app.name', 'CyberBank') }}</p>
                @guest
                    <a href="{{ route('register') }}" class="inline-block mt-8 btn-premium-primary text-lg">
                        <i class="fas fa-user-plus ml-2"></i> افتح حسابك الآن - مجاناً
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="inline-block mt-8 btn-premium-primary text-lg">
                        <i class="fas fa-home ml-2"></i> الذهاب للوحة التحكم
                    </a>
                @endguest
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="border-t border-white/5 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center">
                            <i class="fas fa-university text-white"></i>
                        </div>
                        <span class="text-white text-xl font-bold">{{ config('app.name', 'CyberBank') }}</span>
                    </div>
                    <p class="text-gray-500 text-sm">{{ config('app.description', 'بنك رقمي آمن بتقنية CyberDNA') }}</p>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-3">خدمات</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition">تحويل أموال</a></li>
                        <li><a href="#" class="hover:text-white transition">دفع فواتير</a></li>
                        <li><a href="#" class="hover:text-white transition">شحن رصيد</a></li>
                        <li><a href="#" class="hover:text-white transition">استلام حوالات</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-3">الدعم</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition">مركز المساعدة</a></li>
                        <li><a href="#" class="hover:text-white transition">الأسئلة الشائعة</a></li>
                        <li><a href="#" class="hover:text-white transition">اتصل بنا</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-3">تابعنا</h4>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-white/10 transition">
                            <i class="fab fa-facebook-f text-gray-400"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-white/10 transition">
                            <i class="fab fa-twitter text-gray-400"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-white/10 transition">
                            <i class="fab fa-instagram text-gray-400"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-white/10 transition">
                            <i class="fab fa-youtube text-gray-400"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/5 mt-8 pt-8 text-center">
                <p class="text-gray-600 text-sm">© 2026 {{ config('app.name', 'CyberBank') }}. جميع الحقوق محفوظة</p>
                <p class="text-gray-700 text-xs mt-1">نظام مصرفي رقمي آمن بتقنية CyberDNA</p>
            </div>
        </div>
    </footer>

</body>
</html>
