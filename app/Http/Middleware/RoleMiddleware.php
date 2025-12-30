<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$allowedRoles)
    {
        $user = Auth::user();

        if (! $user) {
                                notify()->error( 'Please log in first.' );

            return redirect('/login')->with('error', 'Please log in first.');
        }

        // Define what each role can access
        $rolePermissions = [
            'customer' => ['customer'],
            'vendor'   => ['employee', 'customer'],
            'owner'    => ['employee', 'customer'],
            'employee' => ['employee', 'customer'],
            'admin'    => ['admin', 'employee', 'customer'],
            'manager'  => ['admin', 'employee', 'customer'],
        ];

        $userRole = $user->role;

        // If user's role doesn't exist in our permission list, send them to customer dashboard
        if (! isset($rolePermissions[$userRole])) {
                    notify()->error( 'Role not recognized.' );

            return redirect('/customer/dashboard')->with('error', 'Role not recognized.');
        }

        // Check if user is allowed to access this route
        $canAccess = false;
        foreach ($allowedRoles as $role) {
            if (in_array($role, $rolePermissions[$userRole])) {
                $canAccess = true;
                break;
            }
        }

        // If not allowed → redirect to correct dashboard
        if (! $canAccess) {
            $redirectPath = match ($userRole) {
                'customer' => '/customer/dashboard',
                'vendor', 'owner', 'employee' => '/employee/dashboard',
                'admin', 'manager' => '/admin/dashboard',
                default => '/customer/dashboard',
            };
                    notify()->error( 'You are not authorized to access that page.' );

            return redirect($redirectPath)->with('error', 'You are not authorized to access that page.');
        }

        return $next($request);
    }
}
