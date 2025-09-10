<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\UserProfileController;

use App\Http\Controllers\ProductController;

use App\Http\Controllers\Admin\Auth\AdminLoginController;




use App\Http\Controllers\DailyTaskController;


use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\WithdrawalController;

use App\Http\Controllers\DepositController;
use App\Http\Controllers\AdvertiseController;
use Illuminate\Support\Facades\DB;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('/wel', function () {
    return view('welcome2');
});
Route::get('/privacy/digital', function () {
    return view('privacy');
});


Route::get('/projects/shareplus', function () {
    return view('projects');
});

Route::get('/add/shareplus', function () {
    return view('add');
});

Route::get('/partner/shareplus', function () {
    return view('partner');
});

Route::get('/products', function () {
    return view('products');
});

Route::get('/whys', function () {
    return view('why');
});
Route::get('/trends', function () {
    return view('trend');
});

Route::get('/success-stories', function () {
    return view('success');
});
Route::get('/request/shareplus', function () {
    return view('request');
});
Route::get('/impact/shareplus', function () {
    return view('impact');
});

Route::get('/category/shareplus', function () {
    return view('cat');
});

Route::get('/listins/shareplus', function () {
    return view('surplus');
});

Route::get('/terms/digital', function () {
    return view('terms');
});

Route::get('/calculator/digital', function () {
    return view('calculator');
});
Route::get('/about/digital', function () {
    return view('about');
});

Route::get('/faqs/digital', function () {
    return view('faq');
});

Route::get('/testimonial/digital', function () {
    return view('testimonial');
});
Route::get('/contact/digital', function () {
    return view('contact');
});
Route::get('/blog/digital', function () {
    return view('blog');
});

Auth::routes([
    'verify'=>true
]);
Route::post('/admin/send-email', [AdminLoginController::class, 'sendEmail'])->name('admin.sendEmail');

Route::get('/social-media', [PagesController::class, 'socialMedia'])->name('social.media');
Route::get('/instapadi/ai', [PagesController::class, 'ai'])->name('social.ai');
Route::get('/instapadi/agency', [PagesController::class, 'agency'])->name('social.agency');
Route::get('/digital/products', [PagesController::class, 'brand'])->name('social.brand');


Route::post('/contact/submit', [PagesController::class, 'submitContactForm'])->name('contact.submit');

Route::get('/instapadi/multi', [PagesController::class, 'multi'])->name('social.multi');

Route::get('/instapadi/review', [PagesController::class, 'review'])->name('social.review');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware(['verified']);



Route::middleware(['auth'])->group(function () {
    Route::get('/instapadi/profile', [UserProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/create', [UserProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile', [UserProfileController::class, 'store'])->name('profile.store');
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    // Route for deleting the logged-in user's account
    Route::get('/delete', [UserProfileController::class, 'delete'])->name('delete');
Route::delete('/delete-account', [UserProfileController::class, 'destroy'])->name('account.delete');

});




Route::get('/random-alert', function() {
    // Fetch a random alert from the database using DB query builder
    $alert = DB::table('alerts')
        ->inRandomOrder()
        ->first();

    // Return the alert data as JSON
    return response()->json($alert);
});



Route::middleware('auth')->group(function () {
    Route::get('/products/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/products', [ProductController::class, 'store'])->name('product.store');
});




Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/withdrawals', [WithdrawalController::class, 'withdraw'])->name('withdrawals.show');
    Route::post('/withdrawals/{investment}', [WithdrawalController::class, 'submitWithdrawalRequest'])->name('withdraw.submit');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/request/withdrawal', [WithdrawalController::class, 'showPage'])->name('withdraw.page');
    Route::get('/withdraw', [WithdrawalController::class, 'showForm'])->name('withdraw.form');
  
});

Route::middleware(['auth'])->group(function () {
     Route::get('/wallets', [DepositController::class, 'wallets'])->name('deposits.wallets');
         Route::get('/affiliates', [DepositController::class, 'affiliates'])->name('deposits.affiliates');
           Route::get('/advert/place', [DepositController::class, 'advert'])->name('deposits.advert');
     Route::get('/withdraw', [DepositController::class, 'withdraw'])->name('deposits.withdraw');
     Route::post('/withdrawal', [DepositController::class, 'storewithdraw'])->name('withdrawal.store');
    Route::get('/deposit', [DepositController::class, 'create'])->name('deposits.create');
    Route::get('/deposits', [DepositController::class, 'index'])->name('deposits.index');
    Route::post('/deposits', [DepositController::class, 'store'])->name('deposits.store');
    Route::get('/deposits/{id}/upload-receipt', [DepositController::class, 'uploadReceiptForm'])->name('deposits.upload_receipt');
    
Route::post('/deposit/upload-receipt/{id}', [DepositController::class, 'uploadReceipt'])->name('deposit.uploadReceipt');

    // Route::post('/deposits/{id}/upload-receipt', [DepositController::class, 'uploadReceipt'])->name('deposits.upload_receipt.store');
    Route::get('/packages', [DepositController::class, 'packages'])->name('deposits.packages');
    Route::post('/purchase-package', [DepositController::class, 'purchasePackage'])->name('deposits.purchase');
});




