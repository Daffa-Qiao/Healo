<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RemovedUserModulesTest extends TestCase
{
    public function test_only_retained_user_module_routes_are_registered(): void
    {
        foreach ([
            'health-assistant.index',
            'symptom-checker.create',
            'health-insights.index',
            'health-goals.index',
            'health-plan.index',
            'notifications.index',
            'notification-preferences.edit',
            'api.v1.health-assistant.conversations.index',
            'api.v1.symptom-checker.history',
            'api.v1.health-insights.index',
            'api.v1.health-goals.index',
            'api.v1.health-plan.index',
            'api.v1.notifications.index',
        ] as $routeName) {
            $this->assertFalse(Route::has($routeName), "Removed route [{$routeName}] is still registered.");
        }

        foreach ([
            'health-profile.edit',
            'bmi.index',
            'health-journals.index',
            'nutrition.index',
            'meals.index',
            'food-analysis.create',
            'healthy-menus.index',
        ] as $routeName) {
            $this->assertTrue(Route::has($routeName), "Retained route [{$routeName}] is missing.");
        }
    }
}
