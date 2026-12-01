<?php

namespace App\Services\Dashboard;

use App\Models\User;
use App\Services\Nutrition\NutritionSummaryService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class DashboardService
{
    public function __construct(private readonly NutritionSummaryService $nutrition) {}

    /** @return array<string, mixed> */
    public function forUser(User $user): array
    {
        $today = CarbonImmutable::today();
        $latestBmi = $user->bmiRecords()->latest('measured_at')->first();
        $weekAgoBmi = $user->bmiRecords()
            ->where('measured_at', '<=', $today->subDays(7)->endOfDay())
            ->latest('measured_at')
            ->first();
        $todayNutrition = $this->nutrition->refresh($user, $today);
        $todayMeals = $user->meals()->whereDate('meal_date', $today)->get();
        $mainMeals = $todayMeals->pluck('meal_type')
            ->map(fn ($type): string => is_string($type) ? $type : $type->value)
            ->intersect(['breakfast', 'lunch', 'dinner'])
            ->unique()
            ->count();

        return [
            'profile' => $user->healthProfile()->first(),
            'latest_bmi' => $latestBmi,
            'bmi_week_change' => $latestBmi && $weekAgoBmi
                ? round((float) $latestBmi->bmi - (float) $weekAgoBmi->bmi, 1)
                : null,
            'today_nutrition' => $todayNutrition,
            'calorie_percentage' => $todayNutrition->calorie_target > 0
                ? min(100, (int) round(((float) $todayNutrition->calories_consumed / $todayNutrition->calorie_target) * 100))
                : null,
            'main_meals_logged' => $mainMeals,
            'journal_today' => $user->healthJournals()->whereDate('journal_date', $today)->exists(),
            'trends' => collect([7, 30, 90])->mapWithKeys(fn (int $days): array => [
                $days => $this->bmiTrend($user, $today, $days),
            ])->all(),
            'weekly' => $this->weeklyComparison($user, $today),
        ];
    }

    /** @return array{labels: list<string>, values: list<float>} */
    private function bmiTrend(User $user, CarbonImmutable $today, int $days): array
    {
        $records = $user->bmiRecords()
            ->whereBetween('measured_at', [$today->subDays($days - 1)->startOfDay(), $today->endOfDay()])
            ->oldest('measured_at')
            ->get();

        return [
            'labels' => $records->map(fn ($record): string => $record->measured_at->translatedFormat('d M'))->values()->all(),
            'values' => $records->map(fn ($record): float => (float) $record->bmi)->values()->all(),
        ];
    }

    /** @return array<string, mixed> */
    private function weeklyComparison(User $user, CarbonImmutable $today): array
    {
        $currentStart = $today->subDays(6);
        $previousStart = $currentStart->subDays(7);
        $previousEnd = $currentStart->subDay();
        $currentMeals = $user->meals()->whereBetween('meal_date', [$currentStart, $today])->get();
        $previousMeals = $user->meals()->whereBetween('meal_date', [$previousStart, $previousEnd])->get();
        $currentJournals = $user->healthJournals()->whereBetween('journal_date', [$currentStart, $today])->get();
        $previousJournalDays = $user->healthJournals()->whereBetween('journal_date', [$previousStart, $previousEnd])
            ->distinct()->count('journal_date');
        $currentWeight = $user->bmiRecords()->where('measured_at', '<=', $today->endOfDay())->latest('measured_at')->first();
        $previousWeight = $user->bmiRecords()->where('measured_at', '<=', $previousEnd->endOfDay())->latest('measured_at')->first();
        $currentAverage = $this->averageCalories($currentMeals);
        $previousAverage = $this->averageCalories($previousMeals);
        $mood = $currentJournals->pluck('mood')->filter()->map->value->countBy()->sortDesc()->keys()->first();
        $currentJournalDays = $currentJournals->pluck('journal_date')->map->toDateString()->unique()->count();

        return [
            'start' => $currentStart,
            'end' => $today,
            'average_calories' => $currentAverage,
            'calorie_change_percentage' => $previousAverage > 0
                ? round((($currentAverage - $previousAverage) / $previousAverage) * 100)
                : null,
            'journal_days' => $currentJournalDays,
            'journal_day_change' => $currentJournalDays - $previousJournalDays,
            'weight' => $currentWeight ? (float) $currentWeight->weight_kg : null,
            'weight_change' => $currentWeight && $previousWeight
                ? round((float) $currentWeight->weight_kg - (float) $previousWeight->weight_kg, 1)
                : null,
            'mood' => $mood,
        ];
    }

    /** @param Collection<int, mixed> $meals */
    private function averageCalories(Collection $meals): float
    {
        $days = $meals->groupBy(fn ($meal): string => $meal->meal_date->toDateString());

        return $days->isEmpty() ? 0 : round((float) $days->map->sum('total_calories')->avg(), 1);
    }
}
