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
    Schema::table('survey_campaigns', function (Blueprint $table) {

        $table->string('email_subject')->nullable();
        $table->string('email_title')->nullable();
        $table->text('email_description')->nullable();
        $table->string('email_image')->nullable(); // store image path or URL

    });
}

public function down()
{
    Schema::table('survey_campaigns', function (Blueprint $table) {

        $table->dropColumn([
            'email_subject',
            'email_title',
            'email_description',
            'email_image'
        ]);

    });
}
};
