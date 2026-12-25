<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('survey_sessions', function (Blueprint $table) {
    $table->id();
    $table->string('recipient_id')->nullable();
    $table->foreignId('campaign_id')->nullable()
      ->constrained('survey_campaigns')
      ->nullOnDelete();

    $table->integer('current_step')->default(0);
    $table->string('current_channel')->nullable();

    $table->timestamp('last_interaction_at')->nullable();

    $table->enum('status', ['active','paused','completed'])->default('active');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_sessions');
    }
};
