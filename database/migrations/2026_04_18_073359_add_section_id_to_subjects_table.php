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
    Schema::table('subjects', function (Blueprint $table) {

        if (!Schema::hasColumn('subjects', 'section_id')) {
            $table->unsignedBigInteger('section_id')->nullable()->after('class_id');
        }

    });
}

public function down()
{
    Schema::table('subjects', function (Blueprint $table) {

        if (Schema::hasColumn('subjects', 'section_id')) {
            $table->dropColumn('section_id');
        }

    });
}
};
