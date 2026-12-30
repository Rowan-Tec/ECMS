<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
})->name('home');

/*
|--------------------------------------------------------------------------
| Guest Routes: Login and Registration
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    // Registration Step 1
    Route::get('/register', [RegistrationController::class, 'showStepOne'])
        ->name('register');

    Route::post('/register', [RegistrationController::class, 'storeStepOne'])
        ->middleware('throttle:5,1')
        ->name('register.step1.store');

    // Registration Step 2
    Route::get('/register/class-details', [
        RegistrationController::class,
        'showStepTwo'
    ])->name('register.step2');

    Route::post('/register/class-details', [
        RegistrationController::class,
        'storeStepTwo'
    ])->middleware('throttle:10,1')->name('register.step2.store');

    // Registration Step 3
    Route::get('/register/payment', [
        RegistrationController::class,
        'showStepThree'
    ])->name('register.step3');

    // Final Registration Submission
    Route::post('/register/submit', [
        RegistrationController::class,
        'submitRegistration'
    ])->middleware('throttle:5,1')->name('register.submit');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // Registration Confirmation
    Route::get('/register/confirmation', [
        RegistrationController::class,
        'showConfirmation'
    ])->name('register.confirmation');

    // PayFast Checkout
    Route::get('/payments/{payment}/checkout', [
        PaymentController::class,
        'checkout'
    ])->name('payments.checkout');

    // PayFast Return Pages
    Route::get('/payments/{payment}/success', [
        PaymentController::class,
        'success'
    ])->name('payments.success');

    Route::get('/payments/{payment}/cancel', [
        PaymentController::class,
        'cancel'
    ])->name('payments.cancel');

    /*
    |--------------------------------------------------------------------------
    | Role-Based Dashboards
    |--------------------------------------------------------------------------
    */

    Route::get('/super/dashboard', function () {
        return view('dashboards.super');
    })->middleware('role:super_user')->name('super.dashboard');

    Route::get('/admin/dashboard', function () {
        return view('dashboards.admin');
    })->middleware('role:administrator')->name('admin.dashboard');

    Route::get('/teacher/dashboard', function () {
        return view('dashboards.teacher');
    })->middleware('role:teacher_owner')->name('teacher.dashboard');

    Route::get('/parent/dashboard', function () {
        return view('dashboards.parent');
    })->middleware('role:parent')->name('parent.dashboard');

    Route::get('/learner/dashboard', function () {
        return view('dashboards.learner');
    })->middleware('role:learner')->name('learner.dashboard');
});

/*
|--------------------------------------------------------------------------
| PayFast Notification Route
|--------------------------------------------------------------------------
| Public endpoint required for server-to-server notifications.
| Payment verification must be implemented before enabling checkout.
*/

Route::post('/payments/payfast/notify', [
    PaymentController::class,
    'notify'
])->name('payments.notify');