<?php
// =====================================================
// مساعد الترجمة المحسن لمنصة مصر
// Enhanced Translation Helper for Egypt Platform
// ملف: app/Helpers/TranslationHelper.php
// =====================================================

use App\Models\{
    Translation,
    FullSettings,
    Course,
    User,
    Language,
    SupplierRole,
    SupplierPermission,
    SupplierRolePermission,
    Organization,
    OrganizationBranche,
    OrganizationUser,
    Stock,
    ProductView
};
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * =====================================================
 * Create Default Supplier Roles
 * =====================================================
 */
if (!function_exists('create_supplier_roles')) {
    /**
     * Create default supplier roles for a given organization.
     *
     * @param int $organization_id
     * @return void
     */
    function create_supplier_roles(int $organization_id): void
    {
        $roles = [
            [
                'name' => 'المشرف العام',
                'name_info' => ['ar' => 'المشرف العام', 'en' => 'Super Admin'],
                'key' => 'superadmin',
                'description' => 'يملك جميع الصلاحيات لإدارة الموردين والمشتريات.',
            ],
            [
                'name' => 'مدير المشتريات',
                'name_info' => ['ar' => 'مدير المشتريات', 'en' => 'Purchasing Manager'],
                'key' => 'purchasing_manager',
                'description' => 'المسؤول عن إدارة المشتريات والإشراف على الموردين.',
            ],
            [
                'name' => 'مشرف المشتريات',
                'name_info' => ['ar' => 'مشرف المشتريات', 'en' => 'Purchasing Supervisor'],
                'key' => 'purchasing_supervisor',
                'description' => 'يشرف على تنفيذ عمليات الشراء والتنسيق بين الموردين والإدارة.',
            ],
            [
                'name' => 'موظف المشتريات',
                'name_info' => ['ar' => 'موظف المشتريات', 'en' => 'Purchasing Officer'],
                'key' => 'purchasing_officer',
                'description' => 'ينفذ أوامر الشراء ويتعامل مع الموردين مباشرة.',
            ],
        ];

        foreach ($roles as $role) {
            SupplierRole::firstOrCreate(
                [
                    'organization_id' => $organization_id,
                    'key' => $role['key']
                ],
                [
                    'name' => $role['name'],
                    'name_info' => json_encode($role['name_info'], JSON_UNESCAPED_UNICODE),
                    'description' => $role['description'],
                ]
            );
        }
    }
}

/**
 * =====================================================
 * Create Default Supplier Permissions
 * =====================================================
 */
if (!function_exists('create_supplier_permissions')) {
    /**
     * Create default supplier permissions and link them to the superadmin role.
     *
     * @param int $organization_id
     * @return void
     */
    function create_supplier_permissions(int $organization_id): void
    {
      $permissionGroups = [
    // 🔹 User & Access Control
    'users' => ['view', 'create', 'update', 'delete'],
    'supplier_roles' => ['view', 'create', 'update', 'delete'],
    'supplier_permissions' => ['view', 'create', 'update', 'delete'],
    'organization_users' => ['view', 'create', 'update', 'delete'],

    // 🔹 Organizations & Branches
    'organizations' => ['view', 'create', 'update', 'delete', 'approve', 'suspend'],
    'organization_branches' => ['view', 'create', 'update', 'delete'],

    // 🔹 Suppliers
    'suppliers' => ['view', 'create', 'update', 'delete', 'approve', 'ban'],

    // 🔹 Products & Inventory
    'products' => ['view', 'create', 'update', 'delete', 'import', 'export'],
    'categories' => ['view', 'create', 'update', 'delete'],
    'brands' => ['view', 'create', 'update', 'delete'],
    'warehouses' => ['view', 'create', 'update', 'delete'],
    'stocks' => ['view', 'create', 'update', 'delete'],
    'stock_transfers' => ['view', 'create', 'update', 'delete', 'approve'],

    // 🔹 Orders & Sales
    'orders' => ['view', 'create', 'update', 'delete', 'refund', 'status_change'],
    'order_items' => ['view', 'update', 'delete'],
    'invoices' => ['view', 'create', 'update', 'delete', 'print', 'send'],
    'payments' => ['view', 'create', 'update', 'delete', 'approve', 'refund'],

    // 🔹 Finance & Reports
    'transactions' => ['view', 'create', 'update', 'delete'],
    'reports' => ['view', 'export', 'download'],

    // 🔹 HR & Jobs
    'job_categories' => ['view', 'create', 'update', 'delete'],
    'job_offers' => ['view', 'create', 'update', 'delete', 'publish', 'archive'],

    // 🔹 Content Management
    'highlight_sections' => ['view', 'create', 'update', 'delete', 'publish'],
    'documents' => ['view', 'create', 'update', 'delete', 'approve', 'reject'],

    // 🔹 Settings & Configurations
    'settings' => ['view', 'update', 'reset'],
    'languages' => ['view', 'create', 'update', 'delete'],
    'translations' => ['view', 'create', 'update', 'delete'],
    'notifications' => ['view', 'create', 'update', 'delete'],

    // 🔹 System & Logs
    'logs' => ['view', 'export', 'delete'],
    'backups' => ['view', 'create', 'restore', 'delete'],
];


        DB::transaction(function () use ($permissionGroups, $organization_id) {
            if (!SupplierPermission::exists()) {
                foreach ($permissionGroups as $group => $actions) {
                    foreach ($actions as $action) {
                        SupplierPermission::firstOrCreate(
                            ['name' => "{$group}_{$action}"],
                            [
                                'group' => $group,
                                'description' => "Ability to {$action} {$group}",
                            ]
                        );
                    }
                }
            }

            $superAdmin = SupplierRole::where('organization_id', $organization_id)
                ->where('key', 'superadmin')
                ->first();

            if ($superAdmin) {
                $permissionIds = SupplierPermission::pluck('id');
                foreach ($permissionIds as $permissionId) {
                    SupplierRolePermission::firstOrCreate([
                        'role_id' => $superAdmin->id,
                        'permission_id' => $permissionId,
                    ]);
                }
            }
        });
    }
}


