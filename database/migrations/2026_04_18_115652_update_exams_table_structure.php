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
    Schema::table('exams', function (Blueprint $table) {

        $table->unsignedBigInteger('class_id')->after('school_id');
        $table->unsignedBigInteger('section_id')->after('class_id');
        $table->unsignedBigInteger('subject_id')->after('section_id');

        $table->dropColumn(['class', 'section', 'subject', 'room_no', 'notes']);
    });
}

public function down()
{
    Schema::table('exams', function (Blueprint $table) {

        $table->string('class');
        $table->string('section')->nullable();
        $table->string('subject');
        $table->string('room_no')->nullable();
        $table->text('notes')->nullable();

        $table->dropColumn(['class_id', 'section_id', 'subject_id']);
    });
}
};
