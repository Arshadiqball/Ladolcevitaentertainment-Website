<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\UserAccountController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\CalendarController;
use App\Http\Controllers\Auth\MemberAuthController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Venues
Route::prefix('venues')->name('venues.')->group(function () {
    Route::get('/', [VenueController::class, 'index'])->name('index');
    Route::get('/location/{location}', [VenueController::class, 'byLocation'])->name('location');
    Route::get('/{venue:slug}', [VenueController::class, 'show'])->name('show');
});

// Events
// Route::prefix('events')->name('events.')->group(function () {
// Route::get('/', [EventController::class, 'index'])->name('index');
// Route::get('/category/{category}', [EventController::class, 'byCategory'])->name('category');
// Route::get('/{event:slug}', [EventController::class, 'show'])->name('show');
// });

// Blog
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/{post:slug}', [BlogController::class, 'show'])->name('show');
});

// Newsletter
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Contact Routes
Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');
Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');


// Static Pages
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/faq', 'pages.faq')->name('faq');
Route::view('/how-it-works', 'pages.how-it-works')->name('how-it-works');
Route::get('/terms', function () {
    return view('pages.terms');
})->name('terms');

Route::get('/privacy', function () {
    return view('pages.privacy');
})->name('privacy');

// ========================================
// GUEST ROUTES (Authentication)
// ========================================

// Public Event Routes
Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/search', [EventController::class, 'search'])->name('search');
    Route::get('/category/{categorySlug}', [EventController::class, 'byCategory'])->name('category');
    Route::get('/upcoming', [EventController::class, 'upcoming'])->name('upcoming');
    Route::get('/featured', [EventController::class, 'featured'])->name('featured');
});

// Event details (can be slug or ID)
Route::get('/event-details/{identifier}', [EventController::class, 'show'])->name('event.details');

// Also add this alias for 'events.show' to avoid breaking existing links
Route::get('/events/{identifier}', [EventController::class, 'show'])->name('events.show');

// Protected Event Routes
Route::middleware(['node.auth'])->group(function () {
    Route::post('/events/{id}/apply', [EventController::class, 'apply'])->name('events.apply');
    Route::post('/events/{id}/apply-with-guests', [EventController::class, 'applyWithGuests'])->name('events.apply-with-guests');
    Route::post('/events/{id}/unregister', [EventController::class, 'unregister'])->name('events.unregister');
});


Route::middleware(['node.auth'])->prefix('events')->name('events.')->group(function () {
    //Events
    Route::post('/events/{id}/apply', [EventController::class, 'apply'])->name('apply');
});

// Member Authentication
Route::prefix('member')->name('member.')->group(function () {

    // Show Login and Registration Forms
    Route::get('/login', [MemberAuthController::class, 'showLoginForm'])->name('login');
    //Route::get('/register', [MemberAuthController::class, 'showRegistrationForm'])->name('register');
    // Registration Routes (Multi-Step)
    Route::prefix('register')->name('register.')->group(function () {
        Route::get('/authentication', [RegisterController::class, 'showAuthenticationForm'])->name('authentication');
        Route::post('/send-otp', [RegisterController::class, 'sendOtp'])->name('send-otp');
        Route::get('/verify-otp', [RegisterController::class, 'showOtpForm'])->name('verify-otp');
        Route::post('/verify-otp', [RegisterController::class, 'verifyOtp'])->name('verify-otp.submit');
        Route::post('/resend-otp', [RegisterController::class, 'resendOtp'])->name('resend-otp');
        Route::get('/details', [RegisterController::class, 'showDetailsForm'])->name('details');
        Route::post('/complete', [RegisterController::class, 'completeRegistration'])->name('complete');
        Route::get('/sub-occupations/{mainOccupationId}', [RegisterController::class, 'getSubOccupations'])->name('sub-occupations');
        Route::get('/success', [RegisterController::class, 'showSuccessPage'])->name('success');
    });
    // Handle Authentication
    Route::post('/login', [MemberAuthController::class, 'login'])->name('login.submit');
    // Route::post('/register', [MemberAuthController::class, 'register'])->name('register.submit');
    Route::post('/logout', [MemberAuthController::class, 'logout'])->name('logout');
});





