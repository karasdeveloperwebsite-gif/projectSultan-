<?php

use App\Http\Controllers\LocaleController;
use App\Livewire\Admin\Analytics\AnalyticsDashboard;
use App\Livewire\Admin\Auth\Login;
use App\Livewire\Admin\Categories\CategoryCreate;
use App\Livewire\Admin\Categories\CategoryEdit;
use App\Livewire\Admin\Categories\CategoryIndex;
use App\Livewire\Admin\Collections\CollectionCreate;
use App\Livewire\Admin\Collections\CollectionEdit;
use App\Livewire\Admin\Collections\CollectionIndex;
use App\Livewire\Admin\Dashboard\Overview;
use App\Livewire\Admin\Gallery\GalleryCreate;
use App\Livewire\Admin\Gallery\GalleryEdit;
use App\Livewire\Admin\Gallery\GalleryIndex;
use App\Livewire\Admin\Inquiries\ContactMessageIndex;
use App\Livewire\Admin\Pages\PageCreate;
use App\Livewire\Admin\Pages\PageEdit;
use App\Livewire\Admin\Pages\PageIndex;
use App\Livewire\Admin\Products\ProductCreate;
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

// Root route: Redirect guests to login, authenticated admin to dashboard
Route::get('/', function () {
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
})->name('home');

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
