<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\SubcategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\DriverLocationController;
use App\Http\Controllers\Api\CarouselController;
use App\Http\Controllers\Api\MedicineController;
use App\Http\Controllers\Api\AdvertisementController;
use App\Http\Controllers\Api\TuitionController;
use App\Http\Controllers\Api\SevakarOrderController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\OfferController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\RepairController;
        use App\Http\Controllers\Api\MembershipController;
use App\Http\Controllers\Api\LiveOrderController;
use App\Http\Controllers\Api\SchemeImageController;
use App\Http\Controllers\Api\ShopController;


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
Route::prefix('v1')->group(function () {
    Route::post('signup', [AuthController::class, 'signup']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('driver/login', [AuthController::class, 'driverLogin']);
        Route::post('verify', [AuthController::class, 'verifyOtp']);
        Route::get('scheme-images/{user_id}', [SchemeImageController::class, 'getUserSchemeImages']);

Route::get('/offers', [OfferController::class, 'index']);
Route::get('/notifications', [NotificationController::class, 'index']);

    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);
    Route::get('categories', [CategoryController::class, 'list']);
    Route::get('carousels', [CarouselController::class, 'list']);
    Route::get('trendings', [CarouselController::class, 'trendings']);
    Route::get('galleries', [CarouselController::class, 'galleries']);
    Route::get('collections', [CategoryController::class, 'collections']);


    Route::get('subcategories', [SubcategoryController::class, 'list']);
    Route::get('products', [ProductController::class, 'list']);
    Route::get('schemes', [App\Http\Controllers\Api\SchemeController::class, 'index']);
Route::get('scheme-types', [App\Http\Controllers\Api\SchemeController::class, 'getSchemeTypes']);
Route::get('metal-prices', [App\Http\Controllers\Api\SchemeController::class, 'getMetalPrices']);
Route::get('shop-details', [ShopController::class, 'index']);


    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('profile', [AuthController::class, 'profile']);
        Route::put('profile', [AuthController::class, 'updateProfile']);


Route::get('schemes/enrolled', [App\Http\Controllers\Api\SchemeController::class, 'enrolledSchemes']);
    
    // Enroll in scheme (with monthly_amount)
    Route::post('schemes/enroll', [App\Http\Controllers\Api\SchemeController::class, 'enroll']);
    
    // Get wallet
    Route::get('wallet', [App\Http\Controllers\Api\SchemeController::class, 'getWallet']);
    
    // Get payment history
    Route::get('schemes/payments/{enrollment_id}', [App\Http\Controllers\Api\SchemeController::class, 'paymentHistory']);
    
    // ===== RAZORPAY PAYMENT ROUTES =====
    // Create Razorpay order
    Route::post('payment/create-order', [App\Http\Controllers\Api\SchemeController::class, 'createPaymentOrder']);
    
    // Verify and process payment
    Route::post('payment/verify', [App\Http\Controllers\Api\SchemeController::class, 'verifyPayment']);
    
    
    
Route::post('/memberships', [MembershipController::class, 'store']);
 Route::get('/orders', [OrderController::class, 'index']);           // List all orders
    Route::get('/orders/{id}', [OrderController::class, 'show']);       // Order detail
    Route::post('/orders', [OrderController::class, 'store']);          // Create order
    Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus']);        Route::get('driver/orders', [OrderController::class, 'listForDriver']);
        Route::post('order/create', [OrderController::class, 'store']);
                Route::put('orders/update-status', [OrderController::class, 'updateOrderStatus']);

        Route::get('order/detail/{id}', [OrderController::class, 'detail']);
        Route::prefix('repairs')->group(function () {
    Route::get('/', [RepairController::class, 'index']);      // List all repairs
    Route::post('/', [RepairController::class, 'store']);     // Create new repair
    Route::get('/{id}', [RepairController::class, 'show']);   // Show specific repair
});

Route::get('/live-orders', [LiveOrderController::class, 'index']);
Route::post('/live-orders', [LiveOrderController::class, 'store']);
Route::get('/live-orders/{id}', [LiveOrderController::class, 'show']);

        Route::post('cart/add', [CartController::class, 'addToCart']); // Add product to cart
        Route::get('cart', [CartController::class, 'viewCart']); // View cart
        Route::delete('cart/{id}/remove', [CartController::class, 'removeFromCart']); // Remove product from cart
        Route::delete('cart/clear', [CartController::class, 'clearCart']);
        Route::patch('cart/{id}/increment', [CartController::class, 'incrementQuantity']);
        Route::patch('cart/{id}/decrement', [CartController::class, 'decrementQuantity']);
        Route::get('/addresses', [AddressController::class, 'list']);
        Route::post('/addresses/create', [AddressController::class, 'store']);
        Route::post('/addresses/{id}/set-active', [AddressController::class, 'updateActiveStatus']);
Route::post('/apply-coupon', [CouponController::class, 'applyCoupon']);
Route::post('/remove-coupon', [CouponController::class, 'removeCoupon']);
    Route::post('services/create', [CleaningServiceController::class, 'store']);     // Create new
   
// Edit address
Route::put('/address/edit/{id}', [AddressController::class, 'update']);
Route::delete('/address/delete/{id}', [AddressController::class, 'destroy']);
Route::post('update-location', [DriverLocationController::class, 'updateLocation']);

// Route to get the driver's current location
Route::get('get-location/{driver_id}', [DriverLocationController::class, 'getLocation']);
    });
     Route::get('/medicines', [MedicineController::class, 'index']);

// Store a new medicine
Route::post('/medicines', [MedicineController::class, 'store']);

// Get a single medicine by ID
Route::get('/medicines/{id}', [MedicineController::class, 'show']);

// Update a medicine
Route::put('/medicines/{id}', [MedicineController::class, 'update']);
Route::patch('/medicines/{id}', [MedicineController::class, 'update']); // optional (PATCH support)

// Delete a medicine
Route::delete('/medicines/{id}', [MedicineController::class, 'destroy']);
Route::get('/advertisements', [AdvertisementController::class, 'index']);

// Store new advertisement
Route::post('/advertisements', [AdvertisementController::class, 'store']);
Route::get('/tuitions', [TuitionController::class, 'index']);

// Store new tuition
Route::post('/tuitions', [TuitionController::class, 'store']);
Route::post('/sevakar/orders', [SevakarOrderController::class, 'store']);
  // Update status
});

