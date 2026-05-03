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
    if (!Schema::hasColumn('subjects', 'class_id')) {
    $table->unsignedBigInteger('class_id')->nullable()->after('school_id');
}

       
    });
}

public function down()
{
    Schema::table('subjects', function (Blueprint $table) {
        if (Schema::hasColumn('subjects', 'class_id')) {
            $table->dropColumn('class_id');
        }
    });
}
};
