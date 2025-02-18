<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontEndController;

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

Route::get('/', [FrontEndController::class, 'index']);
Route::get('/about', [FrontEndController::class, 'about']);
Route::get('/contact', [FrontEndController::class, 'contact']);
Route::get('/properties-for-rent', [FrontEndController::class, 'rentProperties']);
Route::get('/properties-for-sale', [FrontEndController::class, 'saleProperties']);
Route::get('/properties-for-sale-rent', [FrontEndController::class, 'saleRentProperties']);
Route::get('/featured-properties', [FrontEndController::class, 'featuredProperties']);
Route::get('/blogs', [FrontEndController::class, 'blogs']);
Route::get('/featured-blogs', [FrontEndController::class, 'featuredBlogs']);
Route::get('/mission-vision', [FrontEndController::class, 'missionVision']);
Route::get('/our-values', [FrontEndController::class, 'ourValues']);
Route::get('/company-history', [FrontEndController::class, 'companyHistory']);
Route::get('/testimonials', [FrontEndController::class, 'testimonials']);
Route::get('/awards', [FrontEndController::class, 'awards']);
Route::get('/partnerships', [FrontEndController::class, 'partnerships']);
Route::get('/projects', [FrontEndController::class, 'projects']);
Route::get('/careers', [FrontEndController::class, 'careers']);
Route::get('/properties-faqs', [FrontEndController::class, 'propertiesFaqs']);
Route::get('/team', [FrontEndController::class, 'team']);
Route::get('/our-services', [FrontEndController::class, 'ourServices']);

// Fallback route for 404 Not Found
Route::fallback(function () {
    return view('404'); // Ensure you have a 404.blade.php file in the resources/views/errors directory
});

Route::get('/{any}', function () {
    return view('app');
    })->where("any",".*");