<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BmiRecordController;
use App\Http\Controllers\Api\V1\FoodAnalysisController;
use App\Http\Controllers\Api\V1\HealthJournalController;
use App\Http\Controllers\Api\V1\HealthJournalEntryController;
use App\Http\Controllers\Api\V1\HealthProfileController;
use App\Http\Controllers\Api\V1\HealthyMenuController;
use App\Http\Controllers\Api\V1\MealController;
use App\Http\Controllers\Api\V1\MealItemController;
use App\Http\Controllers\Api\V1\NutritionProfileController;
use App\Http\Controllers\Api\V1\NutritionSummaryController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::prefix('auth')->middleware('throttle:10,1')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
        Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
    });

    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
        Route::delete('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::get('/profile', fn (Request $request) => new UserResource($request->user()))->name('profile.show');

        Route::get('/health-profile', [HealthProfileController::class, 'show'])->name('health-profile.show');
        Route::put('/health-profile', [HealthProfileController::class, 'update'])->name('health-profile.update');

        Route::apiResource('bmi-records', BmiRecordController::class)->only(['index', 'store', 'show', 'destroy']);
        Route::apiResource('health-journals', HealthJournalController::class);
        Route::post('/health-journals/{healthJournal}/entries', [HealthJournalEntryController::class, 'store'])->name('health-journal-entries.store');
        Route::put('/health-journal-entries/{healthJournalEntry}', [HealthJournalEntryController::class, 'update'])->name('health-journal-entries.update');
        Route::delete('/health-journal-entries/{healthJournalEntry}', [HealthJournalEntryController::class, 'destroy'])->name('health-journal-entries.destroy');

        Route::get('/nutrition/profile', [NutritionProfileController::class, 'show'])->name('nutrition.profile.show');
        Route::put('/nutrition/profile', [NutritionProfileController::class, 'update'])->name('nutrition.profile.update');
        Route::get('/nutrition/today', [NutritionSummaryController::class, 'today'])->name('nutrition.today');
        Route::get('/nutrition/summary', [NutritionSummaryController::class, 'weekly'])->name('nutrition.summary');
        Route::apiResource('meals', MealController::class);
        Route::post('/meals/{meal}/items', [MealItemController::class, 'store'])->name('meal-items.store');
        Route::put('/meal-items/{mealItem}', [MealItemController::class, 'update'])->name('meal-items.update');
        Route::delete('/meal-items/{mealItem}', [MealItemController::class, 'destroy'])->name('meal-items.destroy');
        Route::post('/nutrition/food-analysis', [FoodAnalysisController::class, 'store'])->middleware('throttle:food-analysis')->name('nutrition.food-analysis.store');
        Route::get('/nutrition/food-analysis/{foodAnalysis}', [FoodAnalysisController::class, 'show'])->name('nutrition.food-analysis.show');
        Route::post('/nutrition/food-analysis/{foodAnalysis}/confirm', [FoodAnalysisController::class, 'confirm'])->name('nutrition.food-analysis.confirm');
        Route::delete('/nutrition/food-analysis/{foodAnalysis}', [FoodAnalysisController::class, 'destroy'])->name('nutrition.food-analysis.destroy');
        Route::get('/nutrition/menus', [HealthyMenuController::class, 'index'])->name('nutrition.menus.index');

    });
});
