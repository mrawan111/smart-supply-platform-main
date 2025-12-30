<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // لو مفيش مستخدم مسجل دخول
        if (!$user) {
            return redirect()->route('login');
        }

        switch ($user->status) {
            case 'active':
                return $next($request);

            case 'inactive':
                return abort(403, 'Your account is inactive.');

            case 'suspended':
                return abort(403, 'Your account is suspended.');

            case 'pending':
                return abort(403, 'Your account is pending approval.');

            default:
                return abort(403, 'Unknown account status.');
        }
    }
}
