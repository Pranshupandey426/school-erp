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
    Schema::create('teacher_timetables', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('school_id');
        $table->unsignedBigInteger('staff_id');

        $table->string('day');
        $table->time('start_time');
        $table->time('end_time');

        $table->unsignedBigInteger('class_id')->nullable();
        $table->unsignedBigInteger('section_id')->nullable();
        $table->unsignedBigInteger('subject_id')->nullable();

        $table->boolean('is_free')->default(false);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_timetables');
    }
};
