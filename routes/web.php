<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RecipientController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\EmailController;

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

// Redirect root to login
Route::get('/', function () {return redirect('/login');});

// Admin dashboard routes
Route::get('/admin', function () {return view('admin.dashboard');})->name('dashboard');
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Profile routes (authenticated users only)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Auth routes
require __DIR__ . '/auth.php';

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {

    // Resource routes
    Route::resource('recipients', RecipientController::class);
    Route::resource('campaigns', CampaignController::class);
    Route::resource('templates', TemplateController::class);
   
    // Email routes
    Route::get('emails/create', [EmailController::class, 'create'])->name('emails.create');
    Route::post('emails/send', [EmailController::class, 'send'])->name('emails.send');

    // Send campaign route
    Route::post('campaigns/{campaign}/send', [CampaignController::class, 'sendCampaign'])->name('campaigns.send');
});

Route::get('/templates/create', [TemplateController::class, 'create']);
Route::post('/templates', [TemplateController::class, 'store']);

