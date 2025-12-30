<?php

use App\Models\{Organization,Warehouses};
use App\Models\OrganizationReview;
use App\Models\OrganizationPolicy;
use App\Models\OrganizationSocialMedia;
use App\Models\OrganizationHighlightSection;
use App\Models\OrganizationHighlightSectionItem;
use App\Models\OrganizationBranche;
use App\Models\User;
use App\Models\UserOrganizationNumber;
use Illuminate\Support\Facades\Cache;
/**
 * ============================================
 * ORGANIZATION HELPER FUNCTIONS
 * ============================================
 */

if (!function_exists('get_organization_by_id')) {
    /**
     * Get single organization or all if no ID
     */
    function get_organization_by_id(?int $id = null)
    {
        return $id ? Organization::find($id) : Organization::all();
    }
}

if (!function_exists('get_organization_reviews')) {
    /**
     * Get all or one review(s) by organization_id
     */
    function get_organization_reviews(int $organizationId, bool $all = true)
    {
        $query = OrganizationReview::where('organization_id', $organizationId)
            ->where('status', 'approved')
            ->where('is_public', true);

        return $all ? $query->get() : $query->first();
    }
}

if (!function_exists('get_organization_policies')) {
    /**
     * Get organization policies (all or one)
     */
    function get_organization_policies(int $organizationId, bool $all = true)
    {
        $query = OrganizationPolicy::where('organization_id', $organizationId)
            ->where('is_active', true)
            ->where('is_published', true);

        return $all ? $query->get() : $query->first();
    }
}
if (!function_exists('get_organization_policy_by_type')) {
    /**
     * Get specific policy by doc_type (e.g. 'delivery', 'warranty', etc.)
     *
     * @param int $organizationId
     * @param string $docType
     * @return \App\Models\OrganizationPolicy|null
     */
    function get_organization_policy_by_type(int $organizationId, string $docType)
    {
        return OrganizationPolicy::where('organization_id', $organizationId)
            ->where('doc_type', $docType)
            ->where('is_active', true)
            ->where('is_published', true)
            ->first();
    }
}
if (!function_exists('get_organization_social_media')) {
    /**
     * Get social media accounts for an organization
     */
    function get_organization_social_media(int $organizationId, bool $all = true)
    {
        $query = OrganizationSocialMedia::where('organization_id', $organizationId)
            ->where('is_public', true)
            ->orderBy('sort_order', 'asc');

        return $all ? $query->get() : $query->first();
    }
}

if (!function_exists('get_organization_highlight_sections')) {
    /**
     * Get highlight sections for an organization 
     */
    function get_organization_highlight_sections(int $organizationId, ?string $type = null, bool $all = true)
    {
        $query = OrganizationHighlightSection::where('organization_id', $organizationId)
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc');

        if ($type) {
            $query->where('type', $type);
        }

        return $all ? $query->get() : $query->first();
    }
}

if (!function_exists('get_organization_highlight_items')) {
    /**
     * Get highlight section items by section_id
     */
    function get_organization_highlight_items(int $sectionId, bool $all = true)
    {
        $query = OrganizationHighlightSectionItem::where('section_id', $sectionId)
            ->where('is_active', true)
            ->orderBy('order', 'asc');

        return $all ? $query->get() : $query->first();
    }
}



if (!function_exists('get_all_branches')) {
    /**
     * Get all branches in the system.
     */
    function get_all_branches()
    {
        return OrganizationBranche::all();
    }
}

if (!function_exists('get_branches_by_org')) {
    /**
     * Get all branches belonging to a specific organization.
     *
     * @param int $organizationId
     */
    function get_branches_by_org(int $organizationId)
    {
        return OrganizationBranche::where('organization_id', $organizationId)->get();
    }
}

if (!function_exists('get_active_branches_by_org')) {
    /**
     * Get only active branches for an organization.
     */
    function get_active_branches_by_org(int $organizationId)
    {
        return OrganizationBranche::where('organization_id', $organizationId)
            ->where('status', 'active')
            ->get();
    }
}

if (!function_exists('get_branch_by_id')) {
    /**
     * Get a branch by ID.
     */
    function get_branch_by_id(int $branchId): ?OrganizationBranche
    {
        return OrganizationBranche::find($branchId);
    }
}

 

if (!function_exists('get_branch_full_address')) {
    /**
     * Generate a formatted full address string.
     */
    function get_branch_full_address(OrganizationBranche $branch): string
    {
        $parts = array_filter([
            $branch->address,
            $branch->city,
            $branch->state,
            $branch->country,
            $branch->postal_code,
        ]);

        return implode(', ', $parts);
    }
}

if (!function_exists('create_branch')) {
    /**
     * Create a new organization branch easily.
     */
    function create_branch(array $data): OrganizationBranche
    {
        return OrganizationBranche::create($data);
    }
}

if (!function_exists('update_branch')) {
    /**
     * Update a branch by ID.
     */
    function update_branch(int $branchId, array $data): bool
    {
        $branch = OrganizationBranche::find($branchId);
        return $branch ? $branch->update($data) : false;
    }
}

if (!function_exists('delete_branch')) {
    /**
     * Soft delete a branch.
     */
    function delete_branch(int $branchId): bool
    {
        $branch = OrganizationBranche::find($branchId);
        return $branch ? $branch->delete() : false;
    }
}

// warehouses
if (!function_exists('get_all_warehouses')) {
    /**
     * Get a warehouses
     */
    function get_all_warehouses()
    {
        $organizationId = get_user_organization()->organization_id;
        return Warehouses::where('organization_id',$organizationId)->get();
    }
}




if (!function_exists('get_user_org_number')) {

    /**
     * Get user organization number with optional caching.
     * Returns "0" if no number exists.
     *
     * @param int $userId
     * @param int $organizationId
     * @param bool $useCache
     * @return string
     */
    function get_user_org_number(int $userId, int $organizationId, bool $useCache = true): string
    {
        $cacheKey = "user_org_number_{$userId}_{$organizationId}";

        $number = $useCache
            ? Cache::remember($cacheKey, 3600, function () use ($userId, $organizationId) {
                return UserOrganizationNumber::where('user_id', $userId)
                    ->where('organization_id', $organizationId)
                    ->value('number');
            })
            : UserOrganizationNumber::where('user_id', $userId)
                ->where('organization_id', $organizationId)
                ->value('number');

        return $number ?? "0";
    }
}
