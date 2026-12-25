<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {

            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            // pricing
            $table->decimal('price', 12, 2)->default(0);

            // limits
            $table->integer('recipient_limit')->default(100);

            // duration
            $table->integer('duration_days')->default(30);

            // features
            $table->boolean('has_whatsapp')->default(true);
            $table->boolean('has_sms')->default(true);
            $table->boolean('has_email')->default(true);

            // trial/default
            $table->boolean('is_trial')->default(false);
            $table->boolean('is_active')->default(true);

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};