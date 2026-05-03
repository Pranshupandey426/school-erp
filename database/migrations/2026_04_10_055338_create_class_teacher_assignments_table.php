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
    Schema::create('class_teacher_assignments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('class_id')->constrained('school_classes')->cascadeOnDelete();
        $table->foreignId('section_id')->constrained('sections')->cascadeOnDelete();
        $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
        $table->string('email');
        $table->timestamps();

        $table->unique(['class_id', 'section_id']); // one teacher per class+section
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_teacher_assignments');
    }
};
