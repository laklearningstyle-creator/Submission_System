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
    Schema::create('enrollments', function (Blueprint $table) {

        $table->id('enrollment_id');

        $table->unsignedBigInteger('course_id');

        $table->unsignedBigInteger('student_id');

        $table->timestamp('enrolled_at')
              ->useCurrent();

        $table->foreign('course_id')
              ->references('course_id')
              ->on('courses');

        $table->foreign('student_id')
              ->references('user_id')
              ->on('users_custom');

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
