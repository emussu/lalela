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
        Schema::create('questions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('survey_template_id')->constrained()->cascadeOnDelete();
    $table->integer('question_order');
    $table->text('question_text');
    $table->enum('question_type', ['percentage','rating','free_text']);
    $table->json('predefined_options')->nullable();
    $table->boolean('is_required')->default(true);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
