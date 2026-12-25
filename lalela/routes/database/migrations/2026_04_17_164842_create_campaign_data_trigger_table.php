<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_data_trigger', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('campaign_id');
            $table->unsignedBigInteger('data_trigger_id');

            $table->timestamps();

            // indexes
            $table->index(['campaign_id']);
            $table->index(['data_trigger_id']);

            // foreign keys (optional but recommended)
            $table->foreign('campaign_id')
                ->references('id')
                ->on('survey_campaigns')
                ->onDelete('cascade');

            $table->foreign('data_trigger_id')
                ->references('id')
                ->on('data_triggers')
                ->onDelete('cascade');

            // prevent duplicates
            $table->unique(['campaign_id', 'data_trigger_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_data_trigger');
    }
};