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
        Schema::create('recipients', function (Blueprint $table) {
    $table->id();
    $table->foreignId('enterprise_id')->constrained()->cascadeOnDelete();
   $table->foreignId('campaign_id')
      ->constrained('survey_campaigns')
      ->cascadeOnDelete();

    $table->string('phone_number')->nullable();
    $table->string('email')->nullable();
    $table->string('external_id')->nullable();

    $table->enum('status', ['pending','in_progress','completed','failed'])->default('pending');

    $table->integer('current_question')->default(0);
    $table->integer('current_channel')->default(0);

    $table->json('channel_sequence')->nullable();

    $table->foreignId('source_trigger_id')->nullable()->constrained('data_triggers');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipients');
    }
};