/**
 * =====================================================
 * Assign User to Organization
 * =====================================================
 */
if (!function_exists('assign_user_to_organization')) {
    /**
     * Assign a user to an organization with an optional role and branch.
     *
     * @param int $organization_id
     * @param int $user_id
     * @param int|null $supplier_role_id
     * @param int|null $branch_id
     * @param string $status (active|inactive|pending)
     * @return OrganizationUser
     */
    function assign_user_to_organization(
        int $organization_id,
        int $user_id,
        ?int $supplier_role_id = null,
        ?int $branch_id = null,
        string $status = 'active'
    ): OrganizationUser {
        return OrganizationUser::updateOrCreate(
            [
                'organization_id' => $organization_id,
                'user_id' => $user_id,
            ],
            [
                'supplier_role_id' => $supplier_role_id,
                'branch_id' => $branch_id,
                'status' => $status,
            ]
        );
    }
}

/**
 * =====================================================
 * Remove User from Organization
 * =====================================================
 */
if (!function_exists('remove_user_from_organization')) {
    /**
     * Remove a user from an organization (soft delete).
     *
     * @param int $organization_id
     * @param int $user_id
     * @return bool
     */
    function remove_user_from_organization(int $organization_id, int $user_id): bool
    {
        $record = OrganizationUser::where('organization_id', $organization_id)
            ->where('user_id', $user_id)
            ->first();

        if ($record) {
            return (bool) $record->delete();
        }

        return false;
    }
}

if (!function_exists('create_default_branch')) {
    /**
     * Create a default branch for a given organization.
     *
     * @param int $organization_id
     * @param array|null $extra
     * @return int|null  The created or existing branch ID
     */
    function create_default_branch(int $organization_id, ?array $extra = null): ?int
    {
        $organization = \App\Models\Organization::find($organization_id);

        if (!$organization) {
            return null;
        }

        // Base branch data
        $branchData = [
            'organization_id' => $organization_id,
            'name' => [
                'ar' => 'الفرع الرئيسي',
                'en' => 'Main Branch',
            ],
            'description' => [
                'ar' => 'الفرع الرئيسي للمؤسسة',
                'en' => 'The main branch of the organization',
            ],
            'address' =>$organization->address ?? 'غير محدد',
            'city' => 'غير محددة',
            'state' => 'غير محددة',
            'country' => 'غير محددة',
            'postal_code' => null,
            'latitude' => null,
            'longitude' => null,
            'phone' => $organization->phone ?? null,
            'email' =>$organization->email ?? null,
            'contact_info' => json_encode([], JSON_UNESCAPED_UNICODE),
            'manager_id' => $organization->owner_id ?? null,
            'status' => 'active',
        ];

        // Merge any extra info
        if ($extra && is_array($extra)) {
            $branchData = array_merge($branchData, $extra);
        }

        // Create or get existing branch
        $branch = \App\Models\OrganizationBranche::firstOrCreate(
            [
                'organization_id' => $organization_id,
                'name->en' => 'Main Branch',
            ],
            $branchData
        );

        return $branch->id ?? null;
    }
}

if (!function_exists('get_user_organization')) {
    /**
     * Get the first organization_user record for the authenticated user.
     *
     * @param int|null $user_id  Optional (defaults to Auth::id())
     * @return \App\Models\OrganizationUser|null
     */
    function get_user_organization(?int $user_id = null): ?\App\Models\OrganizationUser
    {
        $user_id = $user_id ??auth()->user()->id;

        if (!$user_id) {
            return null;
        }

        return  OrganizationUser::with(['organization', 'branch', 'role'])
            ->where('user_id', $user_id)
              ->where('status', 'active')
            ->first();
    }
}

 
 

// Stock
if (!function_exists('check_stocks')) {
    /**
     * Get stock by ID
     *
     * @param int $stock_id
     * @return Stock|null
     */
    function check_stocks($stock_id)
    {
        return Stock::find($stock_id);
    }
}

if (!function_exists('check_stocks_qty')) {
    /**
     * Check if stock quantity is enough
     *
     * @param int $stock_id
     * @param int|float $qty
     * @return bool
     */
    function check_stocks_qty($stock_id, $qty = 1)
    {
        $stock = check_stocks($stock_id);

        // لا يوجد مخزون من الأساس
        if (!$stock) {
            return false;
        }

        // في حالة quantity = null أو ليس رقمًا
        $currentQty = floatval($stock->quantity);

        // هل الكمية المتاحة >= الكمية المطلوبة؟
        return $currentQty >= $qty;
    }
}


if (!function_exists('get_stock_warehouse')) {

    /**
     * Get warehouse data from stock_id
     *
     * @param int $stock_id
     * @return \App\Models\Warehouse|null
     * get { "name" => "rwerwe""code" => "WH-2900""organization_id" => 6"branch_id" => 13"address" => "dasdasdasd""phone" => "324234"}
     */
    function get_stock_warehouse($stock_id)
    {
        // اعادة استخدام helper السابق
        $stock = check_stocks($stock_id);

        // يرجع warehouse بالكامل أو null
        return $stock?->warehouse ?? null;
    }
}

// ProductView
if (!function_exists('get_product_view')) {

   
    function get_product_view($stock_id)
    {
        // اعادة استخدام helper السابق
        $p_v = ProductView::find($stock_id);
        // يرجع warehouse بالكامل أو null
        return $p_v ?? null;
    }
}