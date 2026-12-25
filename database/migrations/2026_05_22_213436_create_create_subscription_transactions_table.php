<?php

// database/migrations/2026_05_22_000003_create_subscription_transactions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_transactions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('enterprise_id')
                ->constrained('enterprises')
                ->cascadeOnDelete();

            $table->foreignId('subscription_plan_id')
                ->constrained('subscription_plans')
                ->cascadeOnDelete();

            $table->foreignId('enterprise_subscription_id')
                ->nullable()
                ->constrained('enterprise_subscriptions')
                ->nullOnDelete();

            // payment info
            $table->decimal('amount', 12, 2);

            $table->string('currency')->default('ZMW');

            $table->string('payment_method')->nullable();
            // mobile_money / card / bank / airtel / mtn

            $table->string('transaction_reference')
                ->nullable()
                ->unique();

            $table->string('gateway_reference')->nullable();

            $table->enum('status', [
                'pending',
                'successful',
                'failed',
                'cancelled'
            ])->default('pending');

            $table->text('gateway_response')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_transactions');
    }
};