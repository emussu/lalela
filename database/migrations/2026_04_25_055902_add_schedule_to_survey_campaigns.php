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
        Schema::table('survey_campaigns', function (Blueprint $table) {

    $table->enum('schedule_type', ['once', 'daily', 'weekly', 'monthly'])
        ->default('once')
        ->after('name');

    $table->dateTime('start_date')->nullable()->after('schedule_type');
    $table->dateTime('end_date')->nullable()->after('start_date');
    $table->timestamp('last_run_at')->nullable();
    $table->timestamp('next_run_at')->nullable();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_campaigns', function (Blueprint $table) {
            //
        });
    }
};
