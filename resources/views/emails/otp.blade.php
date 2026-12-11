<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كود التحقق</title>
</head>
<body style="font-family: 'Cairo', Arial, sans-serif; background: #0a0e17; padding: 40px; color: #ffffff;">
    <div style="max-width: 600px; margin: 0 auto; background: #1a1f2e; border-radius: 20px; padding: 40px; border: 1px solid #2d3748;">

        <!-- Logo -->
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="display: inline-block; background: linear-gradient(135deg, #2563eb, #7c3aed); padding: 12px 20px; border-radius: 16px;">
                <span style="color: white; font-size: 24px; font-weight: bold;">{{ $siteName ?? 'CyberBank' }}</span>
            </div>
        </div>

        <!-- Content -->
        <h1 style="text-align: center; font-size: 24px; margin-bottom: 10px;">🔐 كود التحقق</h1>
        <p style="text-align: center; color: #9CA3AF; margin-bottom: 30px;">استخدم هذا الكود لتأكيد عملية التحويل</p>

        <!-- OTP Code -->
        <div style="text-align: center; background: #0a0e17; border-radius: 16px; padding: 30px; margin-bottom: 30px; border: 2px dashed #2563eb;">
            <span style="font-size: 48px; font-weight: 900; color: #60a5fa; letter-spacing: 8px; font-family: monospace;">
                {{ $otp }}
            </span>
        </div>

        <!-- Info -->
        <div style="background: rgba(37, 99, 235, 0.1); border-radius: 12px; padding: 16px; border: 1px solid rgba(37, 99, 235, 0.2); margin-bottom: 30px;">
            <p style="color: #9CA3AF; font-size: 14px; text-align: center; margin: 0;">
                ⏰ هذا الكود صالح لمدة <strong style="color: #60a5fa;">5 دقائق</strong> فقط
            </p>
        </div>

        <!-- Footer -->
        <div style="text-align: center; border-top: 1px solid #2d3748; padding-top: 20px; margin-top: 10px;">
            <p style="color: #6B7280; font-size: 12px; margin: 0;">
                هذه رسالة تلقائية من {{ $siteName ?? 'CyberBank' }}
            </p>
            <p style="color: #4B5563; font-size: 11px; margin-top: 5px;">
                © 2026 {{ $siteName ?? 'CyberBank' }}. جميع الحقوق محفوظة
            </p>
        </div>
    </div>
</body>
</html>
