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
    Schema::create('courses', function (Blueprint $table) {

        $table->id('course_id');

        $table->string('course_name',100);

        $table->string('course_code',50)
              ->unique();

        $table->text('description')
              ->nullable();

        $table->unsignedBigInteger('created_by');

        $table->foreign('created_by')
              ->references('user_id')
              ->on('users_custom');

        $table->string('status',20);

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
