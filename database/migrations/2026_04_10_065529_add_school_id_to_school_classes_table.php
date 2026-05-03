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
    Schema::table('school_classes', function (Blueprint $table) {
     if (!Schema::hasColumn('school_classes', 'school_id')) {
    $table->unsignedBigInteger('school_id')->nullable()->after('id');
}
    });
}

public function down()
{
    Schema::table('school_classes', function (Blueprint $table) {
        $table->dropColumn('school_id');
    });
}
};
