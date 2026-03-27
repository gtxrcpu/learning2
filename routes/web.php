<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LearningContentController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\SoalController;
use App\Http\Controllers\TryoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\QrisController;

// Guest routes - only accessible when not authenticated
Route::middleware(['guest', 'nocache'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware(['auth', 'nocache'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Universal settings route
    Route::get('/settings', [\App\Http\Controllers\ProfileController::class, 'settings'])->name('settings');


    // Student routes
    Route::middleware('role:siswa')->group(function () {
        Route::get('/my-learning', [HomeController::class, 'myLearning'])->name('my-learning');
        Route::get('/catalog', [HomeController::class, 'catalog'])->name('catalog');
        Route::get('/favorites', [HomeController::class, 'favorites'])->name('favorites');
        Route::get('/api/leaderboard', [HomeController::class, 'apiLeaderboard'])->name('api.leaderboard');
        Route::get('/leaderboard/{student?}', [HomeController::class, 'leaderboard'])->name('leaderboard');
        Route::get('/tryout', [TryoutController::class, 'index'])->name('tryout.index');
        Route::get('/tryout/{tugas}/cover', [TryoutController::class, 'cover'])->name('tryout.cover');
        Route::post('/tryout/{tugas}/start', [TryoutController::class, 'start'])->name('tryout.start');
        Route::get('/tryout/{tryoutSiswa}', [TryoutController::class, 'show'])->name('tryout.show');
        Route::post('/tryout/{tryoutSiswa}/answer', [TryoutController::class, 'saveAnswer'])->name('tryout.answer');
        Route::post('/tryout/{tryoutSiswa}/heartbeat', [TryoutController::class, 'heartbeat'])->name('tryout.heartbeat');
        Route::post('/tryout/{tryoutSiswa}/finish', [TryoutController::class, 'finish'])->name('tryout.finish');
        Route::get('/tryout/{tryoutSiswa}/result', [TryoutController::class, 'result'])->name('tryout.result');

        // Course specific routes
        Route::get('/course/{course}', [CourseController::class, 'show'])->name('course.show');
        Route::post('/course/{course}/enroll', [CourseController::class, 'enroll'])->name('course.enroll');
        Route::post('/course/{course}/buy', [CourseController::class, 'buyIntent'])->name('course.buy');

        // Cart routes
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add/{course}', [CartController::class, 'add'])->name('cart.add');
        Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
        Route::post('/cart/apply-promo', [CartController::class, 'applyPromo'])->name('cart.apply-promo');
        Route::post('/cart/remove-promo', [CartController::class, 'removePromo'])->name('cart.remove-promo');
        Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

        // ── Checkout / Payment ──
        Route::get('/checkout', [\App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout/initiate', [QrisController::class, 'initiateWithQris'])
            ->name('checkout.initiate')
            ->middleware('throttle:10,1');

        // ── QRIS Payment ──
        Route::post('/payment/qris/generate', [QrisController::class, 'generate'])
            ->name('payment.qris.generate')
            ->middleware('throttle:20,1');
        Route::get('/payment/qris/status/{transactionId}', [QrisController::class, 'status'])
            ->name('payment.qris.status')
            ->middleware('throttle:60,1');
        Route::get('/checkout/success/{orderCode}', [\App\Http\Controllers\CheckoutController::class, 'success'])->name('checkout.success');
        Route::get('/checkout/pending/{orderCode}', [\App\Http\Controllers\CheckoutController::class, 'pending'])->name('checkout.pending');
        Route::post('/checkout/pending/{orderCode}/upload-proof', [\App\Http\Controllers\CheckoutController::class, 'uploadProof'])->name('checkout.upload-proof');
        Route::get('/checkout/failed/{orderCode}', [\App\Http\Controllers\CheckoutController::class, 'failed'])->name('checkout.failed');
        Route::match(['GET', 'POST'], '/courses/{course}/buy-now', [\App\Http\Controllers\CheckoutController::class, 'buyNow'])->name('checkout.buy-now');
        Route::match(['GET', 'POST'], '/bundles/{bundle}/buy-now', [\App\Http\Controllers\CheckoutController::class, 'buyBundleNow'])->name('checkout.bundle.buy-now');

        // ── My Orders (user) ──
        Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{orderCode}', [\App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');
    });
    // Admin/Guru routes
    Route::middleware('role:superadmin,guru')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);

        Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
        Route::post('/reports/learners', [ReportsController::class, 'storeLearner'])->name('reports.learners.store');
        Route::put('/reports/learners/{tryoutSiswa}', [ReportsController::class, 'updateLearner'])->name('reports.learners.update');
        Route::delete('/reports/learners/{tryoutSiswa}', [ReportsController::class, 'destroyLearner'])->name('reports.learners.destroy');
        Route::post('/reports/users', [ReportsController::class, 'storeUser'])->name('reports.users.store');
        Route::put('/reports/users/{user}', [ReportsController::class, 'updateUser'])->name('reports.users.update');
        Route::delete('/reports/users/{user}', [ReportsController::class, 'destroyUser'])->name('reports.users.destroy');

        Route::get('/learning-content', [LearningContentController::class, 'index'])->name('learning-content.index');
        Route::post('/learning-content/courses', [LearningContentController::class, 'storeCourse'])->name('learning-content.courses.store');
        Route::post('/learning-content/pages', [LearningContentController::class, 'storePage'])->name('learning-content.pages.store');
        Route::put('/learning-content/pages/{sesi}', [LearningContentController::class, 'updatePage'])->name('learning-content.pages.update');
        Route::delete('/learning-content/pages/{sesi}', [LearningContentController::class, 'destroyPage'])->name('learning-content.pages.destroy');

        // Tugas Management
        Route::resource('tugas', \App\Http\Controllers\Admin\TugasController::class);
        Route::delete('tugas/{tugas}/delete-cover', [\App\Http\Controllers\Admin\TugasController::class, 'deleteCover'])
            ->name('tugas.delete-cover');

        // Course Management (dedicated CRUD for courses)
        Route::resource('courses', \App\Http\Controllers\Admin\CourseController::class);
        Route::patch('courses/{course}/toggle-status', [\App\Http\Controllers\Admin\CourseController::class, 'toggleStatus'])->name('courses.toggle-status');
        Route::delete('courses/{course}/delete-cover', [\App\Http\Controllers\Admin\CourseController::class, 'deleteCover'])->name('courses.delete-cover');

        // Bundle (Paket Course) Management
        Route::resource('bundles', \App\Http\Controllers\Admin\BundleController::class);
        Route::patch('bundles/{bundle}/toggle-status', [\App\Http\Controllers\Admin\BundleController::class, 'toggleStatus'])->name('bundles.toggle-status');
        Route::post('bundles/preview-price', [\App\Http\Controllers\Admin\BundleController::class, 'previewPrice'])->name('bundles.preview-price');

        // Soal Management
        Route::get('/soal/bulk-create', [\App\Http\Controllers\Admin\SoalController::class, 'bulkCreate'])->name('soal.bulk-create');
        Route::post('/soal/bulk-validate', [\App\Http\Controllers\Admin\SoalController::class, 'bulkValidate'])->name('soal.bulk-validate');
        Route::post('/soal/bulk-store', [\App\Http\Controllers\Admin\SoalController::class, 'bulkStore'])->name('soal.bulk-store');
        Route::resource('soal', \App\Http\Controllers\Admin\SoalController::class);

        // Legacy routes for backward compatibility
        Route::resource('tugas-legacy', TugasController::class)->names([
            'index' => 'tugas-legacy.index',
            'create' => 'tugas-legacy.create',
            'store' => 'tugas-legacy.store',
            'show' => 'tugas-legacy.show',
            'edit' => 'tugas-legacy.edit',
            'update' => 'tugas-legacy.update',
            'destroy' => 'tugas-legacy.destroy',
        ]);
        Route::resource('soal-legacy', SoalController::class)->names([
            'index' => 'soal-legacy.index',
            'create' => 'soal-legacy.create',
            'store' => 'soal-legacy.store',
            'show' => 'soal-legacy.show',
            'edit' => 'soal-legacy.edit',
            'update' => 'soal-legacy.update',
            'destroy' => 'soal-legacy.destroy',
        ]);
        // ── Payment Admin ──
        Route::get('/payment-dashboard', [\App\Http\Controllers\Admin\PaymentDashboardController::class, 'index'])->name('payment-dashboard.index');
        Route::get('/orders', [\App\Http\Controllers\Admin\AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/export', [\App\Http\Controllers\Admin\AdminOrderController::class, 'export'])->name('orders.export');
        Route::get('/orders/{orderCode}', [\App\Http\Controllers\Admin\AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{orderCode}/approve', [\App\Http\Controllers\Admin\AdminOrderController::class, 'approveManual'])->name('orders.approve');
        Route::post('/orders/{orderCode}/refund', [\App\Http\Controllers\Admin\AdminOrderController::class, 'refund'])->name('orders.refund');
    });
});

// ── Public Webhooks (no auth, no CSRF — excluded via VerifyCsrfToken) ──
Route::post('/webhook/midtrans', [\App\Http\Controllers\WebhookController::class, 'midtrans'])
    ->name('webhook.midtrans')
    ->middleware('throttle:200,1');

// QRIS Provider Callback (no auth, no CSRF)
Route::post('/payment/qris/callback', [QrisController::class, 'callback'])
    ->name('payment.qris.callback')
    ->middleware('throttle:500,1');

// Redirect root to appropriate page based on auth status
