<?php

declare(strict_types=1);

use App\Http\Controllers\AssignmentReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/assignments/{assignment}/reviews', [AssignmentReviewController::class, 'store'])
        ->name('assignments.reviews.store');
});
