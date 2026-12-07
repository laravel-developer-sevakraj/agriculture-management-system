<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\HeroSectionController;
use App\Http\Controllers\Admin\AboutSectionController;
use App\Http\Controllers\Admin\CropSectionController;


Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [HomeController::class, 'About']);
Route::get('/Services', [HomeController::class, 'Services']);
Route::get('/crops', [HomeController::class, 'Crops']);
Route::get('/contact', [HomeController::class, 'contact']);
// Route::get('/admin/index', [AdminController::class, 'index'])
//     ->name('admin.index');


/*
=========================
Admin Authentication
=========================
*/

// Admin Login Routes
Route::get('/admin', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

// Protected Admin Routes
Route::middleware('auth:admin')->group(function () {

    // Dashboard
    Route::get('/admin/index', [AdminController::class, 'index'])
        ->name('admin.index');

    // Logout
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

});



/* admin login end code.. */
  
/*

=========================
....Contact form..
=========================
*/

    Route::post('/contact',[HomeController::class, 'store'])
    ->name('contact.store');

/*

=========================
....Contact form .. END..
=========================
*/


    /* ..
    admin contact edit aur update show
    */


Route::get('/admin/contacts', [ContactController::class, 'index'])
    ->name('admin.contacts.index');

Route::delete('/admin/contacts/{id}', [ContactController::class, 'destroy'])
    ->name('admin.contacts.destroy');

    /* ..
    admin contact edit aur update show end..
    */


   /*.  HeroSection .. Dynamic Page.. */

   Route::get('/admin/HeroSection', [HeroSectionController::class, 'index'])
    ->name('admin.HeroSection.index');

    Route::post('/admin/HeroSection', [HeroSectionController::class, 'store'])
    ->name('admin.HeroSection.store');

    /*  ,.. end */

    
   /*.  About Section .. Dynamic Page.. */


    // About Section Routes

Route::get('/admin/about', [AboutSectionController::class, 'index'])
    ->name('admin.AboutSection.index');

Route::post('/admin/about/store', [AboutSectionController::class, 'store'])
    ->name('admin.AboutSection.store');




    
    //  Crop Section Routes

Route::get('/admin/cropsection', [CropSectionController::class, 'index'])
    ->name('admin.cropsection.index');

Route::post('/admin/cropsection/store', [CropSectionController::class, 'store'])
    ->name('admin.cropsection.store');