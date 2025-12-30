<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Visitor;
use Carbon\Carbon;

class LogVisitor
{
    public function handle(Request $request, Closure $next)
    {
        $ip = $request->ip();

        $lastVisit = Visitor::where('ip_address', $ip)
            ->latest()
            ->first();

        if (!$lastVisit || $lastVisit->created_at->lt(now()->subHours(3))) {
            Visitor::create([
                'ip_address' => $ip,
                'user_agent' => $request->userAgent(),
                'page'       => url()->current(),
                'referrer'   => $request->headers->get('referer'),
                'language'   => substr($request->server('HTTP_ACCEPT_LANGUAGE'), 0, 2),
            ]);
        }

        return $next($request);
    }
}
