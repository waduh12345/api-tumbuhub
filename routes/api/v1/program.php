<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'program',
    'as' => 'program.',
    'middleware' => ['auth:api'],
], function () {
    // Categories Routes
    Route::get('/categories', [\App\Http\Controllers\Api\V1\Program\ProgramCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramCategoryController::class, 'show'])->name('categories.show');
    Route::post('/categories', [\App\Http\Controllers\Api\V1\Program\ProgramCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramCategoryController::class, 'destroy'])->name('categories.destroy');

    // Programs Routes
    Route::get('/programs', [\App\Http\Controllers\Api\V1\Program\ProgramController::class, 'index'])->name('programs.index');
    Route::get('/programs/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramController::class, 'show'])->name('programs.show');
    Route::post('/programs', [\App\Http\Controllers\Api\V1\Program\ProgramController::class, 'store'])->name('programs.store');
    Route::put('/programs/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramController::class, 'update'])->name('programs.update');
    Route::delete('/programs/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramController::class, 'destroy'])->name('programs.destroy');
    Route::post('/programs/share/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramController::class, 'share'])->name('programs.share');

    // Sales Routes
    Route::post('/sales/export', [\App\Http\Controllers\Api\V1\Program\Excel\ProgramSalesExportImportController::class, 'export'])->name('sales.export');
    Route::post('/sales/import', [\App\Http\Controllers\Api\V1\Program\Excel\ProgramSalesExportImportController::class, 'import'])->name('sales.import');
    Route::get('/sales', [\App\Http\Controllers\Api\V1\Program\ProgramSalesController::class, 'index'])->name('sales.index');
    Route::get('/sales/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramSalesController::class, 'show'])->name('sales.show');
    Route::post('/sales', [\App\Http\Controllers\Api\V1\Program\ProgramSalesController::class, 'store'])->name('sales.store');
    Route::put('/sales/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramSalesController::class, 'update'])->name('sales.update');
    Route::delete('/sales/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramSalesController::class, 'destroy'])->name('sales.destroy');

    // Registrations Routes
    Route::post('/registrations/export', [\App\Http\Controllers\Api\V1\Program\Excel\ProgramRegistrationExportImportController::class, 'export'])->name('registrations.export');
    Route::get('/registrations', [\App\Http\Controllers\Api\V1\Program\ProgramRegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramRegistrationController::class, 'show'])->name('registrations.show');
    Route::post('/registrations', [\App\Http\Controllers\Api\V1\Program\ProgramRegistrationController::class, 'store'])->name('registrations.store');
    Route::put('/registrations/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramRegistrationController::class, 'update'])->name('registrations.update');
    Route::delete('/registrations/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramRegistrationController::class, 'destroy'])->name('registrations.destroy');

    // Program Top
    Route::get('/top-programs', [\App\Http\Controllers\Api\V1\Program\ProgramTopController::class, 'index'])->name('top-programs.index');
    Route::get('/top-programs/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramTopController::class, 'show'])->name('top-programs.show');
    Route::post('/top-programs', [\App\Http\Controllers\Api\V1\Program\ProgramTopController::class, 'store'])->name('top-programs.store');
    Route::put('/top-programs/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramTopController::class, 'update'])->name('top-programs.update');
    Route::delete('/top-programs/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramTopController::class, 'destroy'])->name('top-programs.destroy');

    // Program Sales Top
    Route::get('/top-sales', [\App\Http\Controllers\Api\V1\Program\ProgramSalesTopController::class, 'index'])->name('top-sales.index');
    Route::get('/top-sales/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramSalesTopController::class, 'show'])->name('top-sales.show');
    Route::post('/top-sales', [\App\Http\Controllers\Api\V1\Program\ProgramSalesTopController::class, 'store'])->name('top-sales.store');
    Route::put('/top-sales/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramSalesTopController::class, 'update'])->name('top-sales.update');
    Route::delete('/top-sales/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramSalesTopController::class, 'destroy'])->name('top-sales.destroy');

    // Shares Routes
    Route::get('/shares', [\App\Http\Controllers\Api\V1\Program\ProgramShareController::class, 'index'])->name('shares.index');

    // Program Learning Categories
    Route::get('/learning-categories', [\App\Http\Controllers\Api\V1\Program\ProgramLearningCategoryController::class, 'index'])->name('learning-categories.index');
    Route::get('/learning-categories/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningCategoryController::class, 'show'])->name('learning-categories.show');
    Route::post('/learning-categories', [\App\Http\Controllers\Api\V1\Program\ProgramLearningCategoryController::class, 'store'])->name('learning-categories.store');
    Route::put('/learning-categories/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningCategoryController::class, 'update'])->name('learning-categories.update');
    Route::delete('/learning-categories/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningCategoryController::class, 'destroy'])->name('learning-categories.destroy');

    // Program Learnings
    Route::get('/learnings', [\App\Http\Controllers\Api\V1\Program\ProgramLearningController::class, 'index'])->name('learnings.index');
    Route::get('/learnings/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningController::class, 'show'])->name('learnings.show');
    Route::post('/learnings', [\App\Http\Controllers\Api\V1\Program\ProgramLearningController::class, 'store'])->name('learnings.store');
    Route::put('/learnings/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningController::class, 'update'])->name('learnings.update');
    Route::delete('/learnings/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningController::class, 'destroy'])->name('learnings.destroy');

    // Program Learning Quizzes
    Route::get('/learning-quizzes', [\App\Http\Controllers\Api\V1\Program\ProgramLearningQuizController::class, 'index'])->name('learning-quizzes.index');
    Route::get('/learning-quizzes/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningQuizController::class, 'show'])->name('learning-quizzes.show');
    Route::post('/learning-quizzes', [\App\Http\Controllers\Api\V1\Program\ProgramLearningQuizController::class, 'store'])->name('learning-quizzes.store');
    Route::put('/learning-quizzes/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningQuizController::class, 'update'])->name('learning-quizzes.update');
    Route::delete('/learning-quizzes/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningQuizController::class, 'destroy'])->name('learning-quizzes.destroy');

    // Program Learning Sales (progress: mulai baca – started_at, completed_at)
    Route::get('/learning-sales', [\App\Http\Controllers\Api\V1\Program\ProgramLearningSaleController::class, 'index'])->name('learning-sales.index');
    Route::get('/learning-sales/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningSaleController::class, 'show'])->name('learning-sales.show');
    Route::post('/learning-sales', [\App\Http\Controllers\Api\V1\Program\ProgramLearningSaleController::class, 'store'])->name('learning-sales.store');
    Route::put('/learning-sales/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningSaleController::class, 'update'])->name('learning-sales.update');
    Route::delete('/learning-sales/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningSaleController::class, 'destroy'])->name('learning-sales.destroy');

    // Program Learning Quiz Sales (isi quiz – score, passed, completed_at)
    Route::get('/learning-quiz-sales', [\App\Http\Controllers\Api\V1\Program\ProgramLearningQuizSaleController::class, 'index'])->name('learning-quiz-sales.index');
    Route::get('/learning-quiz-sales/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningQuizSaleController::class, 'show'])->name('learning-quiz-sales.show');
    Route::post('/learning-quiz-sales', [\App\Http\Controllers\Api\V1\Program\ProgramLearningQuizSaleController::class, 'store'])->name('learning-quiz-sales.store');
    Route::put('/learning-quiz-sales/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningQuizSaleController::class, 'update'])->name('learning-quiz-sales.update');
    Route::delete('/learning-quiz-sales/{model}', [\App\Http\Controllers\Api\V1\Program\ProgramLearningQuizSaleController::class, 'destroy'])->name('learning-quiz-sales.destroy');
});
