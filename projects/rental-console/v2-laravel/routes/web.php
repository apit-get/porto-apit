<?php
// Named web routes keep navigation and forms easy to locate and edit.
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,UnitController,UnitStatusController,CustomerController,RateController,StaffController,RentalController,PrintController};
Route::middleware('guest')->group(function(){Route::get('/login',[AuthController::class,'form'])->name('login');Route::post('/login',[AuthController::class,'login'])->middleware('throttle:login')->name('login.submit');});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){
    Route::get('/',fn()=>redirect()->route('dashboard'));
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::get('/units',[UnitController::class,'index'])->name('units.index');
    Route::post('/units',[UnitController::class,'store'])->name('units.store');
    Route::get('/unit-status',[UnitStatusController::class,'index'])->name('unit-status');
    Route::get('/customers',[CustomerController::class,'index'])->name('customers.index');
    Route::post('/customers',[CustomerController::class,'store'])->name('customers.store');
    Route::get('/customers/{id}/identity-photo',[CustomerController::class,'identityPhoto'])->whereNumber('id')->name('customers.identity-photo');
    Route::get('/rates',[RateController::class,'index'])->name('rates.index');
    Route::post('/rates',[RateController::class,'store'])->name('rates.store');
    Route::get('/staff',[StaffController::class,'index'])->name('staff.index');
    Route::post('/staff',[StaffController::class,'store'])->name('staff.store');
    Route::get('/rentals',[RentalController::class,'index'])->name('rentals.index');
    Route::get('/rentals/create',[RentalController::class,'create'])->name('rentals.create');
    Route::post('/rentals',[RentalController::class,'store'])->name('rentals.store');
    Route::get('/rentals/{id}',[RentalController::class,'show'])->whereNumber('id')->name('rentals.show');
    Route::post('/rentals/{id}/payments',[RentalController::class,'payment'])->whereNumber('id')->name('rentals.payment');
    Route::post('/rentals/{id}/return',[RentalController::class,'returnUnit'])->whereNumber('id')->name('rentals.return');
    Route::get('/rentals/{id}/print/{document}',[PrintController::class,'show'])->whereNumber('id')->name('rentals.print');
});