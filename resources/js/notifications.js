// =============================================
// CyberBank - Notification System
// =============================================

class CyberBankNotifications {

    // ✅ Success Toast
    static success(message, title = '✅ نجاح') {
        Swal.fire({
            icon: 'success',
            title: message,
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
    }

    // ❌ Error Toast
    static error(message, title = '❌ خطأ') {
        Swal.fire({
            icon: 'error',
            title: message,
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
    }

    // ⚠️ Warning Toast
    static warning(message, title = '⚠️ تنبيه') {
        Swal.fire({
            icon: 'warning',
            title: message,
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
    }

    // ℹ️ Info Toast
    static info(message, title = 'ℹ️ معلومات') {
        Swal.fire({
            icon: 'info',
            title: message,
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
    }

    // 🔄 Loading (للعمليات الطويلة)
    static loading(message = 'جاري التنفيذ...') {
        Swal.fire({
            title: message,
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            },
            background: '#1a1f2e',
            color: '#ffffff',
            customClass: {
                popup: 'rounded-2xl shadow-2xl border border-gray-700'
            }
        });
    }

    // ✅ Confirm (تأكيد عملية)
    static confirm(message, callback) {
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: message,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#ef4444',
            confirmButtonText: '✅ نعم، تأكيد',
            cancelButtonText: '❌ إلغاء',
            background: '#1a1f2e',
            color: '#ffffff',
            customClass: {
                popup: 'rounded-2xl shadow-2xl border border-gray-700'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                callback();
            }
        });
    }

    // 🎉 Success Alert (كامل الشاشة)
    static successAlert(message, title = '🎉 تم بنجاح!') {
        Swal.fire({
            icon: 'success',
            title: title,
            text: message,
            confirmButtonColor: '#10b981',
            confirmButtonText: '👍 ممتاز',
            background: '#1a1f2e',
            color: '#ffffff',
            customClass: {
                popup: 'rounded-2xl shadow-2xl border border-green-500/20'
            }
        });
    }

    // ❌ Error Alert (كامل الشاشة)
    static errorAlert(message, title = '❌ حدث خطأ!') {
        Swal.fire({
            icon: 'error',
            title: title,
            text: message,
            confirmButtonColor: '#ef4444',
            confirmButtonText: '🔙 العودة',
            background: '#1a1f2e',
            color: '#ffffff',
            customClass: {
                popup: 'rounded-2xl shadow-2xl border border-red-500/20'
            }
        });
    }
}

// تصدير للاستخدام العالمي
window.CyberBankNotifications = CyberBankNotifications;
