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
    Schema::table('timetables', function (Blueprint $table) {

        $table->unsignedBigInteger('subject_id')->after('day');
        $table->unsignedBigInteger('teacher_id')->after('subject_id');

        // remove old columns
        $table->dropColumn(['subject', 'teacher_name']);
    });
}

public function down()
{
    Schema::table('timetables', function (Blueprint $table) {
        $table->string('subject');
        $table->string('teacher_name');

        $table->dropColumn(['subject_id', 'teacher_id']);
    });
}
};
