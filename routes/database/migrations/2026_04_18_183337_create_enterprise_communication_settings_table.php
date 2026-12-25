<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enterprise_communication_settings', function (Blueprint $table) {
            $table->id();

            // 🔗 RELATION
            $table->unsignedBigInteger('enterprise_id')->unique();

            // =========================
            // 📲 SMS
            // =========================
            $table->string('sms_sender', 50)->nullable();

            // =========================
            // 💬 WHATSAPP
            // =========================
            $table->text('whatsapp_token')->nullable();
            $table->string('whatsapp_phone_number_id')->nullable();
            $table->string('whatsapp_api_version', 10)->default('v25.0');

            // =========================
            // 📧 EMAIL (FULL SMTP PER ENTERPRISE)
            // =========================
            $table->string('smtp_host')->nullable();
            $table->integer('smtp_port')->nullable();
            $table->string('smtp_user')->nullable();
            $table->string('smtp_pass')->nullable();
            $table->string('smtp_from')->nullable();

            // OPTIONAL branding
            $table->string('mail_from_name')->nullable();

            $table->timestamps();

            // 🔐 FK (optional but recommended)
            $table->foreign('enterprise_id')
                ->references('id')
                ->on('enterprises')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enterprise_communication_settings');
    }
};