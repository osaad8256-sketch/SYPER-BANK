<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index()
    {
        $wallet = Auth::user()->wallet;
        $transactions = Auth::user()->transactions()->orderBy('created_at', 'desc')->limit(10)->get();

        return view('user.wallet', compact('wallet', 'transactions'));
    }

    public function apiBalance()
    {
        $wallet = Auth::user()->wallet;
        return response()->json([
            'balance' => $wallet->balance ?? 0,
            'currency' => $wallet->currency ?? 'EGP',
        ]);
    }
}
