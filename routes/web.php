<?php

use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\CompanySettingController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageSeoController;
use App\Http\Controllers\Admin\PortfolioCategoryController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\PostCategoryController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/tentang-kami', [FrontendController::class, 'about'])->name('about');
Route::get('/layanan', [FrontendController::class, 'services'])->name('services.index');
Route::get('/layanan/{slug}', [FrontendController::class, 'serviceDetail'])->name('services.show');
Route::get('/portofolio', [FrontendController::class, 'portfolios'])->name('portfolios.index');
Route::get('/portofolio/{slug}', [FrontendController::class, 'portfolioDetail'])->name('portfolios.show');
Route::get('/artikel', [FrontendController::class, 'posts'])->name('posts.index');
Route::get('/artikel/{slug}', [FrontendController::class, 'postDetail'])->name('posts.show');
Route::get('/kontak', [FrontendController::class, 'contact'])->name('contact');
Route::post('/kontak', [FrontendController::class, 'sendContact'])->middleware('throttle:5,1')->name('contact.send');

Route::get('/sitemap.xml', function () {
    $services = \App\Models\Service::where('is_active', true)->get();
    $portfolios = \App\Models\Portfolio::where('is_active', true)->get();
    $posts = \App\Models\Post::where('status', 'published')->get();

    return response()
        ->view('frontend.sitemap', compact('services', 'portfolios', 'posts'))
        ->header('Content-Type', 'application/xml; charset=utf-8');
})->name('sitemap');

// Redirect rute /dashboard bawaan Breeze ke /admin/dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:super_admin,editor'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Modul CRUD Konten (Editor & Super Admin)
    Route::resource('sliders', SliderController::class)->except(['show']);
    Route::resource('services', ServiceController::class)->except(['show']);
    Route::resource('teams', TeamController::class)->except(['show']);
    Route::resource('clients', ClientController::class)->except(['show']);
    Route::resource('testimonials', TestimonialController::class)->except(['show']);

    Route::resource('portfolio-categories', PortfolioCategoryController::class)->except(['show', 'create', 'edit']);
    Route::resource('portfolios', PortfolioController::class)->except(['show']);

    Route::resource('post-categories', PostCategoryController::class)->except(['show', 'create', 'edit']);
    Route::resource('posts', PostController::class)->except(['show']);

    Route::get('messages/export', [ContactMessageController::class, 'exportCsv'])->name('messages.export');
    Route::resource('messages', ContactMessageController::class)->only(['index', 'update', 'destroy']);

    // Modul Khusus Super Admin
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/settings', [CompanySettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [CompanySettingController::class, 'update'])->name('settings.update');

        Route::get('/seo', [PageSeoController::class, 'index'])->name('seo.index');
        Route::put('/seo/{pageSeo}', [PageSeoController::class, 'update'])->name('seo.update');

        Route::resource('users', UserController::class)->except(['show']);
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';