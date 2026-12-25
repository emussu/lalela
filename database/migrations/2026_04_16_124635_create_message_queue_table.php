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
        Schema::create('message_queue', function (Blueprint $table) {
    $table->id();
    $table->foreignId('enterprise_id')->constrained()->cascadeOnDelete();
    $table->foreignId('campaign_id')
      ->constrained('survey_campaigns')
      ->cascadeOnDelete();
    $table->foreignId('recipient_id')->constrained()->cascadeOnDelete();

    $table->string('channel'); // sms, whatsapp, email
    $table->text('message_content');

    $table->enum('status', ['pending','sent','failed'])->default('pending');
    $table->integer('retry_count')->default(0);

    $table->timestamp('scheduled_at')->nullable(); // IMPORTANT upgrade
    $table->timestamp('sent_at')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('message_queues');
    }
};
