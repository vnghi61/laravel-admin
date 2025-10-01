<?php
use App\Http\Controllers\Api\ConsultationController;
use App\Http\Controllers\Api\NewsCategoryController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\PromotionController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\ServiceCategoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public api
Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);
Route::get('promotions', [PromotionController::class, 'index']);
Route::get('service-categories', [ServiceCategoryController::class, 'index']);
Route::get('services', [ServiceController::class, 'index']);
Route::get('services/{id}', [ServiceController::class, 'show'])->middleware('auth.optional');
Route::get('news-categories', [NewsCategoryController::class, 'index']);
Route::get('news', [NewsController::class, 'index']);
Route::get('news/{id}', [NewsController::class, 'show']);
Route::put('news/{id}/increase-view',[NewsController::class, 'increaseView'])->middleware('throttle:10,1');
Route::get('reviews', [ReviewController::class, 'index']);
Route::post('check-promotion', [PromotionController::class, 'checkPromotion']);
Route::get('my-promotions', [PromotionController::class, 'myPromotion'])->middleware('auth.optional');


// Private api
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('me', [AuthController::class, 'check']);
    Route::post('profile', [AuthController::class, 'profile']);
    Route::post('upload', [AuthController::class, 'upload']);
    Route::post('consultation', [ConsultationController::class, 'store']);
    Route::resource('bookings', BookingController::class)->only(['index', 'store']);
    Route::put('bookings/{id}/cancel', [BookingController::class, 'cancel']);
    Route::resource('/cart', CartController::class);
    Route::post('/add-item-cart', [CartController::class, 'addItemCart']);
    Route::post('/update-item-cart/{cartId}/{cartItemId}', [CartController::class, 'updateItemCart']);
    Route::delete('/remove-item-cart/{id}', [CartController::class, 'deleteItemCart']);
    Route::resource('favorites', FavoriteController::class);
    Route::resource('reviews', ReviewController::class)->except('index');
});

Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Route not found'
    ], 404);
});