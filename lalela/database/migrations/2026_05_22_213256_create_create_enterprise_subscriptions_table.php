<?php

// database/migrations/2026_05_22_000002_create_enterprise_subscriptions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enterprise_subscriptions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('enterprise_id')
                ->constrained('enterprises')
                ->cascadeOnDelete();

            $table->foreignId('subscription_plan_id')
                ->constrained('subscription_plans')
                ->cascadeOnDelete();

            // usage tracking
            $table->integer('used_recipients')->default(0);

            // lifecycle
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('expires_at')->nullable();

            $table->enum('status', [
                'active',
                'expired',
                'cancelled',
                'pending'
            ])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enterprise_subscriptions');
    }
};