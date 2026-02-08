<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\StorageController;
use App\Http\Controllers\Admin\SchemeImageController;
use App\Http\Controllers\Admin\{
    DashBoardController,
    CategoryController,
    SubCategoryController,
    ProductController,
    UserController,
    RoleController,
    OrderController,
    MenuController,
    CollectionController,
    CouponController,
    CleaningServiceController,
    TuitionController,
    AdvertisementController,
    MedicineController,
    NotificationController,
    OfferController,
    GalleryController,
    TrendingController,
    LiveOrderController,
    RepairController,
    MembershipController,
    MetalPriceController,
    SchemeController,
    SchemeEnrollmentController
};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/login');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [DashBoardController::class, 'index'])->name('dashboard');

Route::view('/razorpay-test', 'razorpay-test');
/*
|--------------------------------------------------------------------------
| Admin Resource Routes
|--------------------------------------------------------------------------
*/
Route::resources([
    'roles'          => RoleController::class,
    'users'          => UserController::class,
    'categories'     => CategoryController::class,
    'subcategories'  => SubCategoryController::class,
    'products'       => ProductController::class,
    'menus'          => MenuController::class,
    'orders'         => OrderController::class,
    'carousels'      => \App\Http\Controllers\Admin\CarouselController::class,
    'collections'    => CollectionController::class,
    'coupons'        => CouponController::class,
    'services'       => CleaningServiceController::class,
    'galleries'      => GalleryController::class,
    'trendings'      => TrendingController::class,
    'repairs'        => RepairController::class,
    'live-orders'    => LiveOrderController::class,
    'offers'         => OfferController::class,
    'notifications'  => NotificationController::class,
    'tuitions'       => TuitionController::class,
    'advertisements' => AdvertisementController::class,
    'medicines'      => MedicineController::class,
    'memberships'    => MembershipController::class,
    'metals'         => MetalPriceController::class,

    // 👉 **Your Scheme Module**
    'schemes'            => SchemeController::class,
    'scheme-images'  => SchemeImageController::class,
    'enrollments' => SchemeEnrollmentController::class,
]);

/*
|--------------------------------------------------------------------------
| Extra Admin Routes
|--------------------------------------------------------------------------
*/
  Route::get('enrollments/{id}/payment', [App\Http\Controllers\Admin\SchemeEnrollmentController::class, 'showPaymentForm'])
        ->name('enrollments.payment');
    
    Route::post('enrollments/{id}/payment/process', [App\Http\Controllers\Admin\SchemeEnrollmentController::class, 'processPayment'])
        ->name('enrollments.payment.process');


Route::get('roles/{role}/permissions', [RoleController::class, 'editPermissions'])->name('roles.permissions');
Route::put('roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.updatePermissions');
Route::get('permissions/create', [RoleController::class, 'createPermission'])->name('roles.createPermission');
Route::post('permissions', [RoleController::class, 'storePermission'])->name('roles.storePermission');

Route::get('categories-data', [CategoryController::class, 'data'])->name('categories.data');
Route::get('menus-data', [MenuController::class, 'getData'])->name('menus.data');
Route::get('users-data', [UserController::class, 'data'])->name('users.data');
Route::get('notifications-data', [NotificationController::class, 'data'])->name('notifications.data');
Route::patch('orders/{id}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update_status');

Route::get('driver/locations', [\App\Http\Controllers\Admin\DriverLocationController::class, 'showMap'])->name('driver.location');
Route::get('/admin/driver/locations/data', [\App\Http\Controllers\Admin\DriverLocationController::class, 'getLocations'])
    ->name('admin.driver.locations.data');

Route::put('/admin/liveorders/{id}/status', [LiveOrderController::class, 'updateStatus'])->name('liveorders.updateStatus');
Route::put('/admin/orders/{id}/status', [OrderController::class, 'updateStatus']);

Route::get('/create-storage-link', [StorageController::class, 'createStorageLink'])->name('storage.link');
Route::get('/delete-account-request', [UserController::class, 'deleteAccountRequest'])->name('delete.account.request');

Route::get('/admin/profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile.index');
Route::put('/admin/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

/*
|--------------------------------------------------------------------------
| Dev Tools (Local Only)
|--------------------------------------------------------------------------
*/

    // Route::get('/dev/clear-caches', function () {
    //     Artisan::call('optimize:clear');
    //     Artisan::call('route:clear');
    //     Artisan::call('route:cache');
    //     return '✅ All caches cleared successfully.';
    // });

    // Route::get('/dev/route-list', function () {
    //     Artisan::call('route:list');
    //     return '<pre>' . Artisan::output() . '</pre>';
    // });


// Route::get('/dev/clear-caches', function () {
//     Artisan::call('optimize:clear');
//     Artisan::call('route:clear');
//     Artisan::call('route:cache');
//     return '✅ All caches cleared successfully.';
// });

// Route::get('/dev/route-list', function () {
//     Artisan::call('route:list');
//     return '<pre>' . Artisan::output() . '</pre>';
//  });

// https://srijewellery.aadhiandcomarket.com/dev/clear-caches


