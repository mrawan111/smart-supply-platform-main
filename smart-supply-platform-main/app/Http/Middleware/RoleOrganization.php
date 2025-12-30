<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Organization;
use App\Models\OrganizationUser;

class RoleOrganization
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // 1) User must be logged in
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Please login first.');
        }

        // 2) Check OrganizationUser record
        $orgUser = OrganizationUser::where('user_id', $user->id)->first();

        if (!$orgUser) {
            notify()->error('You are not linked to any organization.');
            return redirect()->route('employee.organization')
                ->with('warning', 'Please create your organization first.');
        }

        // 3) Get the organization
        $organization = Organization::find($orgUser->organization_id);

        // If organization not found
        if (!$organization) {
            notify()->error('Organization not found.');
            return redirect()->route('employee.organization')
                ->with('warning', 'Please create your organization first.');
        }

        // 4) Organization must be approved
        if ($organization->status !== "approved") {
            notify()->error('Your organization is not approved yet.');
            return redirect()->route('employee.organization.not_approved_yet')
                ->with('warning', 'Please wait for approval.');
        }

        // Passed all conditions → continue request
        return $next($request);
    }
}
