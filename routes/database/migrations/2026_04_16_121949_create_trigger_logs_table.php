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
        Schema::create('trigger_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('trigger_id')->constrained('data_triggers')->cascadeOnDelete();
    $table->foreignId('campaign_id')->nullable()
      ->constrained('survey_campaigns')
      ->nullOnDelete();

    $table->integer('total_imported')->default(0);
    $table->string('status')->nullable();
    $table->text('message')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trigger_logs');
    }
};