Route::middleware(['auth'])->group(function () {
    // Daily Task routes
    Route::get('/daily-task', [DailyTaskController::class, 'show'])->name('daily-task');
    Route::post('/daily-task/submit', [DailyTaskController::class, 'submit'])->name('daily-task.submit');

    // Agents & Tasks routes
    Route::get('/agents', [DailyTaskController::class, 'agents'])->name('agents.task');
    Route::get('/instapadi/tasks', [DailyTaskController::class, 'task'])->name('instapadi.task');

    // Announcement routes
    Route::get('/announcement', [AnnouncementController::class, 'create'])->name('announcement.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcement.store');
});
Route::get('/updates', [AdvertisementController::class, 'updates'])->name('advertise.updates');

Route::middleware(['auth'])->group(function () {
    Route::get('/advertise', [AdvertisementController::class, 'create'])->name('advertise.create');
    Route::post('/advertise', [AdvertisementController::class, 'store'])->name('advertise.store');
    
Route::get('/advertise', [AdvertiseController::class, 'index'])->name('advertise.index');
Route::post('/advertise/store', [AdvertiseController::class, 'store'])->name('advertise.store');

Route::get('/user/roi', [AdvertiseController::class, 'roi'])->name('advertise.roi');

});


Route::prefix('admin')->name('admin.')->group(function () {
    // Authentication Routes
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    // Protected Admin Routes (Require Authentication)
    Route::middleware(['auth:admin'])->group(function () {
        Route::get('/dashboard', [AdminLoginController::class, 'dashboard'])->name('dashboard');
        
          Route::get('/investments', [AdminLoginController::class, 'dashboard'])->name('investments');
        
        // User Management
        Route::post('/user/{id}/suspend', [AdminLoginController::class, 'suspendUser'])->name('suspend');
        
        // Email Management
        Route::post('/email/{id?}', [AdminLoginController::class, 'sendEmail'])->name('email');

        // Deposit Management
        Route::get('/deposits', [AdminLoginController::class, 'deposits'])->name('deposits');
        Route::post('/deposits/{id}/toggle-status', [AdminLoginController::class, 'toggleDepositStatus'])->name('deposits.toggle');
        Route::post('/deposits/{id}', [AdminLoginController::class, 'updateDeposit'])->name('deposits.update');
        Route::get('/deposits/{id}/details', [AdminLoginController::class, 'getDepositDetails'])->name('deposits.details');
        Route::post('/deposit/{id}/status', [AdminLoginController::class, 'updateDepositStatus'])->name('deposit.status');

        // Withdrawal Management
        Route::post('/withdrawals/{id}/toggle-status', [AdminLoginController::class, 'toggleWithdrawalStatus'])->name('withdrawals.toggle');

 Route::get('/withdrawals', [AdminLoginController::class, 'allwithdrawal'])->name('allwithdrawal');
        // Users Management
                Route::get('/messages', [AdminLoginController::class, 'messages'])->name('messages');
        Route::get('/dailytasks', [AdminLoginController::class, 'tasks'])->name('tasks');
             Route::get('/profiles', [AdminLoginController::class, 'profiles'])->name('profiles');
Route::post('/tasks/{id}/status', [AdminLoginController::class, 'updateTaskStatus'])->name('tasks.status');
        Route::get('/users', [AdminLoginController::class, 'index'])->name('users');
        Route::get('/users/{id}/profile', [AdminLoginController::class, 'getUserProfile'])->name('admin.user.profile');
    });
});

use App\Http\Controllers\AgentController;

Route::get('/agent/register', [AgentController::class, 'showAgentForm'])->name('agent.form');
Route::post('/agent/register', [AgentController::class, 'registerAgent'])->name('agent.register');



Route::get('/receipt/{filename}', function ($filename) {
    $path = storage_path('app/public/receipts/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path);
});









use App\Http\Controllers\AdminInvestmentController;

Route::middleware('auth:admin')->get('/admin/all-investments', [AdminInvestmentController::class, 'allInvestments'])->name('admin.all-investments');