// User Account Routes (Protected)
Route::middleware(['node.auth'])->prefix('user')->name('user.')->group(function () {
    // Dashboard
    Route::get('/account', [UserAccountController::class, 'index'])->name('account');

    // Profile Management
    Route::get('/profile', [UserAccountController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserAccountController::class, 'updateProfile'])->name('profile.update');

    // Password Management
    Route::get('/change-password', [UserAccountController::class, 'changePassword'])->name('change-password');
    Route::put('/password/update', [UserAccountController::class, 'updatePassword'])->name('password.update');

    // Notifications
    Route::get('/notifications', [UserAccountController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{id}/mark-read', [UserAccountController::class, 'markNotificationRead'])->name('notifications.mark-read');


    // Calendar Routes
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
    Route::post('/calendar/events', [CalendarController::class, 'fetchEvents'])->name('calendar.events');
    // Route::get('/calendar', [UserAccountController::class, 'calendar'])->name('calendar');

    //Bookings
    Route::get('/bookings', [UserAccountController::class, 'bookings'])->name('bookings');
});

// Static Pages
Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy-policy');

Route::get('/terms-conditions', function () {
    return view('pages.terms-conditions');
})->name('terms-conditions');

// Bookings (Future Implementation)

// Route::get('/bookings', [UserAccountController::class, 'bookings'])->name('bookings');
// Route::get('/bookings/{booking}', [UserAccountController::class, 'bookingDetails'])->name('bookings.show');
// Route::put('/bookings/{booking}/cancel', [UserAccountController::class, 'cancelBooking'])->name('bookings.cancel');
Route::post('/bookings/{event_id?}', [UserAccountController::class, 'createBooking'])->name('booking.create');
Route::post('/bookings', [UserAccountController::class, 'storeBooking'])->name('booking.store');

// Favorites (Future Implementation)
// Route::get('/favorites', [UserAccountController::class, 'favorites'])->name('favorites');
// Route::post('/favorites/{type}/{id}', [UserAccountController::class, 'toggleFavorite'])->name('favorites.toggle');

// Booking Routes (Future Implementation)
// Route::post('/events/{event}/book', [BookingController::class, 'store'])->name('bookings.store');
// Route::put('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');


// ========================================
// MEMBER TYPE SPECIFIC ROUTES (Future Implementation)
// ========================================

// Performer Routes (Singers, Dancers)
// Route::middleware(['auth', 'member.type:singer,dancer'])->prefix('performer')->name('performer.')->group(function () {
//     Route::get('/dashboard', [PerformerController::class, 'dashboard'])->name('dashboard');
//     Route::get('/gigs', [PerformerController::class, 'gigs'])->name('gigs');
//     Route::get('/earnings', [PerformerController::class, 'earnings'])->name('earnings');
// });

// Influencer Routes
// Route::middleware(['auth', 'member.type:influencer'])->prefix('influencer')->name('influencer.')->group(function () {
//     Route::get('/dashboard', [InfluencerController::class, 'dashboard'])->name('dashboard');
//     Route::get('/collaborations', [InfluencerController::class, 'collaborations'])->name('collaborations');
//     Route::get('/analytics', [InfluencerController::class, 'analytics'])->name('analytics');
// });

// ========================================
// ADMIN ROUTES (Future Implementation)
// ========================================

// Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
//     Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
//
//     // Venues Management
//     Route::resource('venues', Admin\VenueController::class);
//
//     // Events Management
//     Route::resource('events', Admin\EventController::class);
//
//     // Users Management
//     Route::resource('users', Admin\UserController::class);
//
//     // Content Management
//     Route::resource('posts', Admin\PostController::class);
//     Route::resource('banners', Admin\BannerController::class);
//
//     // Settings
//     Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
//     Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
// });

// ========================================
// FALLBACK ROUTE (404)
// ========================================

// Route::fallback(function () {
//     return view('errors.404');
// });

// use App\Livewire\Settings\Appearance;
// use App\Livewire\Settings\Password;
// use App\Livewire\Settings\Profile;
// use App\Livewire\Settings\TwoFactor;
// use Illuminate\Support\Facades\Route;
// use Laravel\Fortify\Features;

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

// Route::middleware(['auth'])->group(function () {
//     Route::redirect('settings', 'settings/profile');

//     Route::get('settings/profile', Profile::class)->name('settings.profile');
//     Route::get('settings/password', Password::class)->name('settings.password');
//     Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

//     Route::get('settings/two-factor', TwoFactor::class)
//         ->middleware(
//             when(
//                 Features::canManageTwoFactorAuthentication()
//                     && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
//                 ['password.confirm'],
//                 [],
//             ),
//         )
//         ->name('two-factor.show');
// });

// require __DIR__.'/auth.php';


Route::get('/api/sub-occupations/{mainOccupationId}', [UserAccountController::class, 'getSubOccupations'])->name('api.sub-occupations');
