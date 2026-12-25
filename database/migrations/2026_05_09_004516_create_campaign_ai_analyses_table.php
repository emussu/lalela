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
       Schema::create('campaign_ai_analyses', function (Blueprint $table) {
    $table->id();

    $table->foreignId('campaign_id')
        ->constrained('survey_campaigns')
        ->cascadeOnDelete();

    $table->longText('response_hash');
    $table->longText('analysis_json');

    $table->integer('tokens_used')->default(0);

    $table->timestamps();
});    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_ai_analyses');
    }
};
