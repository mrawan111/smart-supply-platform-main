<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\ChatTree as AdminChatTree;
use App\Livewire\Admin\ChatHistory as AdminChatHistory;
use App\Livewire\Admin\ChatHistoryShow as AdminChatHistoryShow;
use App\Livewire\Admin\Settings as AdminSettings;
use App\Livewire\Admin\Branches as AdminBranches;
use App\Livewire\Admin\Organization as AdminOrganization;
use App\Livewire\Admin\Organizations\UsersList as AdminOrganizationUsers;
use App\Livewire\Admin\Organizations\ShowList as AdminOrganizationShow;
use App\Livewire\Admin\Organizations\BranchesList as AdminOrganizationBranches;
use App\Livewire\Admin\Users as AdminUsers;
use App\Livewire\Admin\{Admins,AdminsCreate,AdminsEdit};
use App\Livewire\Employee\Categories as EmployeeCategories;
use App\Livewire\Employee\Brands as EmployeeBrands;

use App\Livewire\Admin\EmployeeWarehouses;
use App\Livewire\Admin\EmployeeStocks;

use App\Livewire\Admin\AdminInvoices;
use App\Livewire\Admin\AdminPayments;
use App\Livewire\Admin\AdminJobs;
use App\Livewire\Admin\AdminApplicationsJobs;
use App\Livewire\Admin\AdminDocuments;
use App\Livewire\Admin\UserOrganization;
// AdminShowWeeklyCoverage
use App\Livewire\Admin\AdminWeeklyCoverage;
use App\Livewire\Admin\AdminShowWeeklyCoverage;



// AdminsCreate
// AdminsEdit
use App\Livewire\Admin\Roles as AdminRoles;
use App\Livewire\Admin\Policies as AdminPolicies;
use App\Livewire\Admin\SocialMedia as AdminSocialMedia;
use App\Livewire\Admin\HighlightSections as AdminHighlightSections;
use App\Livewire\Admin\InstitutionalWork as AdminInstitutionalWork;

use App\Livewire\Admin\Products as AdminProducts;
use App\Livewire\Admin\Order as AdminOrder;
use App\Livewire\Admin\AdminOffers;
use App\Livewire\Admin\AdminShowOffers;


use App\Livewire\Admin\ShowOrders as AdminShowOrders;
use App\Livewire\Admin\AdvProducts as AdminAdvProducts;
use App\Livewire\Admin\ImportProducts as AdminImportProducts;
use App\Livewire\Admin\ApisProducts as AdminApisProducts;
// Admin Routes
     Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
    Route::get('/organization', AdminOrganization::class)->name('organization');
    Route::get('/chat/tree', AdminChatTree::class)->name('organization.chat-tree');
// admin/chat/history
    Route::get('/chat/history', AdminChatHistory::class)->name('organization.chat-history');
    Route::get('/chat/history/{id}', AdminChatHistoryShow::class)->name('organization.chat-history.show');

    Route::get('/organization/{id}', AdminOrganizationShow::class)->name('organization.show');
    Route::get('/organization/{id}/users', AdminOrganizationUsers::class)->name('organization.users');
    Route::get('/organization/{id}/branches', AdminOrganizationBranches::class)->name('organization.branches');
  
    Route::get('/branches', AdminBranches::class)->name('branches');
    
    Route::get('/admins', Admins::class)->name('admins');
    Route::get('/admins/create', AdminsCreate::class)->name('admins.create');
    Route::get('/admins/{id}/edit', AdminsEdit::class)->name('admins.edit');

    Route::get('/users', AdminUsers::class)->name('users');
    Route::get('/roles', AdminRoles::class)->name('roles');
    Route::get('/policies', AdminPolicies::class)->name('policies');
    Route::get('/social-media', AdminSocialMedia::class)->name('social-media');
    Route::get('/highlight-sections', AdminHighlightSections::class)->name('highlight-sections');
    Route::get('/institutional-work', AdminInstitutionalWork::class)->name('institutional-work');
 

        // orders
    Route::get('/orders', AdminOrder::class)->name('orders');
    Route::get('/orders/{id}', AdminShowOrders::class)->name('orders.show');

    // Offers
    Route::get('/offers', AdminOffers::class)->name('offers');
    Route::get('/offers/{id}', AdminShowOffers::class)->name('offers.show');

//     settings
    Route::get('/settings', AdminSettings::class)->name('settings');


    // products
Route::get('/products', AdminProducts::class)->name('products');

Route::get('/adv-products', AdminAdvProducts::class)->name('adv-products');

// import-products
Route::get('/import-products', AdminImportProducts::class)->name('import-products');

Route::get('/apis-products', AdminApisProducts::class)->name('apis-products');



// categories
Route::get('/categories', EmployeeCategories::class)->name('categories');



// brands
Route::get('/brands', EmployeeBrands::class)->name('brands');


// warehouses
Route::get('/warehouses', EmployeeWarehouses::class)->name('warehouses');

// stocks
Route::get('/stocks', EmployeeStocks::class)->name('stocks');

// ---

// invoices
Route::get('/invoices', AdminInvoices::class)->name('invoices');
// payments
Route::get('/payments', AdminPayments::class)->name('payments');
// jobs
Route::get('/jobs', AdminJobs::class)->name('jobs');
Route::get('/jobs/{id}/applications', AdminApplicationsJobs::class)->name('jobs.applications');
// /applications


// documents

Route::get('/documents', AdminDocuments::class)->name('documents');

Route::get('/user-organization', UserOrganization::class)->name('user-organization');




// weekly-coverages
Route::get('/weekly-coverages', AdminWeeklyCoverage::class)->name('weekly-coverages');
Route::get('/weekly-coverages/{id}', AdminShowWeeklyCoverage::class)->name('weekly-coverages.show');
