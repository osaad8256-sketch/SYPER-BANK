<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\BehaviorLog;
use App\Models\BehavioralProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        $admin = User::create([
            'name' => 'Admin CyberBank',
            'email' => 'admin@cyberbank.com',
            'password' => Hash::make('password'),
            'phone' => '01234567890',
            'is_active' => true,
            'trust_score_avg' => 95,
        ]);

        Wallet::create([
            'user_id' => $admin->id,
            'balance' => 1000000,
            'currency' => 'EGP',
        ]);

        BehavioralProfile::create([
            'user_id' => $admin->id,
            'avg_keystroke_speed' => 55,
            'std_keystroke_speed' => 8,
            'avg_mouse_speed' => 60,
            'std_mouse_speed' => 12,
            'common_devices' => ['Windows', 'Chrome'],
            'common_locations' => ['Egypt, Cairo'],
            'common_login_times' => ['09:00-17:00'],
            'last_updated' => now(),
        ]);

        // 2. Test Users
        $users = [
            ['name' => 'Ahmed Mohamed', 'email' => 'ahmed@example.com', 'balance' => 15000],
            ['name' => 'Sara Ali', 'email' => 'sara@example.com', 'balance' => 25000],
            ['name' => 'Mohamed Khaled', 'email' => 'mohamed@example.com', 'balance' => 5000],
            ['name' => 'Noha Yasser', 'email' => 'noha@example.com', 'balance' => 30000],
        ];

        foreach ($users as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'phone' => '01' . rand(100000000, 999999999),
                'is_active' => true,
                'trust_score_avg' => rand(70, 95),
            ]);

            Wallet::create([
                'user_id' => $user->id,
                'balance' => $data['balance'],
                'currency' => 'EGP',
            ]);

            // Behavior Profile
            BehavioralProfile::create([
                'user_id' => $user->id,
                'avg_keystroke_speed' => rand(40, 70),
                'std_keystroke_speed' => rand(5, 15),
                'avg_mouse_speed' => rand(40, 80),
                'std_mouse_speed' => rand(8, 20),
                'common_devices' => ['Windows', 'Chrome', 'Android'],
                'common_locations' => ['Egypt, Cairo'],
                'common_login_times' => ['10:00-22:00'],
                'last_updated' => now(),
            ]);

            // Generate transactions
            for ($i = 0; $i < rand(5, 15); $i++) {
                $amount = rand(100, 5000);
                Transaction::create([
                    'user_id' => $user->id,
                    'wallet_id' => $user->wallet->id,
                    'type' => ['transfer', 'bill_pay', 'recharge', 'receive'][rand(0, 3)],
                    'amount' => $amount,
                    'fee' => rand(0, 50),
                    'status' => ['completed', 'completed', 'completed', 'pending', 'failed'][rand(0, 4)],
                    'reference' => 'REF-' . rand(100000, 999999),
                    'description' => 'عملية تجريبية رقم ' . rand(1, 100),
                    'trust_score' => rand(50, 98),
                    'risk_level' => ['low', 'low', 'low', 'medium', 'high'][rand(0, 4)],
                    'ip_address' => '192.168.1.' . rand(1, 255),
                    'device_fingerprint' => 'Windows-Chrome',
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
            }

            // Behavior Logs
            for ($i = 0; $i < rand(10, 30); $i++) {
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
        }

        $this->command->info('✅ تم إضافة البيانات التجريبية بنجاح!');
    }
}
