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
    Schema::create('student_fees', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('student_id');

        $table->string('month'); // Jan, Feb
        $table->decimal('amount', 10, 2);

        $table->decimal('conveyance', 10, 2)->nullable();
        $table->decimal('fine_amount', 10, 2)->nullable();
        $table->string('fine_reason')->nullable();

        $table->date('paid_date'); // auto
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_fees');
    }
};
