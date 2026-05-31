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
    Schema::create('assignments', function (Blueprint $table) {

        $table->id('assignment_id');

        $table->unsignedBigInteger('course_id');

        $table->string('title',150);

        $table->text('description')
              ->nullable();

        $table->decimal('total_marks',5,2);

        $table->dateTime('start_date');

        $table->dateTime('due_date');

        $table->boolean('allow_late_submission')
              ->default(false);

        $table->unsignedBigInteger('created_by');

        $table->string('status',20);

        $table->timestamp('created_at')
              ->useCurrent();

        $table->foreign('course_id')
              ->references('course_id')
              ->on('courses');

        $table->foreign('created_by')
              ->references('user_id')
              ->on('users_custom');

    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
