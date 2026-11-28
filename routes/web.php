<?php

use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NewsController as PublicNewsController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProjectController as PublicProjectController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site routes
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('pages.home'))->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/businesses', 'pages.businesses')->name('businesses');

Route::get('/projects', [PublicProjectController::class, 'index'])->name('projects');
Route::get('/projects/{project:slug}', [PublicProjectController::class, 'show'])->name('projects.show');

Route::view('/csr', 'pages.csr')->name('csr');

Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');

Route::get('/news', [PublicNewsController::class, 'index'])->name('news');
Route::get('/news/{news:slug}', [PublicNewsController::class, 'show'])->name('news.show');

Route::get('/careers', [CareerController::class, 'index'])->name('careers');
Route::get('/careers/{job:slug}', [CareerController::class, 'show'])->name('careers.show');
Route::get('/careers/{job:slug}/apply', [CareerController::class, 'apply'])->name('careers.apply');
Route::post('/careers/{job:slug}/applications', [JobApplicationController::class, 'store'])->name('careers.applications.store');

Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

/*
|--------------------------------------------------------------------------
| Admin authentication
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [LoginController::class, 'show'])->name('login');
Route::post('/admin/login', [LoginController::class, 'login'])->name('login.store');
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('jobs', JobController::class)->except('show');
        Route::resource('projects', ProjectController::class)->except('show');
        Route::resource('news', NewsController::class)->except('show');
        Route::resource('pages', PageSectionController::class)->except('show');

        Route::get('applications', [ApplicationController::class, 'index'])->name('applications.index');
        Route::patch('applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.status');
        Route::get('applications/{application}/cv', [ApplicationController::class, 'download'])->name('applications.cv');
    });