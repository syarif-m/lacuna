
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DiscoverController;
use App\Http\Controllers\CaseDetailController;
use App\Http\Controllers\TheoryController;

use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\CaseSubmissionController;
use App\Http\Controllers\Member\TheorySubmissionController;
use App\Http\Controllers\Member\TheoryInteractionController;
use App\Http\Controllers\Member\CaseDiscussionController;
use App\Http\Controllers\Member\ExplanationSubmissionController;
use App\Http\Controllers\Member\InformationContributionController;
use App\Http\Controllers\Admin\CaseManagementController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ContributionReviewController;


// PUBLIC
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


// GUEST ONLY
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


// AUTHENTICATED USERS
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // MEMBER
    Route::middleware('role:MEMBER')
        ->prefix('member')
        ->name('member.')
        ->group(function () {

            Route::get('/dashboard', [MemberDashboardController::class, 'index'])
                ->name('dashboard');

            // Case Submission
            Route::get('/cases/create', [CaseSubmissionController::class, 'create'])
                ->name('cases.create');

            Route::post('/cases', [CaseSubmissionController::class, 'store'])
                ->name('cases.store');


            // Theory Submission
            Route::get('/cases/{case:slug}/theories/create', [TheorySubmissionController::class, 'create'])
                ->name('cases.theories.create');

            Route::post('/cases/{case:slug}/theories', [TheorySubmissionController::class, 'store'])
                ->name('cases.theories.store');


            // Theory Interaction
            Route::post('/theories/{theory:slug}/comments', [TheoryInteractionController::class, 'storeComment'])
                ->name('theories.comments.store');

            Route::put('/theories/{theory:slug}/vote', [TheoryInteractionController::class, 'vote'])
                ->name('theories.vote');


            // Case Discussion
            Route::post('/cases/{case:slug}/comments', [CaseDiscussionController::class, 'store'])
                ->name('cases.comments.store');


            // Explanation Submission
            Route::get('/cases/{case:slug}/explanations/create', [ExplanationSubmissionController::class, 'create'])
                ->name('cases.explanations.create');

            Route::post('/cases/{case:slug}/explanations', [ExplanationSubmissionController::class, 'store'])
                ->name('cases.explanations.store');


            // Information Contribution
            Route::get('/cases/{case:slug}/information/create', [InformationContributionController::class, 'create'])
                ->name('cases.information.create');

            Route::post('/cases/{case:slug}/information', [InformationContributionController::class, 'store'])
                ->name('cases.information.store');

        });


    // ADMIN
    Route::middleware('role:ADMIN')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Admin Dashboard
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');


            // Contribution Review Page
            Route::get('/contributions/{contribution}', [ContributionReviewController::class, 'show'])
                ->name('contributions.show');


            // Contribution Image Preview
            Route::get('/contributions/{contribution}/images/{image}', [ContributionReviewController::class, 'image'])
                ->name('contributions.images.show');


            // Case and Explanation Review
            Route::post('/contributions/{contribution}/approve', [ContributionReviewController::class, 'approve'])
                ->name('contributions.approve');

            Route::post('/contributions/{contribution}/reject', [ContributionReviewController::class, 'reject'])
                ->name('contributions.reject');


            // Information Contribution Review
            Route::post('/contributions/{contribution}/integrate', [ContributionReviewController::class, 'integrateInformation'])
                ->name('contributions.integrate');

            Route::post('/contributions/{contribution}/not-used', [ContributionReviewController::class, 'markInformationNotUsed'])
                ->name('contributions.not-used');
            // Published Case Management
            Route::get('/cases', [CaseManagementController::class, 'index'])
                ->name('cases.index');

            Route::get('/cases/{case}/edit', [CaseManagementController::class, 'edit'])
                ->name('cases.edit');

            Route::put('/cases/{case}', [CaseManagementController::class, 'update'])
                ->name('cases.update');

            Route::put('/cases/{case}/explanations/{explanation}', [CaseManagementController::class, 'updateExplanation'])
                ->name('cases.explanations.update');

            Route::post('/cases/{case}/archive', [CaseManagementController::class, 'archive'])
                ->name('cases.archive');

            Route::post('/cases/{case}/restore', [CaseManagementController::class, 'restore'])
                ->name('cases.restore');

        });

});
