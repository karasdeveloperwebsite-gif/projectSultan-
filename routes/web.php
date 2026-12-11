<?php

use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\LocaleController;
use App\Livewire\Admin\Analytics\AnalyticsDashboard;
use App\Livewire\Admin\Auth\Login;
use App\Livewire\Admin\Categories\CategoryCreate;
use App\Livewire\Admin\Categories\CategoryEdit;
use App\Livewire\Admin\Categories\CategoryIndex;
use App\Livewire\Admin\Collections\CollectionCreate;
use App\Livewire\Admin\Collections\CollectionEdit;
use App\Livewire\Admin\Collections\CollectionIndex;
use App\Livewire\Admin\CustomerReviews\CustomerReviewCreate;
use App\Livewire\Admin\CustomerReviews\CustomerReviewEdit;
use App\Livewire\Admin\CustomerReviews\CustomerReviewIndex;
use App\Livewire\Admin\Dashboard\Overview;
use App\Livewire\Admin\Gallery\GalleryCreate;
use App\Livewire\Admin\Gallery\GalleryEdit;
use App\Livewire\Admin\Gallery\GalleryIndex;
use App\Livewire\Admin\Inquiries\ContactMessageIndex;
use App\Livewire\Admin\Pages\PageCreate;
use App\Livewire\Admin\Pages\PageEdit;
use App\Livewire\Admin\Pages\PageIndex;
use App\Livewire\Admin\Products\ProductCreate;
use App\Livewire\Admin\Products\ProductColorIndex;
use App\Livewire\Admin\Products\ProductEdit;
use App\Livewire\Admin\Products\ProductIndex;
use App\Livewire\Admin\Profile\ProfileManager;
use App\Livewire\Admin\Sections\HomeSectionIndex;
use App\Livewire\Admin\Settings\SettingsManager;
use App\Livewire\Admin\Sliders\SliderCreate;
use App\Livewire\Admin\Sliders\SliderEdit;
use App\Livewire\Admin\Sliders\SliderIndex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Root route: Redirect guests to localized homepage (/ar), authenticated admin to dashboard
Route::get('/', function () {
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    $locale = session('locale', app(\App\Services\LocalizationService::class)->getDefaultLocale());
    if (! in_array($locale, ['ar', 'en'], true)) {
        $locale = 'ar';
    }
    return redirect()->to('/' . $locale, 302);
})->name('root');

// Localized Public Frontend Routes
Route::prefix('{locale}')
    ->where(['locale' => 'ar|en'])
    ->name('frontend.')
    ->group(function () {
        Route::get('/', [FrontendController::class, 'home'])->name('home');
        Route::get('/about', [FrontendController::class, 'about'])->name('about');
        Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
        Route::get('/products', [FrontendController::class, 'products'])->name('products.index');
        Route::get('/products/{slug}', [FrontendController::class, 'showProduct'])->name('products.show');
        Route::get('/categories', [FrontendController::class, 'categories'])->name('categories.index');
        Route::get('/categories/{slug}', [FrontendController::class, 'showCategory'])->name('categories.show');
        Route::get('/collections', [FrontendController::class, 'collections'])->name('collections.index');
        Route::get('/collections/{slug}', [FrontendController::class, 'showCollection'])->name('collections.show');
        Route::get('/pages/{slug}', [FrontendController::class, 'showPage'])->name('pages.show');
        Route::get('/gallery', [FrontendController::class, 'gallery'])->name('gallery.index');
    });

// Public Digital Showroom Route
Route::get('/showroom', function () {
    return view('welcome', [
        'sliders' => \App\Models\Slider::forTargetPage(\App\Models\Slider::PAGE_HOME)->current()->ordered()->with(['primaryImage', 'media'])->get(),
        'categories' => \App\Models\Category::with('media')->take(6)->get(),
        'collections' => \App\Models\Collection::with('media')->take(4)->get(),
        'products' => \App\Models\Product::published()->featured()->with(['category', 'media'])->take(8)->get(),
        'gallery' => \App\Models\GalleryItem::with('media')->take(6)->get(),
        'sections' => \App\Models\HomeSection::active()->ordered()->get(),
    ]);
})->name('showroom');

// Locale Switch Route
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// Admin Authentication Routes
Route::get('/admin/login', Login::class)
    ->middleware('guest')
    ->name('login');

Route::get('/login', function () {
    return redirect()->route('login');
});

Route::post('/admin/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->middleware('auth')->name('admin.logout');

// Protected Admin Dashboard Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Overview::class)->name('dashboard');

    // Categories
    Route::get('/categories', CategoryIndex::class)->name('categories');
    Route::get('/categories/create', CategoryCreate::class)->name('categories.create');
    Route::get('/categories/{category}/edit', CategoryEdit::class)->name('categories.edit');

    // Products
    Route::get('/products', ProductIndex::class)->name('products');
    Route::get('/products/colors', ProductColorIndex::class)->name('product-colors');
    Route::get('/products/create', ProductCreate::class)->name('products.create');
    Route::get('/products/{product}/edit', ProductEdit::class)->name('products.edit');

    // Collections
    Route::get('/collections', CollectionIndex::class)->name('collections');
    Route::get('/collections/create', CollectionCreate::class)->name('collections.create');
    Route::get('/collections/{collection}/edit', CollectionEdit::class)->name('collections.edit');

    // Hero Sliders
    Route::get('/sliders', SliderIndex::class)->name('sliders');
    Route::get('/sliders/create', SliderCreate::class)->name('sliders.create');
    Route::get('/sliders/{slider}/edit', SliderEdit::class)->name('sliders.edit');

    // Gallery
    Route::get('/gallery', GalleryIndex::class)->name('gallery');
    Route::get('/gallery/create', GalleryCreate::class)->name('gallery.create');
    Route::get('/gallery/{galleryItem}/edit', GalleryEdit::class)->name('gallery.edit');

    // Customer Reviews
    Route::get('/customer-reviews', CustomerReviewIndex::class)->name('customer-reviews');
    Route::get('/customer-reviews/create', CustomerReviewCreate::class)->name('customer-reviews.create');
    Route::get('/customer-reviews/{customerReview}/edit', CustomerReviewEdit::class)->name('customer-reviews.edit');

    // Pages
    Route::get('/pages', PageIndex::class)->name('pages');
    Route::get('/pages/create', PageCreate::class)->name('pages.create');
    Route::get('/pages/{page}/edit', PageEdit::class)->name('pages.edit');

    // Inquiries, Settings, Sections
    Route::get('/inquiries', ContactMessageIndex::class)->name('inquiries');
    Route::get('/settings', SettingsManager::class)->name('settings');
    Route::get('/sections', HomeSectionIndex::class)->name('sections');

    // Profile & Analytics (Tasks 2 & 3)
    Route::get('/profile', ProfileManager::class)->name('profile');
    Route::get('/analytics', AnalyticsDashboard::class)->name('analytics');
});
