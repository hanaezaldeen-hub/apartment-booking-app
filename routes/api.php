<?php

use App\Http\Controllers\ApartmentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\VerificationController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


    


// 1. مسارات المصادقة (عامة)
//Route::prefix('auth')->controller(AuthController::class)->group(function () {
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
//});

// 2. مسارات المستخدم المحمي (تتطلب تسجيل دخول)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);

 Route::post('/update-images', [UserController::class, 'updateProfileImages']);
    
    Route::prefix('users')->controller(UserController::class)->group(function () {
        Route::get('profile', 'showProfile');
        Route::put('profile', 'updateProfile');

    });


    Route::middleware('admin')->prefix('admin/users')->controller(UserController::class)->group(function () {
        Route::put('{user}/approve', 'approveUser');
        Route::delete('{user}', 'destroy');
    });

   


    });

     Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    // إذا وصل الطلب إلى هذا السطر، فهذا يعني أن التوكن صالح، والمستخدم موثق
    return response()->json([
        'user' => $request->user(),
        'message' => 'Token is valid and user is authenticated.'
    ], 200);
});


Route::middleware('auth:sanctum')->group(function () {
 
     // ---------------------------------التصفح والبحث------------------------------------------
  
    Route::get('apartments', [ApartmentController::class, 'index']);
        Route::get('apartments/show', [ApartmentController::class, 'showByID']);
    Route::get('apartment/search', [ApartmentController::class, 'search']);

     // ---------------------------------عرض التفاصيل------------------------------------------

    Route::get('apartments/show/{id}', [ApartmentController::class, 'show']);

     // ---------------------------------الفلترة حسب الطلب------------------------------------------

    Route::post('/apartments/filter', [ApartmentController::class, 'filter']);

     // ---------------------------------الاضافة للشقة------------------------------------------


    Route::post('apartments/add', [ApartmentController::class, 'addAprtment']);

     // ---------------------------------تقييم الشقة------------------------------------------


    Route::post('/apartments/{id}/review', [ApartmentController::class, 'review']);

    Route::get('/apartments/{apartmentId}/reviews', [ReviewController::class, 'getReviewsByApartment']);


     // ---------------------------------عرض الممفضلة------------------------------------------


    Route::get('/favorites', [FavoriteController::class, 'index']);


     // ---------------------------------الاضافة للمفضلة------------------------------------------


    Route::post('/favorites/AddToFavorite/{apartmentId}', [FavoriteController::class, 'AddToFavorite']);
        Route::get('/favorites/stateOf/{apartmentId}', [FavoriteController::class, 'favState']);

    
});


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');


});// راوت لتمكين المستأجر من تعديل الحجز إذا كانت الحالة 'pending'
Route::put('/bookings/{booking}/tenant', [BookingController::class, 'tenantUpdate'])->name('bookings.tenantUpdate');
// راوت لعرض كل الحجوزات الخاصة بمالك الشقق
Route::get('/owner/bookings', [BookingController::class, 'ownerBookings'])->name('bookings.owner');


Route::post('/users/{id}/approve', [UserController::class, 'approveUser'])->middleware('auth:admin');