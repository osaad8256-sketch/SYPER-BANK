<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جاري الصيانة - CyberBank</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Cairo', sans-serif;
            background: #080b14;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            direction: rtl;
        }
        .maintenance-box {
            text-align: center;
            max-width: 500px;
            padding: 40px;
        }
        .icon-box {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 40px;
            box-shadow: 0 20px 60px rgba(245, 158, 11, 0.2);
        }
        h1 {
            font-size: 32px;
            font-weight: 900;
            margin-bottom: 15px;
        }
        p {
            color: #9CA3AF;
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 10px;
        }
        .status {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 30px;
            border-radius: 30px;
            background: rgba(245, 158, 11, 0.1);
            border: 1px solid rgba(245, 158, 11, 0.2);
            color: #fbbf24;
            font-size: 14px;
        }
        .status .dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #fbbf24;
            margin-left: 10px;
            animation: pulse 1.5s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.8); }
        }
        .footer {
            margin-top: 30px;
            color: #4B5563;
            font-size: 14px;
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }
        .logo .brand {
            font-size: 24px;
            font-weight: 900;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>
    <div class="maintenance-box">
        <div class="logo">
            <span style="font-size: 28px;">🏦</span>
            <span class="brand">CyberBank</span>
        </div>

        <div class="icon-box">
            <i class="fas fa-tools"></i>
        </div>

        <h1>🔄 جاري الصيانة</h1>

        <p>{{ $message ?? 'جاري تطوير الموقع، نعتذر عن الإزعاج' }}</p>

        <div class="status">
            <span class="dot"></span>
            المتوقع الانتهاء: {{ $expected_time ?? 'قريباً' }}
        </div>

        <div class="footer">
            <p style="font-size: 14px; color: #4B5563;">© 2026 CyberBank. جميع الحقوق محفوظة</p>
        </div>
    </div>
</body>
</html>
