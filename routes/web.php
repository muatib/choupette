<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\ClientAuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\CategoryAdminController;
use App\Http\Controllers\Admin\NewsAdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\RealisationsAdminController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Shipping\RelayPointController;
use App\Http\Controllers\Shipping\LabelController;
use App\Http\Controllers\PayPalController;


// Pages statiques
Route::get('/', function () {
    return view('pages.static.home');
})->name('home');

Route::get('/contact', function () {
    return view('pages.static.contact');
})->name('contact');

Route::get('/realisations', function () {
    $realisations = \App\Models\Realisation::where('active', true)
                        ->orderBy('category')
                        ->orderBy('order')
                        ->get();
    return view('pages.static.realisations', compact('realisations'));
})->name('realisations');

Route::get('/a-propos', function () {
    return view('pages.static.about');
})->name('about');

Route::get('/price', function () {
    return view('pages.static.price');
})->name('price');


// Routes boutique et produits
Route::get('/boutique', [ProductController::class, 'index'])
    ->name('shop.index');
Route::get('/boutique/{slug}', [ProductController::class, 'show'])
    ->name('shop.show');

// Routes du panier
Route::prefix('panier')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart');
    Route::post('/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/remove', [CartController::class, 'remove'])->name('cart.remove');
});

// Routes d'authentification
Route::get('/login', [ClientAuthController::class, 'showLoginForm'])
    ->name('login');
Route::post('/login', [ClientAuthController::class, 'login']);
Route::get('/register', [ClientAuthController::class, 'showRegistrationForm'])
    ->name('register');
Route::post('/register', [ClientAuthController::class, 'register']);
Route::post('/logout', [ClientAuthController::class, 'logout'])
    ->name('logout');

// Routes du compte client
Route::middleware('auth')->group(function () {
    Route::get('/compte', [ClientController::class, 'show'])
        ->name('compte');
    Route::get('/compte/commande/{id}', [ClientController::class, 'orderDetails'])
        ->name('client.order.details');
    Route::post('/compte/password', [ClientController::class, 'updatePassword'])
        ->name('password.update.client');
    Route::put('/address/{id}', [ClientController::class, 'updateAddress'])
        ->name('address.update');
    Route::post('/address/{id}/default', [ClientController::class, 'setDefaultAddress'])
        ->name('address.set-default');
});

// Route pour le formulaire de contact
Route::post('/contact', [ContactController::class, 'submit'])
    ->name('contact.submit');


Route::middleware(['guest'])->group(function () {
    // Routes pour les utilisateurs non connectés
});

Route::middleware(['auth.throttle'])->group(function () {
    // Routes avec limitation des tentatives d'authentification
});

Route::post('/two-factor/verify', [ClientAuthController::class, 'verifyTwoFactor'])
    ->name('two-factor.verify');
Route::post('/two-factor/enable', [ClientAuthController::class, 'enableTwoFactor'])
    ->name('two-factor.enable');
Route::post('/two-factor/disable', [ClientAuthController::class, 'disableTwoFactor'])
    ->name('two-factor.disable');

Route::get('/checkout', function () {
    return view('shop.checkout');
})->name('checkout');


// Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');

Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::get('/order/create', [OrderController::class, 'createOrderForm'])->name('order.create.form');
    Route::post('/order/create', [OrderController::class, 'createOrder'])->name('order.create');
    Route::get('/order/payment/{order}', [OrderController::class, 'paymentPage'])->name('order.payment');
    Route::get('/payment/{order}', [OrderController::class, 'paymentPage'])->name('payment.show');
    Route::post('/payment/{order}/process', [OrderController::class, 'processPayment'])->name('payment.process');

    // Nouvelles routes pour Stripe
    Route::get('/payment/{order}/3ds', [OrderController::class, 'handle3DSecure'])->name('payment.handle-3ds');
    Route::get('/order/{order}/success', [OrderController::class, 'success'])->name('order.success');
    Route::get('/order/{order}/transfer-instructions', [OrderController::class, 'transferInstructions'])->name('order.transfer.instructions');

    // Routes PayPal
    Route::get('/order/{order}/paypal/checkout', [PayPalController::class, 'checkout'])->name('paypal.checkout');
    Route::get('/order/{order}/paypal/success', [PayPalController::class, 'success'])->name('paypal.success');
    Route::get('/order/{order}/paypal/cancel', [PayPalController::class, 'cancel'])->name('paypal.cancel');

    // Routes pour les adresses
    Route::prefix('addresses')->group(function () {
        Route::get('/', [AddressController::class, 'index'])->name('addresses.index');
        Route::get('/create', [AddressController::class, 'create'])->name('addresses.create');
        Route::post('/', [AddressController::class, 'store'])->name('addresses.store');
        Route::get('/{address}/edit', [AddressController::class, 'edit'])->name('addresses.edit');
        Route::put('/{address}', [AddressController::class, 'update'])->name('addresses.update');
        Route::delete('/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    });
});

Route::get('/panier/content', [CartController::class, 'getCartContent']);

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');


// Route de connexion admin (accessible sans authentification)
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');


Route::prefix('admin/temp')
    ->name('admin.temp.')
    ->middleware(\App\Http\Middleware\SimpleAdminAuth::class)
    ->group(function () {
        // Routes existantes
        Route::get('/', [DashboardAdminController::class, 'index'])->name('index');
        Route::post('/products', [ProductAdminController::class, 'createProduct'])->name('createProduct');
        Route::post('/categories', [CategoryAdminController::class, 'createCategory'])->name('createCategory');
        Route::delete('/products/{id}', [ProductAdminController::class, 'deleteProduct'])->name('deleteProduct');
        Route::delete('/categories/{id}', [CategoryAdminController::class, 'deleteCategory'])->name('deleteCategory');
        Route::get('/products/{id}/edit', [ProductAdminController::class, 'editProduct'])->name('editProduct');
        Route::put('/products/{id}', [ProductAdminController::class, 'updateProduct'])->name('updateProduct');
        Route::delete('/product-image/{id}', [ProductAdminController::class, 'deleteProductImage'])->name('deleteProductImage');

        // Nouvelles routes pour les news
        Route::post('/news', [NewsAdminController::class, 'createNews'])->name('createNews');
        Route::delete('/news/{id}', [NewsAdminController::class, 'deleteNews'])->name('deleteNews');
        Route::put('/news/{id}', [NewsAdminController::class, 'updateNews'])->name('updateNews');

        Route::get('/realisations', [RealisationsAdminController::class, 'index'])->name('realisations');
        Route::post('/realisations', [RealisationsAdminController::class, 'createRealisation'])->name('createRealisation');
        Route::put('/realisations/{id}', [RealisationsAdminController::class, 'updateRealisation'])->name('updateRealisation');
        Route::delete('/realisations/{id}', [RealisationsAdminController::class, 'deleteRealisation'])->name('deleteRealisation');

        // Nouvelles routes pour la génération d'étiquettes
        Route::get('/orders/{order}/label', [LabelController::class, 'showForm'])->name('orders.label');
        Route::post('/orders/{order}/label', [LabelController::class, 'generateLabel'])->name('orders.label.generate');
        Route::get('/orders/{order}/track', [LabelController::class, 'trackShipment'])->name('orders.track');
    });

// Routes pour la recherche de points relais
Route::prefix('shipping')->name('shipping.')->group(function () {
    Route::get('/relay-points/search', [RelayPointController::class, 'search'])->name('relay-points.search');
    Route::get('/relay-points/{id}', [RelayPointController::class, 'details'])->name('relay-points.details');
});

Route::get('/forgot-password', [ClientAuthController::class, 'showForgotPasswordForm'])
    ->name('password.request');
Route::post('/reset-password', [ClientAuthController::class, 'resetPassword'])
    ->name('password.reset');

Route::get('/couture', function () {
    return view('pages.static.couture');
})->name('couture');


Route::get('/order/back-to-cart', [OrderController::class, 'backToCart'])
    ->name('order.back-to-cart')
    ->middleware('auth');


    // Routes pour la gestion des commandes
Route::prefix('admin/temp/orders')->name('admin.temp.orders.')->middleware(\App\Http\Middleware\SimpleAdminAuth::class)->group(function () {
    Route::get('/', 'App\Http\Controllers\Admin\OrderAdminController@index')->name('index');
    Route::get('/filter', 'App\Http\Controllers\Admin\OrderAdminController@filter')->name('filter');
    Route::get('/{id}', 'App\Http\Controllers\Admin\OrderAdminController@show')->name('show');
    Route::put('/{id}/status', 'App\Http\Controllers\Admin\OrderAdminController@updateStatus')->name('update-status');
    Route::put('/{id}/tracking', 'App\Http\Controllers\Admin\OrderAdminController@addTracking')->name('add-tracking');
    Route::put('/{id}/cancel', 'App\Http\Controllers\Admin\OrderAdminController@cancelOrder')->name('cancel');
    Route::get('/{id}/invoice', 'App\Http\Controllers\Admin\OrderAdminController@downloadInvoice')->name('download-invoice');
});
