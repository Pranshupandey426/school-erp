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
    Schema::table('schools', function (Blueprint $table) {

        $table->integer('max_classes')->default(0);
        $table->integer('max_students')->default(0);
        $table->integer('max_staff')->default(0);

    });
}

public function down()
{
    Schema::table('schools', function (Blueprint $table) {

        $table->dropColumn(['max_classes','max_students','max_staff']);

    });
}
};
