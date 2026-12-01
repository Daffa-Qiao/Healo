<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('health_messages');
        Schema::dropIfExists('symptom_assessments');
        Schema::dropIfExists('health_conversations');

        Schema::dropIfExists('health_plan_tasks');
        Schema::dropIfExists('health_plans');
        Schema::dropIfExists('health_goals');

        Schema::dropIfExists('notification_preferences');
        Schema::dropIfExists('notifications');
    }

    public function down(): void
    {
        // Removed modules are intentionally not recreated on rollback.
    }
};
