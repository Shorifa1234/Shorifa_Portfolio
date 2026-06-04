<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AdminController;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::post('/contact', [PortfolioController::class, 'contact'])->name('contact');

// Admin Auth
Route::get('/admin/login',  [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout',[AdminController::class, 'logout'])->name('admin.logout');

// Admin panel — protected
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    // Dashboard / Contacts
    Route::get('/',                                    [AdminController::class, 'index'])->name('index');
    Route::get('/contacts/{contact}',                  [AdminController::class, 'show'])->name('show');
    Route::patch('/contacts/{contact}/status',         [AdminController::class, 'updateStatus'])->name('status');
    Route::delete('/contacts/{contact}',               [AdminController::class, 'destroy'])->name('destroy');

    // Services
    Route::get('/services',                            [AdminController::class, 'services'])->name('services');
    Route::get('/services/create',                     [AdminController::class, 'serviceCreate'])->name('services.create');
    Route::post('/services',                           [AdminController::class, 'serviceStore'])->name('services.store');
    Route::get('/services/{service}/edit',             [AdminController::class, 'serviceEdit'])->name('services.edit');
    Route::patch('/services/{service}',                [AdminController::class, 'serviceUpdate'])->name('services.update');
    Route::delete('/services/{service}',               [AdminController::class, 'serviceDestroy'])->name('services.destroy');

    // Projects
    Route::get('/projects',                            [AdminController::class, 'projects'])->name('projects');
    Route::get('/projects/create',                     [AdminController::class, 'projectCreate'])->name('projects.create');
    Route::post('/projects',                           [AdminController::class, 'projectStore'])->name('projects.store');
    Route::get('/projects/{project}/edit',             [AdminController::class, 'projectEdit'])->name('projects.edit');
    Route::patch('/projects/{project}',                [AdminController::class, 'projectUpdate'])->name('projects.update');
    Route::delete('/projects/{project}',               [AdminController::class, 'projectDestroy'])->name('projects.destroy');

    // Skills
    Route::get('/skills',                              [AdminController::class, 'skills'])->name('skills');
    Route::post('/skills',                             [AdminController::class, 'skillStore'])->name('skills.store');
    Route::delete('/skills/{skill}',                   [AdminController::class, 'skillDestroy'])->name('skills.destroy');
});
