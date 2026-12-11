<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Models\BehavioralProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'is_active' => true,
            'trust_score_avg' => 50,
        ]);

        // ===== إنشاء محفظة =====
        Wallet::create([
            'user_id' => $user->id,
            'balance' => 0,
            'currency' => 'EGP',
        ]);

        // ===== إنشاء ملف سلوكي =====
        BehavioralProfile::create([
            'user_id' => $user->id,
            'avg_keystroke_speed' => 40,
            'std_keystroke_speed' => 5,
            'avg_mouse_speed' => 50,
            'std_mouse_speed' => 10,
            'common_devices' => [],
            'common_locations' => [],
            'common_login_times' => [],
            'last_updated' => now(),
        ]);

        // ===== إرسال إيميل التأكيد =====
        event(new Registered($user));

        Auth::login($user);

        return redirect(route('verification.notice', absolute: false));
    }
}
