<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Employee\Dashboard as EmployeeDashboard;
use App\Livewire\Employee\Branches as EmployeeBranches;
use App\Livewire\Employee\Users as EmployeeUsers;
use App\Livewire\Employee\Roles as EmployeeRoles;
use App\Livewire\Employee\Organization as EmployeeOrganization;
use App\Livewire\Employee\NotApproved as EmployeeOrganizationNotApprovedYet;

use App\Livewire\Employee\Warehouses as EmployeeWarehouses;
use App\Livewire\Employee\EmployeeInvoices;
use App\Livewire\Employee\EmployeePayments;
use App\Livewire\Employee\UserOrganization;

// UserOrganization

// Employee\VendorProducts
use App\Livewire\Employee\VendorProducts as EmployeeVendorProducts;
use App\Livewire\Employee\VendorProductsList as EmployeeVendorProductsList;
use App\Livewire\Employee\VendorProductsImport as EmployeeVendorProductsImport;


use App\Livewire\Employee\Products as EmployeeProducts;
use App\Livewire\Employee\AdvProducts as EmployeeAdvProducts;
use App\Livewire\Employee\ImportProducts as EmployeeImportProducts;
use App\Livewire\Employee\ApisProducts as EmployeeApisProducts;

use App\Livewire\Employee\Stocks as EmployeeStocks;
use App\Livewire\Employee\Offers as EmployeeOffers; 
use App\Livewire\Employee\JobsCat as EmployeeJobsCat; 
use App\Livewire\Employee\Jobs as EmployeeJobs; 
use App\Livewire\Employee\ShowJobs as EmployeeShowJobs; 

use App\Livewire\Employee\Documents as EmployeeDocuments; 


use App\Livewire\Employee\Policies as EmployeePolicies; 
use App\Livewire\Employee\Orders as EmployeeOrders; 
use App\Livewire\Employee\ShowOrders as EmployeeShowOrders; 

use App\Livewire\Employee\SocialMedia as EmployeeSocialMedia; 
use App\Livewire\Employee\HighlightSection as EmployeeHighlightSection; 

use App\Livewire\Employee\EmployeeInstitutional as EmployeeInstitutionalWork;
// EmployeeWeeklyCoverage
// EmployeeShowWeeklyCoverage
use App\Livewire\Employee\EmployeeWeeklyCoverage;
use App\Livewire\Employee\EmployeeShowWeeklyCoverage;



Route::middleware(['role_organization'])
  
    ->group(function () {

Route::get('/dashboard', EmployeeDashboard::class)->name('dashboard');
Route::get('/branches', EmployeeBranches::class)->name('branches');
Route::get('/users', EmployeeUsers::class)->name('users');
Route::get('/roles', EmployeeRoles::class)->name('roles');

// orders
Route::get('/orders', EmployeeOrders::class)->name('orders');
Route::get('/orders/{id}', EmployeeShowOrders::class)->name('orders.show');

Route::get('/policies', EmployeePolicies::class)->name('policies');
Route::get('/social-media', EmployeeSocialMedia::class)->name('social-media');
Route::get('/highlight-sections', EmployeeHighlightSection::class)->name('highlight-sections');



// InstitutionalWork
Route::get('/institutional-work', EmployeeInstitutionalWork::class)->name('institutional-work');




// stocks
Route::get('/stocks', EmployeeStocks::class)->name('stocks');
// offers
Route::get('/offers', EmployeeOffers::class)->name('offers');

// job-categories
Route::get('/job-categories', EmployeeJobsCat::class)->name('job-categories');
// jobs
Route::get('/jobs', EmployeeJobs::class)->name('jobs');
Route::get('/jobs/{id}', EmployeeShowJobs::class)->name('jobs.show');

// documents
Route::get('/documents', EmployeeDocuments::class)->name('documents');


// warehouses
Route::get('/warehouses', EmployeeWarehouses::class)->name('warehouses');
// products
// Route::get('/products', EmployeeProducts::class)->name('products');

// Route::get('/adv-products', EmployeeAdvProducts::class)->name('adv-products');

// // import-products
// Route::get('/import-products', EmployeeImportProducts::class)->name('import-products');

// Route::get('/apis-products', EmployeeApisProducts::class)->name('apis-products');
Route::get('/choose-products', EmployeeVendorProducts::class)->name('choose-products');
Route::get('/products', EmployeeVendorProductsList::class)->name('products');
Route::get('/products/import', EmployeeVendorProductsImport::class)->name('products.import');
// 
// invoices
Route::get('/invoices', EmployeeInvoices::class)->name('invoices');
// payments
Route::get('/payments', EmployeePayments::class)->name('payments');
Route::get('/user-organization', UserOrganization::class)->name('user-organization');


    });
Route::get('/organization', EmployeeOrganization::class)->name('organization');
// organization not_approved_yet
Route::get('/not-approved-yet', EmployeeOrganizationNotApprovedYet::class)->name('organization.not_approved_yet');



// weekly-coverages
Route::get('/weekly-coverages', EmployeeWeeklyCoverage::class)->name('weekly-coverages');
Route::get('/weekly-coverages/{id}', EmployeeShowWeeklyCoverage::class)->name('weekly-coverages.show');
