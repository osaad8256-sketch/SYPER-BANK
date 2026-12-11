import './bootstrap';

// =============================================
// CyberDNA: Behavior Collection
// =============================================
class BehaviorCollector {
    constructor() {
        this.keys = [];
        this.mouseMovements = [];
        this.startTime = Date.now();
        this.typingStart = null;
        this.isCollecting = false;

        this.init();
    }

    init() {
        // جمع سرعة الكتابة
        document.addEventListener('keydown', (e) => {
            if (!this.isCollecting) {
                this.isCollecting = true;
                this.typingStart = Date.now();
            }

            const now = Date.now();
            this.keys.push({
                key: e.key,
                time: now,
                interval: this.keys.length > 0 ? now - this.keys[this.keys.length - 1].time : 0
            });
        });

        // جمع حركة الماوس
        document.addEventListener('mousemove', (e) => {
            this.mouseMovements.push({
                x: e.clientX,
                y: e.clientY,
                time: Date.now()
            });

            if (this.mouseMovements.length > 100) {
                this.mouseMovements.shift();
            }
        });

        // إرسال البيانات كل 30 ثانية
        setInterval(() => this.sendData(), 30000);
        window.addEventListener('beforeunload', () => this.sendData());
    }

    getBehaviorData() {
        let keystrokeSpeed = 0;
        let keystrokeVariance = 0;

        if (this.keys.length > 1) {
            const intervals = [];
            let total = 0;

            for (let i = 1; i < this.keys.length; i++) {
                const interval = this.keys[i].time - this.keys[i-1].time;
                intervals.push(interval);
                total += interval;
            }

            const avg = total / intervals.length;
            keystrokeSpeed = 60000 / avg;

            const variance = intervals.reduce((sum, val) => sum + Math.pow(val - avg, 2), 0) / intervals.length;
            keystrokeVariance = Math.sqrt(variance);
        }

        let mouseSpeed = 0;
        if (this.mouseMovements.length > 1) {
            let totalDistance = 0;
            let totalTime = 0;

            for (let i = 1; i < this.mouseMovements.length; i++) {
                const dx = this.mouseMovements[i].x - this.mouseMovements[i-1].x;
                const dy = this.mouseMovements[i].y - this.mouseMovements[i-1].y;
                const distance = Math.sqrt(dx*dx + dy*dy);
                const time = this.mouseMovements[i].time - this.mouseMovements[i-1].time;

                totalDistance += distance;
                totalTime += time;
            }

            mouseSpeed = totalTime > 0 ? totalDistance / totalTime : 0;
        }

        // ===== Device Fingerprinting =====
        const deviceFingerprint = this.getDeviceFingerprint();

        return {
            keystroke_speed: Math.round(keystrokeSpeed * 100) / 100,
            keystroke_variance: Math.round(keystrokeVariance * 100) / 100,
            mouse_speed: Math.round(mouseSpeed * 100) / 100,
            mouse_accuracy: Math.random() * 20 + 80,
            screen_resolution: `${window.screen.width}x${window.screen.height}`,
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
            // ===== Device Fingerprinting =====
            device_fingerprint: deviceFingerprint,
            device_info: {
                platform: navigator.platform,
                userAgent: navigator.userAgent,
                language: navigator.language,
                hardwareConcurrency: navigator.hardwareConcurrency || 'unknown',
                deviceMemory: navigator.deviceMemory || 'unknown',
                touchSupport: 'ontouchstart' in window,
                colorDepth: screen.colorDepth,
                pixelRatio: window.devicePixelRatio,
            }
        };
    }

    // ===== Device Fingerprinting =====
    getDeviceFingerprint() {
        const components = [
            navigator.userAgent,
            screen.width + 'x' + screen.height,
            screen.colorDepth,
            navigator.language,
            navigator.platform,
            navigator.hardwareConcurrency || '',
            navigator.deviceMemory || '',
            'ontouchstart' in window,
            window.devicePixelRatio,
            new Date().getTimezoneOffset()
        ];

        return this.hashString(components.join('||'));
    }

    hashString(str) {
        let hash = 0;
        for (let i = 0; i < str.length; i++) {
            const char = str.charCodeAt(i);
            hash = ((hash << 5) - hash) + char;
            hash = hash & hash;
        }
        return Math.abs(hash).toString(16);
    }

    sendData() {
        const data = this.getBehaviorData();

        fetch('/api/behavior/collect', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        }).catch(err => console.log('Behavior collection error:', err));

        this.keys = [];
        this.mouseMovements = [];
        this.isCollecting = false;
    }
}

// تشغيل نظام جمع السلوك
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.behaviorCollector = new BehaviorCollector();
    });
} else {
    window.behaviorCollector = new BehaviorCollector();
}

// =============================================
// CyberBank Notifications System
// =============================================
class CyberBankNotifications {
    static success(message) {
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
            customClass: { popup: 'rounded-2xl shadow-2xl border border-green-500/20' }
        });
    }

    static error(message) {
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
            customClass: { popup: 'rounded-2xl shadow-2xl border border-red-500/20' }
        });
    }

    static warning(message) {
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
            customClass: { popup: 'rounded-2xl shadow-2xl border border-yellow-500/20' }
        });
    }

    static info(message) {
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
            customClass: { popup: 'rounded-2xl shadow-2xl border border-blue-500/20' }
        });
    }

    static loading(message = 'جاري التنفيذ...') {
        Swal.fire({
            title: message,
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => { Swal.showLoading(); },
            background: '#1a1f2e',
            color: '#ffffff',
            customClass: { popup: 'rounded-2xl shadow-2xl border border-gray-700' }
        });
    }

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
            customClass: { popup: 'rounded-2xl shadow-2xl border border-gray-700' }
        }).then((result) => {
            if (result.isConfirmed) {
                callback();
            }
        });
    }

    static successAlert(message, title = '🎉 تم بنجاح!') {
        Swal.fire({
            icon: 'success',
            title: title,
            text: message,
            confirmButtonColor: '#10b981',
            confirmButtonText: '👍 ممتاز',
            background: '#1a1f2e',
            color: '#ffffff',
            customClass: { popup: 'rounded-2xl shadow-2xl border border-green-500/20' }
        });
    }

    static errorAlert(message, title = '❌ حدث خطأ!') {
        Swal.fire({
            icon: 'error',
            title: title,
            text: message,
            confirmButtonColor: '#ef4444',
            confirmButtonText: '🔙 العودة',
            background: '#1a1f2e',
            color: '#ffffff',
            customClass: { popup: 'rounded-2xl shadow-2xl border border-red-500/20' }
        });
    }
}

window.CyberBankNotifications = CyberBankNotifications;
