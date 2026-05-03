<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // STUDENTS
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id');
        });

        // STAFF
        Schema::table('staff', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id');
        });

        // SUBJECTS
        Schema::table('subjects', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id');
        });

        // CLASSES
        Schema::table('school_classes', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id');
        });

        // SECTIONS
        Schema::table('sections', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id');
        });

        // CLASSROOMS
        Schema::table('classrooms', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id');
        });

        // TIMETABLE
        Schema::table('timetables', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id');
        });

        // EXAMS
        Schema::table('exams', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id');
        });

        // EXAM RESULTS
        Schema::table('exam_results', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id');
        });

        // COURSES (optional)
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id');
        });
    }

    public function down(): void
    {
        // reverse (optional)
    }
};
