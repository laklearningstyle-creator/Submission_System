<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {

            $table->id('grade_id');

            $table->foreignId('submission_id')
                  ->constrained(
                      table: 'submissions',
                      column: 'submission_id'
                  );

            $table->decimal('marks_obtained',5,2);

            $table->string('grade',5);

            $table->foreignId('graded_by')
                  ->constrained(
                      table: 'users_custom',
                      column: 'user_id'
                  );

            $table->timestamp('graded_at')
                  ->useCurrent();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};