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
        Schema::create('sobl_stages', function (Blueprint $table) {
            $table->id();
            $table->string('stage_name')->index();
            $table->string('thumb_image');
            $table->string('description')->index();
            $table->enum('status', ['pending', 'approved', 'disapproved']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sobl_stages');
    }
};
