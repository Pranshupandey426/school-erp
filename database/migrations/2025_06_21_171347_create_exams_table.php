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
    Schema::create('exams', function (Blueprint $table) {
        $table->id();
        $table->string('title');              // Exam Title
        $table->date('exam_date');            // Exam Date
        $table->time('start_time');           // Start Time
        $table->time('end_time');             // End Time
        $table->string('class');              // Class
        $table->string('section')->nullable(); // Section
        $table->string('subject');            // Subject
        $table->string('room_no')->nullable(); // Room Number
        $table->text('notes')->nullable();    // Notes
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
