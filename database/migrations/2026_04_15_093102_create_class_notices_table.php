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
        Schema::create('class_notices', function (Blueprint $table) {
            $table->id();
        $table->unsignedBigInteger('school_id');
        $table->unsignedBigInteger('class_id');
        $table->unsignedBigInteger('section_id');
        $table->unsignedBigInteger('staff_id'); // teacher
        $table->string('title');
        $table->text('description')->nullable();
        $table->string('pdf')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_notices');
    }
};
