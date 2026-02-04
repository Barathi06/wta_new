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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('kid_name');
            $table->integer('kid_age');
            $table->string('parent_name');
            $table->string('email');
            $table->boolean('has_ms_teams_account');
            $table->string('whatsapp_number');
            $table->string('mobile_number');
            $table->string('country');
            $table->string('country_calling_code')->nullable();
            $table->string('time_zone')->nullable();
            $table->string('preferred_class_datetime')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
