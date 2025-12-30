<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Customer\Dashboard as CustomerDashboard;
// AutomatedOrderSearch
// use App\Livewire\Employee\AutomatedOrderSearch;

use App\Livewire\Customer\Cpanel as CustomerCpanel;
use App\Livewire\Customer\Suppliers as CustomerSuppliers;
use App\Livewire\Customer\ShowSuppliers as ShowCustomerSuppliers;

use App\Livewire\Customer\Offers as CustomerOffers;
use App\Livewire\Customer\ShowOffers as CustomerShowOffers;

use App\Livewire\Customer\Products as CustomerProducts;
use App\Livewire\Customer\ShowProducts as CustomerShowProducts;

use App\Livewire\Customer\JobOpportunities as CustomerJobOpportunities;
use App\Livewire\Customer\ShowJobOpportunities as CustomerShowJobOpportunities;



use App\Livewire\Customer\Profile as CustomerProfile;
use App\Livewire\Customer\Settings as CustomerSettings;
use App\Livewire\Customer\Wallet as CustomerWallet;

use App\Livewire\Customer\Cart as CustomerCart;
use App\Livewire\Customer\Favorite  as CustomerFavorite;
use App\Livewire\Customer\Notification  as CustomerNotification;
use App\Livewire\Customer\UserOrganization  as CustomerUserOrganization;


use App\Livewire\Customer\Orders as CustomerOrders;
use App\Livewire\Customer\ShowOrders as CustomerShowOrders;
// CustomerAddOrder
use App\Livewire\Customer\AddOrder as CustomerAddOrder;
use App\Livewire\Customer\PurchaseRequest as CustomerPurchaseRequest;
use App\Livewire\Customer\PurchaseRequestSupplier as CustomerPurchaseRequestSupplier;
use App\Livewire\Customer\ShowPurchaseRequestSupplier as CustomerShowPurchaseRequestSupplier;
 
use App\Livewire\Customer\PurchaseRequestProducts as CustomerPurchaseRequestProducts;
use App\Livewire\Customer\PurchaseRequestPrevious as CustomerPurchaseRequestPrevious;
// CustomerAutomationRequest
use App\Livewire\Customer\AutomationRequest as CustomerAutomationRequest;
use App\Livewire\Customer\AutomationPrevious as CustomerAutomationPrevious;




// AddRequests
// PurchaseRequest
// use App\Livewire\Customer\Offers as CustomerOffers;
// use App\Livewire\Customer\Offers as CustomerOffers;

Route::get('/dashboard', CustomerDashboard::class)->name('dashboard');
Route::get('/c-panel', CustomerCpanel::class)->name('c-panel');

Route::get('/suppliers', CustomerSuppliers::class)->name('suppliers');
Route::get('/suppliers/{id}', ShowCustomerSuppliers::class)->name('suppliers');
Route::get('/offers', CustomerOffers::class)->name('offers');
Route::get('/offers/{id}', CustomerShowOffers::class)->name('offers.show');

Route::get('/products', CustomerProducts::class)->name('products');
Route::get('/products/{id}', CustomerShowProducts::class)->name('products.show');

// job-opportunities
Route::get('/job-opportunities', CustomerJobOpportunities::class)->name('job-opportunities');
Route::get('/job-opportunities/{id}', CustomerShowJobOpportunities::class)->name('job-opportunities.show');

// cart
Route::get('/cart', CustomerCart::class)->name('cart');
// favorite
Route::get('/favorite', CustomerFavorite::class)->name('favorite');
// notifications
Route::get('/notifications', CustomerNotification::class)->name('notifications');
// user_organization_numbers
Route::get('/user-organization', CustomerUserOrganization::class)->name('user-organization');

Route::get('/add-order', CustomerAddOrder::class)->name('add-order');
// automated-order-search
// Route::get('/order-search', AutomatedOrderSearch::class)->name('order-search');

Route::get('/purchase-request', CustomerPurchaseRequest::class)->name('purchase-request');
Route::get('/purchase-request/supplier', CustomerPurchaseRequestSupplier::class)->name('purchase-request.supplier');
Route::get('/purchase-request/supplier/{id}', CustomerShowPurchaseRequestSupplier::class)->name('purchase-request.supplier.show');

 
Route::get('/purchase-request/products', CustomerPurchaseRequestProducts::class)->name('purchase-request.products');
Route::get('/purchase-request/previous', CustomerPurchaseRequestPrevious::class)->name('purchase-request.previous');
// automation-request
Route::get('/automation-request', CustomerAutomationRequest::class)->name('automation-request');
// previous
Route::get('/automation-previous', CustomerAutomationPrevious::class)->name('automation-previous');


// /customer/purchase-request // all path
// /customer/purchase-request/supplier // all supplier with products
// /customer/purchase-request/products // all products
// /customer/purchase-request/previous  // all previous orders


Route::get('/orders', CustomerOrders::class)->name('orders');
Route::get('/orders/{id}', CustomerShowOrders::class)->name('orders.show');


//profile 
Route::get('/profile', CustomerProfile::class)->name('profile');
//settings
Route::get('/settings', CustomerSettings::class)->name('settings');
// wallet
Route::get('/wallet', CustomerWallet::class)->name('wallet');


// /customer/products
// Suppliers
// Offers
// Categories
// Favorites
// My Orders