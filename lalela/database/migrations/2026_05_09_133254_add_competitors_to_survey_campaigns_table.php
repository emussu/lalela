<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('survey_campaigns', function (Blueprint $table) {
            $table->json('competitors')->nullable()->after('channel_sequence');
        });
    }

    public function down(): void
    {
        Schema::table('survey_campaigns', function (Blueprint $table) {
            $table->dropColumn('competitors');
        });
    }
};