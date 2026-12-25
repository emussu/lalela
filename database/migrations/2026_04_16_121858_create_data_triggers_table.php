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
       Schema::create('data_triggers', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('source_type'); // internal_db, external_db, excel, form
    $table->json('source_config');

    $table->foreignId('enterprise_id')->constrained()->cascadeOnDelete();

    $table->boolean('is_active')->default(true);
    $table->timestamp('last_triggered')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_triggers');
    }
};
