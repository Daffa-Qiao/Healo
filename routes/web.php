<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HealthyMenuController as AdminHealthyMenuController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BmiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodAnalysisController;
use App\Http\Controllers\HealthJournalController;
use App\Http\Controllers\HealthJournalEntryController;
use App\Http\Controllers\HealthProfileController;
use App\Http\Controllers\HealthyMenuController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\MealItemController;
use App\Http\Controllers\NutritionDashboardController;
use App\Http\Controllers\NutritionProfileController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::patch('/locale', [LocaleController::class, 'update'])->name('locale.update');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/health-profile', [HealthProfileController::class, 'edit'])->name('health-profile.edit');
    Route::put('/health-profile', [HealthProfileController::class, 'update'])->name('health-profile.update');

    Route::get('/bmi', [BmiController::class, 'index'])->name('bmi.index');
    Route::post('/bmi', [BmiController::class, 'store'])->name('bmi.store');
    Route::delete('/bmi/{bmiRecord}', [BmiController::class, 'destroy'])->name('bmi.destroy');

    Route::resource('health-journals', HealthJournalController::class);
    Route::post('/health-journals/{healthJournal}/entries', [HealthJournalEntryController::class, 'store'])->name('health-journal-entries.store');
    Route::put('/health-journal-entries/{healthJournalEntry}', [HealthJournalEntryController::class, 'update'])->name('health-journal-entries.update');
    Route::delete('/health-journal-entries/{healthJournalEntry}', [HealthJournalEntryController::class, 'destroy'])->name('health-journal-entries.destroy');

    Route::get('/nutrition', NutritionDashboardController::class)->name('nutrition.index');
    Route::get('/nutrition/profile', [NutritionProfileController::class, 'edit'])->name('nutrition.profile.edit');
    Route::put('/nutrition/profile', [NutritionProfileController::class, 'update'])->name('nutrition.profile.update');
    Route::resource('meals', MealController::class);
    Route::post('/meals/{meal}/items', [MealItemController::class, 'store'])->name('meal-items.store');
    Route::put('/meal-items/{mealItem}', [MealItemController::class, 'update'])->name('meal-items.update');
    Route::delete('/meal-items/{mealItem}', [MealItemController::class, 'destroy'])->name('meal-items.destroy');

    Route::get('/food-analysis', [FoodAnalysisController::class, 'create'])->name('food-analysis.create');
    Route::post('/food-analysis', [FoodAnalysisController::class, 'store'])->middleware('throttle:food-analysis')->name('food-analysis.store');
    Route::get('/food-analysis/{foodAnalysis}', [FoodAnalysisController::class, 'show'])->name('food-analysis.show');
    Route::get('/food-analysis/{foodAnalysis}/image', [FoodAnalysisController::class, 'image'])->name('food-analysis.image');
    Route::post('/food-analysis/{foodAnalysis}/confirm', [FoodAnalysisController::class, 'confirm'])->name('food-analysis.confirm');
    Route::delete('/food-analysis/{foodAnalysis}', [FoodAnalysisController::class, 'destroy'])->name('food-analysis.destroy');

    Route::get('/healthy-menus', [HealthyMenuController::class, 'index'])->name('healthy-menus.index');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::resource('menus', AdminHealthyMenuController::class)->except('show');
    Route::patch('/menus/{menu}/status', [AdminHealthyMenuController::class, 'toggleStatus'])->name('menus.status');
    Route::resource('users', AdminUserController::class)->except('show');
});

require __DIR__.'/auth.php';
