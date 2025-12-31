<?php

use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\AdminCourseController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\AdminProfileController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\InstructorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Backend\InstructorProfileController;
use App\Http\Controllers\backend\SliderController;
use App\Http\Controllers\Backend\SubcategoryController;
use App\Http\Controllers\frontend\FrontendDashboardController;
use App\Http\Controllers\backend\InfoController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\backend\AdminInstructorController;
use App\Http\Controllers\backend\AdminOrderController;
use App\Http\Controllers\backend\CartController;
use App\Http\Controllers\backend\CheckoutController;
use App\Http\Controllers\backend\CouponController;
use App\Http\Controllers\backend\CourseController;
use App\Http\Controllers\backend\CourseSectionController;
use App\Http\Controllers\backend\LectureController;
use App\Http\Controllers\backend\SettingController;
use App\Http\Controllers\backend\UserProfileController;
use App\Http\Controllers\frontend\WishlistController;
use App\Http\Controllers\frontend\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backend\SocialController;



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



//google route
Route::get('/auth/google', [SocialController::class, 'googleLogin'])->name('auth.google');
Route::get('/auth/google-callback', [SocialController::class, 'googleAuthentication'])->name('auth.google-callback');

Route::get('/admin/login', [AdminController::class, 'Login'])->name('admin.login');
Route::post('/admin/login', [AuthenticatedSessionController::class, 'store'])->name('admin.login.store');

Route::middleware(['auth.instructor', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'Dashboard'])->name('dashboard');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    /*profile Admin*/
    Route::get('/profile', [AdminProfileController::class, 'Profile'])->name('profile');
    Route::post('/profile/store', [AdminProfileController::class, 'profileStore'])->name('profile.store');
    Route::get('/settings', [AdminProfileController::class, 'Settings'])->name('settings');
    Route::post('/password/update', [AdminProfileController::class, 'PasswordUpdate'])->name('password.update');

    Route::resource('category', CategoryController::class);
    Route::resource('subcategory', SubcategoryController::class);


    /*control instractor */
    Route::resource('instructor', AdminInstructorController::class);
    Route::post('update/status', [AdminInstructorController::class, 'updateStatus'])->name('instructor.update.status');
    Route::get('/instructor-active-list', [AdminInstructorController::class, 'activeInstructor'])->name('instructor.active');


    /* manage slider controller */

    Route::resource('slider', SliderController::class);

    /* manage infobox controller */
    Route::resource('info', InfoController::class);


    //mail setting
    Route::get('/mail-setting', [SettingController::class, 'mailSetting'])->name('mailSetting');
    Route::put('/mail-setting/update', [SettingController::class, 'mailSettingUpdate'])->name('mailSetting.update');


    //stripe setting
    Route::get('/stripe-setting', [SettingController::class, 'stripeSetting'])->name('stripeSetting');
    Route::post('/stripe-setting/update', [SettingController::class, 'stripeSettingUpdate'])->name('stripeSetting.update');

    //google setting
    Route::get('/google-setting', [SettingController::class, 'googleSetting'])->name('googleSetting');
    Route::post('/google-setting/update', [SettingController::class, 'googleSettingUpdate'])->name('googleSetting.update');

    //control course

    Route::resource('course', AdminCourseController::class);
    Route::post('course-status', [AdminCourseController::class, 'courseStatus'])->name('course.status');
    //Order Controller
    Route::resource('order', AdminOrderController::class);
});



/*Instractor login*/

Route::get('/instructor/login', [InstructorController::class, 'Login'])->name('instructor.login');
Route::post('/instructor/login', [AuthenticatedSessionController::class, 'store'])->name('instructor.login.store');

Route::middleware(['auth.instructor', 'verified', 'role:instructor'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/dashboard', [InstructorController::class, 'Dashboard'])->name('dashboard');
    Route::post('/logout', [InstructorController::class, 'logout'])->name('logout');

    /*profile*/
    Route::get('/profile', [InstructorProfileController::class, 'Profile'])->name('profile');
    Route::post('/profile/store', [InstructorProfileController::class, 'profileStore'])->name('profile.store');
    Route::get('/settings', [InstructorProfileController::class, 'Settings'])->name('settings');
    Route::post('/password/update', [InstructorProfileController::class, 'PasswordUpdate'])->name('password.update');

    /* manage Courses  */
    Route::resource('course', CourseController::class);
    Route::resource('course-section', CourseSectionController::class);
    Route::get('/get-subcategory/{categoryId}', [CategoryController::class, 'getSubcategory']);

    // manage Lecture
    Route::resource('lecture', LectureController::class);

    //manage coupon
    Route::resource('coupon', CouponController::class);
});


// user route list
Route::middleware(['auth', 'verified', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'Dashboard'])->name('dashboard');

    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    /*profile*/
    Route::get('/profile', [UserProfileController::class, 'Profile'])->name('profile');
    Route::post('/profile/store', [UserProfileController::class, 'profileStore'])->name('profile.store');
    Route::get('/settings', [UserProfileController::class, 'Settings'])->name('settings');
    Route::post('/password/update', [UserProfileController::class, 'PasswordUpdate'])->name('password.update');
    // wishlist dashboard routes
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::get('wishlist-data', [WishlistController::class, 'getWishlist']);
    Route::delete('/wishlist-delete/{id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});




// frontend routes //


Route::get('/', [FrontendDashboardController::class, 'home'])->name('frontend.home');
Route::get('/course-details/{slug}', [FrontendDashboardController::class, 'View'])->name('frontend.course.details');

// wishlist routes
Route::get('/wishlist/all', [WishlistController::class, 'allWishlist'])->name('all-wishlist');
Route::post('/wishlist/add', [WishlistController::class, 'addToWishlist']);

// cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart/all', [CartController::class, 'allCart'])->name('all-cart');
Route::get('/fetch/cart', [CartController::class, 'fetchCart']);
Route::post('/remove/cart', [CartController::class, 'removeCart']);

//Checkout routes
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
// apply coupon
Route::post('/apply-coupon', [CouponController::class, 'applyCoupon']);

Route::post('/remove-coupon', [CouponController::class, 'removeCoupon']);

//checkout apply coupon
Route::post('checkout/apply-coupon', [CouponController::class, 'applyCouponCheckout'])->name('checkout.apply.coupon');
Route::post('checkout/remove-coupon', [CouponController::class, 'removeCouponCheckout'])->name('checkout.remove.coupon');

Route::middleware('auth')->group(function () {
    Route::post('/order', [OrderController::class, 'order'])->name('order');
    Route::get('payment-success', [OrderController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('payment-cancelled', [OrderController::class, 'paymentCancelled'])->name('payment.cancelled');
});
// Route::get('/send-test-mail', [\App\Http\Controllers\MailTestController::class, 'send']);


require __DIR__ . '/auth.php';
