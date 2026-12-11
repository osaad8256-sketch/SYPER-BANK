<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CyberBank') }} - إنشاء حساب</title>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Cairo', sans-serif;
            background: #080b14;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            direction: rtl;
            padding: 20px;
        }
        .register-container {
            max-width: 480px;
            width: 100%;
        }
        .register-box {
            background: linear-gradient(145deg, rgba(26, 31, 46, 0.9), rgba(10, 14, 23, 0.95));
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 24px;
            padding: 40px;
        }
        .register-box .logo {
            text-align: center;
            margin-bottom: 28px;
        }
        .register-box .logo .brand {
            font-size: 28px;
            font-weight: 900;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .register-box .logo .sub {
            font-size: 12px;
            color: #6B7280;
            margin-top: 4px;
            display: block;
        }
        .register-box h2 {
            font-size: 24px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 4px;
        }
        .register-box .subtitle {
            text-align: center;
            color: #9CA3AF;
            font-size: 14px;
            margin-bottom: 24px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            color: #9CA3AF;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .form-group .input-wrapper {
            position: relative;
        }
        .form-group .input-wrapper i {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #4B5563;
        }
        .form-group input {
            width: 100%;
            padding: 13px 44px 13px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            color: #ffffff;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: 'Cairo', sans-serif;
        }
        .form-group input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            background: rgba(255, 255, 255, 0.08);
        }
        .form-group input::placeholder {
            color: #4B5563;
        }
        .form-group .hint {
            color: #6B7280;
            font-size: 11px;
            margin-top: 4px;
        }
        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            border: none;
            border-radius: 12px;
            color: #ffffff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Cairo', sans-serif;
            margin-top: 4px;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(37, 99, 235, 0.3);
        }
        .login-link {
            text-align: center;
            margin-top: 18px;
            color: #9CA3AF;
            font-size: 14px;
        }
        .login-link a {
            color: #60a5fa;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        .login-link a:hover {
            color: #93bbfc;
        }
        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #f87171;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .error-message ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .error-message li {
            margin-bottom: 2px;
        }
        .cyber-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
            padding: 10px;
            background: rgba(37, 99, 235, 0.05);
            border: 1px solid rgba(37, 99, 235, 0.1);
            border-radius: 30px;
            font-size: 11px;
            color: #6B7280;
        }
        .cyber-badge .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #10b981;
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.8); }
        }
        .password-strength {
            margin-top: 6px;
            height: 4px;
            border-radius: 4px;
            background: #374151;
            overflow: hidden;
        }
        .password-strength .bar {
            height: 100%;
            width: 0%;
            border-radius: 4px;
            transition: width 0.3s ease, background 0.3s ease;
        }
        @media (max-width: 480px) {
            .register-box { padding: 24px; }
            .register-box h2 { font-size: 20px; }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-box">

            <!-- Logo -->
            <div class="logo">
                <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 4px;">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #2563eb, #7c3aed); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-university" style="color: white; font-size: 22px;"></i>
                    </div>
                    <span class="brand">{{ config('app.name', 'CyberBank') }}</span>
                </div>
                <span class="sub">نظام مصرفي رقمي آمن</span>
            </div>

            <h2>✨ إنشاء حساب جديد</h2>
            <p class="subtitle">ابدأ رحلتك المصرفية معنا</p>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label>الاسم الكامل</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" name="name" placeholder="أدخل اسمك الكامل" value="{{ old('name') }}" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="example@email.com" value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <div class="input-wrapper">
                        <i class="fas fa-phone"></i>
                        <input type="tel" name="phone" placeholder="01234567890" value="{{ old('phone') }}">
                    </div>
                    <div class="hint">(اختياري)</div>
                </div>

                <div class="form-group">
                    <label>كلمة المرور</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="password" placeholder="••••••••" required>
                    </div>
                    <div class="password-strength">
                        <div class="bar" id="passwordStrength"></div>
                    </div>
                    <div class="hint">يجب أن تحتوي على 8 أحرف على الأقل</div>
                </div>

                <div class="form-group">
                    <label>تأكيد كلمة المرور</label>
                    <div class="input-wrapper">
                        <i class="fas fa-check-circle"></i>
                        <input type="password" name="password_confirmation" placeholder="أعد إدخال كلمة المرور" required>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus ml-2"></i> إنشاء الحساب
                </button>
            </form>

            <div class="login-link">
                لديك حساب بالفعل؟ <a href="{{ route('login') }}">تسجيل الدخول</a>
            </div>

            <div class="cyber-badge">
                <span class="dot"></span>
                CyberDNA Protection Active
            </div>

        </div>
    </div>

    <script>
        // Password Strength Indicator
        document.getElementById('password')?.addEventListener('input', function() {
            const password = this.value;
            const bar = document.getElementById('passwordStrength');
            let strength = 0;

            if (password.length >= 8) strength += 25;
            if (/[a-z]/.test(password)) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;

            bar.style.width = strength + '%';

            if (strength < 50) {
                bar.style.background = '#ef4444';
            } else if (strength < 75) {
                bar.style.background = '#f59e0b';
            } else {
                bar.style.background = '#10b981';
            }
        });
    </script>
</body>
</html>
