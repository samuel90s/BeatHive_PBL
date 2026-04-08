<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscoverController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PricingController;

use App\Http\Controllers\TrackController;
use App\Http\Controllers\TrackManagerController;
use App\Http\Controllers\SoundEffectController;
use App\Http\Controllers\SFXManagerController;

use App\Http\Controllers\ContentModerationController;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\SubscriptionPlanController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\FaqCategoryController;
use App\Http\Controllers\SoundCategoryController;
use App\Http\Controllers\SoundSubcategoryController;
use App\Http\Controllers\SoundTagController;
use App\Http\Controllers\SoundLicenseController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Tanpa Login)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pricing', [PricingController::class, 'index'])->name('pricing.index');
Route::get('/help/faq', [FaqController::class, 'public'])->name('faq.public');

// Webhook Midtrans — HARUS public & tanpa CSRF
Route::post('/payment/notification', [PricingController::class, 'paymentNotification'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Guest only (Login/Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', fn($token) => view('auth.reset-password', ['token' => $token]))->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES (Semua user yang sudah login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard & Discover
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/discover', [DiscoverController::class, 'index'])->name('discover');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::delete('/cart/{key}', [CartController::class, 'remove'])->name('cart.remove');

    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::match(['put', 'patch'], '/', [ProfileController::class, 'update'])->name('update');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // Checkout & Payment
    Route::post('/checkout', [PricingController::class, 'checkout'])->name('checkout');
    Route::get('/payment/finish', [PricingController::class, 'paymentFinish'])->name('payment.finish');
    Route::get('/payment/success', [PricingController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/payment/pending', [PricingController::class, 'paymentPending'])->name('payment.pending');
    Route::get('/payment/error', [PricingController::class, 'paymentError'])->name('payment.error');

    // ====================================================
    // TRACKS — Public routes (semua user)
    // ====================================================
    Route::prefix('tracks')->name('tracks.')->group(function () {
        Route::get('search/json', [TrackController::class, 'search'])->name('search');
        Route::get('/', [TrackController::class, 'index'])->name('index');
        Route::get('/{track:slug}', [TrackController::class, 'show'])->name('show');
        Route::get('/{track:slug}/download', [TrackController::class, 'download'])->name('download');
    });

    // TRACKS — Author/Admin only (upload & manage)
    Route::prefix('tracks')->name('tracks.')->middleware('role:author,admin')->group(function () {
        Route::redirect('/tracks_create', '/tracks/create', 301);
        Route::get('/manage', [TrackManagerController::class, 'index'])->name('manage');
        Route::get('/create', [TrackManagerController::class, 'create'])->name('create');
        Route::post('/', [TrackManagerController::class, 'store'])->name('store');
        Route::get('/{track:slug}/edit', [TrackManagerController::class, 'edit'])->name('edit');
        Route::put('/{track:slug}', [TrackManagerController::class, 'update'])->name('update');
        Route::delete('/{track:slug}', [TrackManagerController::class, 'destroy'])->name('destroy');
        Route::patch('/{track:slug}/publish', [TrackManagerController::class, 'publish'])->name('publish');
    });

    // Bulk Import — Admin only
    Route::middleware('role:admin')->group(function () {
        Route::get('tracks-bulk-import', [TrackController::class, 'bulkImport'])->name('tracks.bulk.import');
        Route::post('tracks-bulk-import', [TrackController::class, 'bulkImportStore'])->name('tracks.bulk.import.store');
    });

    // ====================================================
    // SOUND EFFECTS — Public routes
    // ====================================================
    Route::prefix('sound-effects')->name('sound_effects.')->group(function () {
        Route::get('/browse', [SoundEffectController::class, 'browse'])->name('browse');
        Route::get('/list', [SoundEffectController::class, 'list'])->name('list');
        Route::get('/', [SoundEffectController::class, 'index'])->name('index');
        Route::get('/{sound_effect:slug}', [SoundEffectController::class, 'show'])->name('show');
    });

    // SOUND EFFECTS — Author/Admin only
    Route::middleware('role:author,admin')->group(function () {
        Route::get('/sound-effects/manage', [SFXManagerController::class, 'index'])->name('sound_effects.manage');
        Route::prefix('sound-effects')->name('sound_effects.')->group(function () {
            Route::get('/create', [SFXManagerController::class, 'create'])->name('create');
            Route::post('/', [SFXManagerController::class, 'store'])->name('store');
            Route::get('/{sound_effect:slug}/edit', [SFXManagerController::class, 'edit'])->name('edit');
            Route::put('/{sound_effect:slug}', [SFXManagerController::class, 'update'])->name('update');
            Route::delete('/{sound_effect:slug}', [SFXManagerController::class, 'destroy'])->name('destroy');
        });
    });

    // SFX shortcuts
    foreach (['soundscoring', 'ambience', 'soundscape', 'foley'] as $cat) {
        Route::get("/$cat", fn() => redirect()->route('sound_effects.browse', ['category' => $cat]))->name($cat);
    }
});


/*
|--------------------------------------------------------------------------
| ADMIN ONLY ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('author', AuthorController::class);

    Route::resource('genres', GenreController::class);
    Route::resource('sound_categories', SoundCategoryController::class);
    Route::resource('sound_tags', SoundTagController::class);
    Route::resource('sound_licenses', SoundLicenseController::class);

    Route::resource('sound_subcategories', SoundSubcategoryController::class);
    Route::get('sound_subcategories/by-category/{category}', [SoundSubcategoryController::class, 'byCategory'])
        ->name('sound_subcategories.byCategory');

    Route::resource('faqs', FaqController::class);
    Route::patch('faqs/{faq}/toggle', [FaqController::class, 'toggle'])->name('faqs.toggle');
    Route::patch('faqs/{faq}/reorder', [FaqController::class, 'reorder'])->name('faqs.reorder');
    Route::resource('faq-categories', FaqCategoryController::class)->except(['show']);

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/moderation', [ContentModerationController::class, 'index'])->name('moderation.index');
        Route::post('/moderation/{type}/{id}/approve', [ContentModerationController::class, 'approve'])->name('moderation.approve');
        Route::post('/moderation/{type}/{id}/reject', [ContentModerationController::class, 'reject'])->name('moderation.reject');

        Route::get('/revenue', [RevenueController::class, 'index'])->name('revenue.index');
        Route::resource('plans', SubscriptionPlanController::class);
    });
});

// Fallback 404
Route::fallback(fn() => response()->view('errors.404', [], 404));

/*
|--------------------------------------------------------------------------
| EMAIL VERIFICATION ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', fn() => view('auth.verify-email'))->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', function (\Illuminate\Foundation\Auth\EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/discover')->with('success', 'Email berhasil diverifikasi!');
    })->middleware('signed')->name('verification.verify');
    Route::post('/email/resend', function (\Illuminate\Http\Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('status', 'Link verifikasi telah dikirim ulang.');
    })->middleware('throttle:6,1')->name('verification.send');
});
