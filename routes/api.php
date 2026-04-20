<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Project\ProjectController;
use App\Http\Controllers\Proposal\ProposalController;
use App\Http\Controllers\Freelancer\FreelancerController;
use App\Http\Controllers\Stats\StatsController;
use App\Http\Controllers\Profile\ProfileController;
/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (SANCTUM)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    /*
    |-------------------------
    | PROFILE
    |-------------------------
    */
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    /*
    |-------------------------
    | PROJECTS
    |-------------------------
    */

    // list open projects
    Route::get('/projects', [ProjectController::class, 'index']);

    // project details
    Route::get('/projects/{project}', [ProjectController::class, 'show']);

    // create project (client only via FormRequest authorize)
    Route::post('/projects', [ProjectController::class, 'store']);

    /*
    |-------------------------
    | PROPOSALS
    |-------------------------
    */

    // create proposal (freelancer only)
    Route::post('/proposals', [ProposalController::class, 'store']);

    // view proposal
    Route::get('/proposals/{proposal}', [ProposalController::class, 'show']);

    /*
    |-------------------------
    | FREELANCERS
    |-------------------------
    */

    // list freelancers (verified only)
    Route::get('/freelancers', [FreelancerController::class, 'index']);

    // freelancer details
    Route::get('/freelancers/{id}', [FreelancerController::class, 'show']);

    /*
    |-------------------------
    | STATS (ADMIN / OWNER)
    |-------------------------
    */

    Route::get('/stats', [StatsController::class, 'index']);

    /*
    |-------------------------
    | LOGOUT
    |-------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout']);
});