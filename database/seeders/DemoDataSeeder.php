<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\BehaviorLog;
use App\Models\BehavioralProfile;
use App\Models\TrustScore;
use App\Models\SecurityLog;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        // 1. Admin
        $admin = User::create([
            'name' => 'Admin CyberBank',
            'email' => 'admin@cyberbank.com',
            'password' => Hash::make('password'),
            'phone' => '01234567890',
            'is_active' => true,
            'trust_score_avg' => 95,
        ]);
        Wallet::create(['user_id' => $admin->id, 'balance' => 1000000]);
        BehavioralProfile::create(['user_id' => $admin->id, 'avg_keystroke_speed' => 55, 'std_keystroke_speed' => 8]);

        // 2. Create 10 users
        for ($i = 1; $i <= 10; $i++) {
            $user = User::create([
                'name' => "User $i",
                'email' => "user$i@example.com",
                'password' => Hash::make('password'),
                'phone' => '01' . rand(100000000, 999999999),
                'is_active' => true,
                'trust_score_avg' => rand(60, 95),
            ]);

            Wallet::create([
                'user_id' => $user->id,
                'balance' => rand(1000, 50000),
            ]);

            BehavioralProfile::create([
                'user_id' => $user->id,
                'avg_keystroke_speed' => rand(35, 75),
                'std_keystroke_speed' => rand(3, 15),
                'avg_mouse_speed' => rand(40, 80),
                'std_mouse_speed' => rand(5, 20),
                'common_devices' => ['Windows', 'Chrome', 'Android'],
                'common_locations' => ['Egypt, Cairo'],
                'common_login_times' => ['10:00-22:00'],
            ]);

            // Transactions
            for ($j = 0; $j < rand(3, 10); $j++) {
                Transaction::create([
                    'user_id' => $user->id,
                    'wallet_id' => $user->wallet->id,
                    'type' => ['transfer', 'bill_pay', 'recharge', 'receive'][rand(0, 3)],
                    'amount' => rand(100, 5000),
                    'fee' => rand(0, 50),
                    'status' => ['completed', 'completed', 'completed', 'pending', 'failed'][rand(0, 4)],
                    'reference' => 'REF-' . rand(100000, 999999),
                    'description' => 'عملية تجريبية',
                    'trust_score' => rand(50, 98),
                    'risk_level' => ['low', 'low', 'low', 'medium', 'high'][rand(0, 4)],
                    'ip_address' => '192.168.1.' . rand(1, 255),
                    'device_fingerprint' => 'Windows-Chrome',
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
            }

            // Behavior logs
            for ($j = 0; $j < rand(10, 30); $j++) {
                BehaviorLog::create([
                    'user_id' => $user->id,
                    'session_id' => 'session_' . rand(1000, 9999),
                    'keystroke_speed' => rand(30, 80),
                    'keystroke_variance' => rand(3, 20),
                    'mouse_speed' => rand(30, 90),
                    'mouse_accuracy' => rand(70, 99),
                    'device_type' => ['Windows', 'Mac', 'Android', 'iOS', 'Linux'][rand(0, 4)],
                    'os' => ['Windows 11', 'macOS', 'Android 14', 'iOS 17', 'Ubuntu'][rand(0, 4)],
                    'browser' => ['Chrome', 'Firefox', 'Safari', 'Edge'][rand(0, 3)],
                    'screen_resolution' => '1920x1080',
                    'timezone' => 'Africa/Cairo',
                    'ip_address' => '192.168.1.' . rand(1, 255),
                    'location' => 'Egypt, Cairo',
                    'login_time' => now()->subHours(rand(1, 72)),
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
            }

            // Trust Scores
            for ($j = 0; $j < rand(5, 15); $j++) {
                TrustScore::create([
                    'user_id' => $user->id,
                    'session_id' => 'session_' . rand(1000, 9999),
                    'score' => rand(50, 99),
                    'risk_level' => ['low', 'low', 'low', 'medium', 'high'][rand(0, 4)],
                    'triggered_action' => ['allow', 'allow', 'allow', 'otp', 'block'][rand(0, 4)],
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
            }

            // Security logs
            for ($j = 0; $j < rand(2, 5); $j++) {
                SecurityLog::create([
                    'user_id' => $user->id,
                    'event_type' => ['login_attempt', 'suspicious_activity', 'transaction_blocked', 'otp_sent'][rand(0, 3)],
                    'severity' => ['info', 'warning', 'warning', 'critical'][rand(0, 3)],
                    'description' => 'حدث أمني تجريبي',
                    'ip_address' => '192.168.1.' . rand(1, 255),
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }

        $this->command->info('✅ تم إنشاء البيانات التجريبية بنجاح!');
        $this->command->info('👑 Admin: admin@cyberbank.com / password');
        $this->command->info('👤 Users: user1@example.com / password ... user10@example.com');
    }
}
