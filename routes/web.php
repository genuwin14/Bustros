<?php

// use App\Http\Controllers\AdminController;
// use App\Http\Controllers\AssignController;
// use App\Http\Controllers\Dashboard;
// use App\Http\Controllers\Home;
// use App\Http\Controllers\Login;
// use App\Http\Controllers\Members;
// use App\Http\Controllers\Payment;
// use App\Http\Controllers\PlanController;
// use App\Http\Controllers\register;
// use App\Http\Controllers\RepairController;
// use App\Http\Controllers\Paymenthistory;
// use App\Http\Controllers\Sidebar;
// use App\Http\Controllers\Technician;
// use App\Http\Controllers\Applicants;
// use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return view('Login.index');
// });
// Route::get('/home', [Home::class, 'home'])->name('home');
// Route::get('/login', [Login::class, 'showLoginForm'])->name('Login.indexs');
// Route::get('/Signup', [Login::class, 'Signup'])->name('Login.Signup');
// Route::post('/user/store', [Login::class, 'store'])->name('user.store');
// Route::get('/verify-code', [Login::class, 'verifyCodeForm'])->name('verify-code-form');
// Route::post('/verify-code', [Login::class, 'verifyCode'])->name('verify-code');
// Route::post('login/authenticate',[Login::class, 'authenticate'])->name('login.authenticate');
// Route::get('/sidebar', [Sidebar::class, 'sidebar'])->name('sidebar');
// Route::get('/technicians', [Technician::class, 'technician'])->name('technician');
// Route::get('/dashboard', [Dashboard::class, 'dashboard'])->name('Sidebar.dashboard');
// Route::get('/applicants', [Applicants::class, 'applicants'])->name('applicants');
// Route::post('/applicants/store', [Applicants::class, 'store'])->name('applicants.store');
// Route::patch('/applicants/{id}/approve', [Applicants::class, 'approve'])->name('applicants.approve');
// Route::delete('/applicants/{id}/deny', [Applicants::class, 'deny'])->name('applicants.deny');
// Route::get('/admin', [AdminController::class, 'Admin'])->name('Sidebar.admin');
// Route::post('/admin/update', [AdminController::class, 'update'])->name('admin.update');
// Route::get('/register', [register::class, 'Register'])->name('register');
// Route::get('/plan', [PlanController::class, 'plan'])->name('plan');
// Route::post('/save-membership', [PlanController::class, 'saveMembership'])->name('saveMembership');
// Route::get('/payment', [Payment::class, 'payment'])->name('payment');
// Route::post('/payments', [Payment::class, 'savePayment'])->name('save-payment');
// Route::post('/update-payment-status/{planId}', [Payment::class, 'updatePaymentStatus'])->name('update-payment-status');
// Route::get('/member', [Members::class, 'member'])->name('member');
// Route::get('/paymenthistory', [Paymenthistory::class, 'report'])->name('report');
// Route::post('/payment-history/total', [Paymenthistory::class, 'calculateTotal'])->name('payment.calculateTotal');
// Route::post('/repair/store', [RepairController::class, 'store'])->name('repair.store');
// Route::post('/technician/store', [Technician::class, 'store'])->name('technician.store');
// Route::post('/repair/approve/{repairid}', [Technician::class, 'approveRepair'])->name('repair.approve');
// Route::post('/repair-request', [Home::class, 'storeRequest'])->name('repair-request.store');
// Route::post('/assign-technician', [AssignController::class, 'store'])->name('assign.technician');   
// Route::post('/finish-repair', [Technician::class, 'finishRepair'])->name('finish.repair');
// Route::post('/logout', [Login::class, 'logout'])->name('logout');

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssignController;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\Home;
use App\Http\Controllers\Login;
use App\Http\Controllers\Members;
use App\Http\Controllers\Payment;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\Register;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\Paymenthistory;
use App\Http\Controllers\Sidebar;
use App\Http\Controllers\Technician;
use App\Http\Controllers\Applicants;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckSession;
use App\Http\Middleware\PreventBackHistory;

// Public Routes (No Session Required)
Route::get('/', function () {
    return view('Login.index');
});

Route::get('/login', [Login::class, 'showLoginForm'])->name('Login.indexs');
Route::get('/Signup', [Login::class, 'Signup'])->name('Login.Signup');
Route::post('/user/store', [Login::class, 'store'])->name('user.store');

Route::get('/verify-code', [Login::class, 'verifyCodeForm'])->name('verify-code-form');
Route::post('/verify-code', [Login::class, 'verifyCode'])->name('verify-code');

Route::post('login/authenticate', [Login::class, 'authenticate'])->name('login.authenticate');
Route::post('/applicants/store', [Applicants::class, 'store'])->name('applicants.store');

// Protected Routes (Require Active Session)
Route::middleware([CheckSession::class, PreventBackHistory::class])->group(function () {

    Route::get('/home', [Home::class, 'home'])->name('home');
    Route::get('/dashboard', [Dashboard::class, 'dashboard'])->name('Sidebar.dashboard');

    Route::get('/sidebar', [Sidebar::class, 'sidebar'])->name('sidebar');
    Route::get('/technicians', [Technician::class, 'technician'])->name('technician');
    Route::get('/applicants', [Applicants::class, 'applicants'])->name('applicants');
    // Route::post('/applicants/store', [Applicants::class, 'store'])->name('applicants.store');
    Route::patch('/applicants/{id}/approve', [Applicants::class, 'approve'])->name('applicants.approve');
    Route::delete('/applicants/{id}/deny', [Applicants::class, 'deny'])->name('applicants.deny');

    Route::get('/admin', [AdminController::class, 'Admin'])->name('Sidebar.admin');
    Route::post('/admin/update', [AdminController::class, 'update'])->name('admin.update');

    Route::get('/register', [Register::class, 'Register'])->name('register');
    Route::get('/plan', [PlanController::class, 'plan'])->name('plan');
    Route::post('/save-membership', [PlanController::class, 'saveMembership'])->name('saveMembership');

    Route::get('/payment', [Payment::class, 'payment'])->name('payment');
    Route::post('/payments', [Payment::class, 'savePayment'])->name('save-payment');
    Route::post('/update-payment-status/{planId}', [Payment::class, 'updatePaymentStatus'])->name('update-payment-status');

    Route::get('/member', [Members::class, 'member'])->name('member');
    Route::get('/paymenthistory', [Paymenthistory::class, 'report'])->name('report');
    Route::post('/payment-history/total', [Paymenthistory::class, 'calculateTotal'])->name('payment.calculateTotal');

    Route::post('/repair/store', [RepairController::class, 'store'])->name('repair.store');
    Route::post('/technician/store', [Technician::class, 'store'])->name('technician.store');
    Route::post('/repair/approve/{repairid}', [Technician::class, 'approveRepair'])->name('repair.approve');

    Route::post('/repair-request', [Home::class, 'storeRequest'])->name('repair-request.store');

    Route::post('/assign-technician', [AssignController::class, 'store'])->name('assign.technician');
    Route::post('/finish-repair', [Technician::class, 'finishRepair'])->name('finish.repair');

});

// Logout Route (Flush Session)
Route::post('/logout', [Login::class, 'logout'])->name('logout');

// Route::post('/logout/customer', [Login::class, 'logoutCustomer'])->name('logout.customer');
// Route::post('/logout/admin', [Login::class, 'logoutAdmin'])->name('logout.admin');
