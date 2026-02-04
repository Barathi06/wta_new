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
        Schema::create('samacheer_syllabuses', function (Blueprint $table) {
            $table->id();
            $table->string('class_name')->index();
            $table->string('subject_name')->index();
            $table->string('syllabus_name')->index();
            $table->string('thumb_image');
            $table->enum('status', ['pending', 'approved', 'disapproved']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('samacheer_syllabuses');
    }
};
