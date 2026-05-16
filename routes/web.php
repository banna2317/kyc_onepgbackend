<?php

use App\Http\Livewire\Admin\AddchargesApi;
use App\Http\Livewire\Admin\BankingverificationApi;
use App\Http\Livewire\Admin\BusinessverificationApi;
use App\Http\Livewire\Auth\Login;
use App\Http\Livewire\Admin\Users;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Livewire\Admin\Dashboard;
use App\Http\Livewire\Admin\IpwhitelistApi;
use App\Http\Livewire\Admin\KycverificationApi;
use App\Http\Livewire\Admin\VehicleverificationApi;

Route::get('/login', Login::class)->name('login');

Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');

// Protected dashboard route
Route::middleware(['admin'])->group(function () {
    Route::get('/admin/dashboard', Dashboard::class)->name('admin.dashboard');
    Route::get('/admin/users', Users::class)->name('admin.users');
    Route::get('/kyc-verification-apis', KycverificationApi::class)
        ->name('admin.kyc.apis');
    Route::get('/banking-verification-apis', BankingverificationApi::class)
        ->name('admin.banking.apis');
    Route::get('/vehicle-verification-apis', VehicleverificationApi::class)
        ->name('admin.vehicle.apis');
    Route::get('/business-verification-apis', BusinessverificationApi::class)
        ->name('admin.business.apis');
    Route::get('/add-charges-apis', AddchargesApi::class)
        ->name('admin.charges.apis');
    Route::get('/ip-whitelist', IpwhitelistApi::class)
        ->name('admin.whitelist.apis');
});
 