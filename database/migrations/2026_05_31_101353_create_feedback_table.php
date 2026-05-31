<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedbacks', function (Blueprint $table) {

            $table->id('feedback_id');

            $table->foreignId('submission_id')
                  ->constrained(
                      table: 'submissions',
                      column: 'submission_id'
                  );

            $table->foreignId('teacher_id')
                  ->constrained(
                      table: 'users_custom',
                      column: 'user_id'
                  );

            $table->text('comment');

            $table->timestamp('created_at')
                  ->useCurrent();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};