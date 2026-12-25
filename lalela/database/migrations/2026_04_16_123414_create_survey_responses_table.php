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
       Schema::create('survey_responses', function (Blueprint $table) {
    $table->id();
    $table->foreignId('enterprise_id')->constrained()->cascadeOnDelete();
     $table->string('recipient_id')->nullable();
  $table->foreignId('campaign_id')->nullable()
      ->constrained('survey_campaigns')
      ->nullOnDelete();
    $table->foreignId('question_id')->constrained()->cascadeOnDelete();

    $table->text('response_value');
    $table->string('channel_used')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_responses');
    }
};
