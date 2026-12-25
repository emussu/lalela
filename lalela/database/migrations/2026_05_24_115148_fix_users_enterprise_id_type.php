<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('enterprise_id');
    });

    Schema::table('users', function (Blueprint $table) {
        $table->foreignId('enterprise_id')
            ->nullable()
            ->constrained('enterprises')
            ->nullOnDelete();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
