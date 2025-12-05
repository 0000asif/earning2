<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\DailyTaskController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PackageManageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\SslCommerzPaymentController;
use App\Http\Controllers\UserTransactionController;
use App\Http\Controllers\WebviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('test', function () {
    return view('webview.content.test');
});

Route::get('/', function () {
    return view('webview.content.maincontent');
})->name('home');
// web view

Route::get('venture/{slug}', [WebviewController::class, 'index']);
Route::get('menu/{slug}', [WebviewController::class, 'menuindex']);
Route::get('product/{slug}', [WebviewController::class, 'productdetails']);
Route::get('products/category/{slug}', [WebviewController::class, 'categoryproduct']);
Route::get('products/brand/{slug}', [WebviewController::class, 'brandproduct']);
Route::get('get/products/by-category', [WebviewController::class, 'getcategoryproduct']);
Route::get('get/products/by-subcategory', [WebviewController::class, 'getsubcategoryproduct']);
Route::get('products/sub/category/{slug}', [WebviewController::class, 'subcategoryproduct']);
Route::get('/search', [WebviewController::class, 'search'])->name('search');
Route::get('/combo-offer', [WebviewController::class, 'combo'])->name('combo');

Route::get('get/slug/products', [WebviewController::class, 'getslugproduct']);
Route::get('view/categories', [WebviewController::class, 'allcategories']);
// cart
Route::post('add-to-cart', [CartController::class, 'addtocart']);
Route::post('order-to-cart', [CartController::class, 'ordertocart']);
Route::get('get-cart-content', [CartController::class, 'getcartcontent']);
Route::post('remove-cart', [CartController::class, 'destroy']);
Route::get('update-cart', [CartController::class, 'cartcontent']);
Route::get('get-checkcart-content', [CartController::class, 'getcheckcartcontent']);
Route::get('cart', [CartController::class, 'cart']);
Route::get('checkout', [CartController::class, 'checkout']);
Route::post('/press/order-initiate', [CartController::class, 'orderAndPay']);

Route::get('order-received', [CartController::class, 'payment'])->name('payment.methood');
Route::get('order/complete', [CartController::class, 'complete']);
Route::post('/update-cart', [CartController::class, 'updatecart']);
Route::get('load-cart', [CartController::class, 'loadcart']);
Route::post('press/order', [OrderController::class, 'pressorder']);
Route::post('update/paymentmethood', [OrderController::class, 'updatepaymentmethood']);
Route::get('get-search-content', [WebviewController::class, 'searchcontent']);
Route::get('track-order', [WebviewController::class, 'orderTraking']);
Route::post('track-now', [WebviewController::class, 'orderTrakingNow']);

Route::group(['middleware' => ['auth:web']], function () {
    Route::get('user/profile', [WebviewController::class, 'profile']);
    Route::get('user/info', [WebviewController::class, 'info']);

    Route::post('/update-email', [WebviewController::class, 'updateEmail'])->name('user.update.email');
    Route::post('/update-password', [WebviewController::class, 'updatePassword'])->name('user.update.password');
    Route::get('user/reffer_member', [WebviewController::class, 'reffer_member']);
    Route::post('update/profile', [WebviewController::class, 'updateprofile']);
    Route::post('update/profile-info', [WebviewController::class, 'updateprofileinfo']);
    Route::get('user/purchase_history', [WebviewController::class, 'orderhistory']);

    Route::get('withdrawRequest', [UserTransactionController::class, 'withdrawRequest'])->name('withdraw.request');
    Route::post('storeWithdrawRequest', [UserTransactionController::class, 'storeWithdrawRequest'])->name('withdraw.store');
    Route::any('userStatement', [UserTransactionController::class, 'selectStatement'])->name('reseller.statement');
    Route::get('/resellerWithdraw/{id?}', [UserTransactionController::class, 'withdrawRequestlist'])->name('user.withdraw.list');



    Route::get('packages/buy/{id}', [PackageManageController::class, 'buyPackage'])->name('package.buy');
    Route::get('reffermember/add', [WebviewController::class, 'reffermemberform'])->name('user.reffermemberform');
    Route::post('/package/purchase', [PackageManageController::class, 'purchase'])->name('package.purchase');

    Route::get('user/packages', [PackageManageController::class, 'userPackages'])->name('user.packages');

    Route::get('/user/package/{id}', [PackageManageController::class, 'userPackageDetails'])->name('user.package.details');

    Route::get('/user/package/{id}/tasks', [PackageManageController::class, 'userPackageTasks'])->name('user.package.tasks');

    Route::get('/user/package/{id}/task/start', [DailyTaskController::class, 'startTask'])->name('user.task.start');

    // Complete the task (POST)
    Route::post('/user/task/complete/{taskId}', [DailyTaskController::class, 'completeTask'])->name('user.task.complete');

    Route::get('/inbox', [MessageController::class, 'userInbox'])->name('user.inbox');
    Route::post('/messages/send', [MessageController::class, 'userSend'])->name('user.message.send');
});



Route::get('user/dashboard', function () {
    return view('dashboard');
})->middleware(['auth:web'])->name('dashboard');
require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
Route::get('{slug}/products', [WebviewController::class, 'slugProduct']);



// SSLCOMMERZ Start
Route::get('/example1', [SslCommerzPaymentController::class, 'exampleEasyCheckout']);
Route::get('/example2', [SslCommerzPaymentController::class, 'exampleHostedCheckout']);

Route::post('/pay', [SslCommerzPaymentController::class, 'index']);
Route::post('/pay-via-ajax', [SslCommerzPaymentController::class, 'payViaAjax']);

Route::post('/success', [SslCommerzPaymentController::class, 'success']);
Route::post('/fail', [SslCommerzPaymentController::class, 'fail']);
Route::post('/cancel', [SslCommerzPaymentController::class, 'cancel']);

Route::post('/ipn', [SslCommerzPaymentController::class, 'ipn']);
//SSLCOMMERZ END

Route::post('/pay', [PaymentController::class, 'payment']);
Route::post('/pay-with-sslcommerz', [PaymentController::class, 'pay'])->name('pay.with.sslcommerz');

// Route::post('/success', [OrderController::class, 'success']);
// Route::post('/fail', [OrderController::class, 'fail']);
// Route::post('/cancel', [OrderController::class, 'cancel']);
// Route::post('/ipn', [OrderController::class, 'ipn']);

Route::post('/ssl-success', [OrderController::class, 'sslSuccess'])->name('ssl.success');
Route::post('/ssl-fail', [OrderController::class, 'sslFail'])->name('ssl.fail');
Route::post('/ssl-cancel', [OrderController::class, 'sslCancel'])->name('ssl.cancel');


Route::post('/success', [OrderController::class, 'success'])->name('success');
Route::post('/fail', [OrderController::class, 'fail'])->name('fail');
Route::post('/cancel', [OrderController::class, 'paymentCancel'])->name('payment.cancel');

Route::get('homepolicy', [PolicyController::class, 'view'])->name('policy.view');

Route::get('courses', [WebviewController::class, 'courses'])->name('courses');
Route::get('course/{slug}', [WebviewController::class, 'courseDetails'])->name('course.show');

Route::get('blogs', [WebviewController::class, 'blogs'])->name('blogs');
Route::get('blog/{slug}', [WebviewController::class, 'blogDetails'])->name('blog.show');
