<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SecurityLog;
use Illuminate\Http\Request;

class SecurityLogController extends Controller
{
    public function index()
    {
        $logs = SecurityLog::with('user')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.security-logs', compact('logs'));
    }
}
