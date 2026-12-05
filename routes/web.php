<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DiscoverController;
use App\Http\Controllers\CaseDetailController;
use App\Http\Controllers\Member\CaseSubmissionController;
use App\Http\Controllers\Admin\ContributionReviewController;
use App\Http\Controllers\Member\TheorySubmissionController;
use App\Http\Controllers\TheoryController;
use App\Http\Controllers\Member\TheoryInteractionController;
use App\Http\Controllers\Member\CaseDiscussionController;
use App\Http\Controllers\Member\ExplanationSubmissionController;

// Public
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/discover', [DiscoverController::class, 'index'])
    ->name('discover');

Route::get('/about', function () {
    return view('about');
        })->name('about');

Route::get('/cases/{slug}', [CaseDetailController::class, 'show'])
    ->name('cases.show');

Route::get('/theories/{theory:slug}', [TheoryController::class, 'show'])
    ->name('theories.show');

// Guest only
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});

// Authenticated users
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Member
    Route::middleware('role:MEMBER')
        ->prefix('member')
        ->name('member.')
        ->group(function () {
            Route::get('/dashboard', [MemberDashboardController::class, 'index'])
                ->name('dashboard');
            Route::get('/cases/create', [CaseSubmissionController::class, 'create'])
                ->name('cases.create');
            Route::post('/cases', [CaseSubmissionController::class, 'store'])
                ->name('cases.store');
            Route::get( '/cases/{case:slug}/theories/create', [TheorySubmissionController::class, 'create'])
                ->name('cases.theories.create');
            Route::post('/cases/{case:slug}/theories', [TheorySubmissionController::class, 'store'])
                ->name('cases.theories.store');
            Route::post('/theories/{theory:slug}/comments', [TheoryInteractionController::class, 'storeComment'])
                ->name('theories.comments.store');

            Route::put('/theories/{theory:slug}/vote', [TheoryInteractionController::class, 'vote'])
                ->name('theories.vote');
                Route::post(
                    '/cases/{case:slug}/comments',
                    [CaseDiscussionController::class, 'store']
                )->name('cases.comments.store');
            Route::get(
                '/cases/{case:slug}/explanations/create',
                [ExplanationSubmissionController::class, 'create']
            )->name('cases.explanations.create');

            Route::post(
                '/cases/{case:slug}/explanations',
                [ExplanationSubmissionController::class, 'store']
            )->name('cases.explanations.store');

            
        });
    // Admin
    Route::middleware('role:ADMIN')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');
            Route::get(
                '/contributions/{contribution}',
                [ContributionReviewController::class, 'show']
                )->name('contributions.show');

            Route::get(
                '/contributions/{contribution}/images/{image}',
                [ContributionReviewController::class, 'image']
                )->name('contributions.images.show');

            Route::post(
                '/contributions/{contribution}/approve',
                [ContributionReviewController::class, 'approve']
            )->name('contributions.approve');

            Route::post(
                '/contributions/{contribution}/reject',
                [ContributionReviewController::class, 'reject']
                )->name('contributions.reject');
                    });
        

});
