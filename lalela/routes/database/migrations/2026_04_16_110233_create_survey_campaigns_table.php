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
       Schema::create('survey_campaigns', function (Blueprint $table) {
    $table->id();
    $table->foreignId('survey_template_id')->constrained()->cascadeOnDelete();
    $table->foreignId('enterprise_id')->constrained()->cascadeOnDelete();
    $table->foreignId('data_trigger_id')->nullable()
      ->constrained('data_triggers')
      ->nullOnDelete();
    $table->string('name');
    $table->enum('status', ['draft','active','completed','paused'])->default('draft');
    $table->json('channel_sequence')->nullable();
    $table->integer('total_recipients')->default(0);
    $table->integer('completed_count')->default(0);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_campaigns');
    }
};
