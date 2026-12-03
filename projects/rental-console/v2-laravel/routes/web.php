<?php
// Named routes map forms to guarded CRUD and rental actions.
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,UnitController,UnitStatusController,CustomerController,RateController,StaffController,RentalController,PrintController,ProfileController,PasswordResetController};

Route::middleware('guest')->group(function () {
    Route::get('/password/reset', [PasswordResetController::class, 'form'])->name('password.reset.form');
    Route::post('/password/reset', [PasswordResetController::class, 'reset'])->middleware('throttle:3,1')->name('password.reset.submit');
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.submit');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile/password', [ProfileController::class, 'passwordForm'])->name('profile.password');
    Route::post('/profile/password', [ProfileController::class, 'changePassword'])->middleware('throttle:6,1')->name('profile.password.update');

    Route::get('/units', [UnitController::class, 'index'])->name('units.index');
    Route::post('/units', [UnitController::class, 'store'])->name('units.store');
    Route::post('/units/{id}/update', [UnitController::class, 'update'])->whereNumber('id')->name('units.update');
    Route::post('/units/{id}/deactivate', [UnitController::class, 'destroy'])->whereNumber('id')->name('units.destroy');

    Route::get('/unit-status', [UnitStatusController::class, 'index'])->name('unit-status');

    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::post('/customers/{id}/update', [CustomerController::class, 'update'])->whereNumber('id')->name('customers.update');
    Route::post('/customers/{id}/delete', [CustomerController::class, 'destroy'])->whereNumber('id')->name('customers.destroy');
    Route::get('/customers/{id}/identity-photo', [CustomerController::class, 'identityPhoto'])->whereNumber('id')->name('customers.identity-photo');

    Route::get('/rates', [RateController::class, 'index'])->name('rates.index');
    Route::post('/rates', [RateController::class, 'store'])->name('rates.store');
    Route::post('/rates/{id}/update', [RateController::class, 'update'])->whereNumber('id')->name('rates.update');
    Route::post('/rates/{id}/delete', [RateController::class, 'destroy'])->whereNumber('id')->name('rates.destroy');

    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::post('/staff/{id}/update', [StaffController::class, 'update'])->whereNumber('id')->name('staff.update');
    Route::post('/staff/{id}/deactivate', [StaffController::class, 'destroy'])->whereNumber('id')->name('staff.destroy');

    Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::get('/rentals/create', [RentalController::class, 'create'])->name('rentals.create');
    Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('/rentals/{id}/edit', [RentalController::class, 'edit'])->whereNumber('id')->name('rentals.edit');
    Route::post('/rentals/{id}/update', [RentalController::class, 'update'])->whereNumber('id')->name('rentals.update');
    Route::post('/rentals/{id}/cancel', [RentalController::class, 'cancel'])->whereNumber('id')->name('rentals.cancel');
    Route::get('/rentals/{id}', [RentalController::class, 'show'])->whereNumber('id')->name('rentals.show');
    Route::post('/rentals/{id}/payments', [RentalController::class, 'payment'])->whereNumber('id')->name('rentals.payment');
    Route::post('/rentals/{id}/return', [RentalController::class, 'returnUnit'])->whereNumber('id')->name('rentals.return');
    Route::get('/rentals/{id}/print/{document}', [PrintController::class, 'show'])->whereNumber('id')->name('rentals.print');
});
