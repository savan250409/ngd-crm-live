<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Auth Routes (manual, no laravel/ui dependency)
Route::get('login', 'Auth\LoginController@showLoginForm')->name('login')->middleware('guest');
Route::post('login', 'Auth\LoginController@login')->name('login.post')->middleware('guest');
Route::post('logout', 'Auth\LoginController@logout')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {

    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');

    // Leads
    Route::resource('leads', 'LeadController');
    Route::get('leads-export', 'LeadController@export')->name('leads.export');
    Route::get('leads/import/view', 'LeadController@importView')->name('leads.import.view');
    Route::post('leads/import', 'LeadController@import')->name('leads.import');
    Route::post('leads/{lead}/follow-up', 'LeadController@addFollowUp')->name('leads.follow-up');
    Route::post('leads/{lead}/status', 'LeadController@updateStatus')->name('leads.status');
    Route::post('leads-bulk-assign', 'LeadController@bulkAssign')->name('leads.bulk-assign');

    // Users
    Route::resource('users', 'UserController');
    Route::post('users/{user}/toggle-active', 'UserController@toggleActive')->name('users.toggle-active');
    Route::get('admin/db-backup', 'UserController@dbBackupForm')->name('admin.db-backup');
    Route::post('admin/db-backup', 'UserController@dbBackup')->name('admin.db-backup.download');

    // Roles
    Route::resource('roles', 'RoleController');

    // Masters
    Route::prefix('masters')->name('masters.')->group(function () {
        Route::get('countries', 'MasterController@countries')->name('countries');
        Route::post('countries', 'MasterController@storeCountry')->name('countries.store');
        Route::put('countries/{country}', 'MasterController@updateCountry')->name('countries.update');
        Route::delete('countries/{country}', 'MasterController@destroyCountry')->name('countries.destroy');

        Route::get('lead-sources', 'MasterController@leadSources')->name('lead-sources');
        Route::post('lead-sources', 'MasterController@storeLeadSource')->name('lead-sources.store');
        Route::put('lead-sources/{source}', 'MasterController@updateLeadSource')->name('lead-sources.update');
        Route::delete('lead-sources/{source}', 'MasterController@destroyLeadSource')->name('lead-sources.destroy');

        Route::get('lead-statuses', 'MasterController@leadStatuses')->name('lead-statuses');
        Route::post('lead-statuses', 'MasterController@storeLeadStatus')->name('lead-statuses.store');
        Route::put('lead-statuses/{status}', 'MasterController@updateLeadStatus')->name('lead-statuses.update');
        Route::delete('lead-statuses/{status}', 'MasterController@destroyLeadStatus')->name('lead-statuses.destroy');

        Route::get('product-categories', 'MasterController@productCategories')->name('product-categories');
        Route::post('product-categories', 'MasterController@storeProductCategory')->name('product-categories.store');
        Route::put('product-categories/{category}', 'MasterController@updateProductCategory')->name('product-categories.update');
        Route::delete('product-categories/{category}', 'MasterController@destroyProductCategory')->name('product-categories.destroy');

        Route::get('order-statuses', 'MasterController@orderStatuses')->name('order-statuses');
        Route::post('order-statuses', 'MasterController@storeOrderStatus')->name('order-statuses.store');
        Route::put('order-statuses/{status}', 'MasterController@updateOrderStatus')->name('order-statuses.update');
        Route::delete('order-statuses/{status}', 'MasterController@destroyOrderStatus')->name('order-statuses.destroy');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', 'ReportController@index')->name('index');
        Route::get('daily', 'ReportController@daily')->name('daily');
        Route::get('monthly', 'ReportController@monthly')->name('monthly');
        Route::get('country-wise', 'ReportController@countryWise')->name('country-wise');
        Route::get('source-wise', 'ReportController@sourceWise')->name('source-wise');
        Route::get('status-wise', 'ReportController@statusWise')->name('status-wise');
        Route::get('user-wise', 'ReportController@userWise')->name('user-wise');
        Route::get('export/{type}', 'ReportController@exportReport')->name('export');
    });

    // AJAX Search Endpoints
    Route::get('ajax/countries', 'MasterController@searchCountries')->name('ajax.countries');
    Route::get('ajax/lead-sources', 'MasterController@searchLeadSources')->name('ajax.lead-sources');
});
