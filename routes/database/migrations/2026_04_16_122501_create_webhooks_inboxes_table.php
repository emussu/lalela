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
        Schema::create('webhooks_inbox', function (Blueprint $table) {
    $table->id();

    $table->string('channel'); // sms, whatsapp
    $table->string('sender');

    $table->text('message');
    $table->json('raw_payload')->nullable();

    $table->boolean('processed')->default(false);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhooks_inboxes');
    }
};
