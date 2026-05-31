<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {

            $table->id('notification_id');

            $table->foreignId('user_id')
                  ->constrained(
                      table: 'users_custom',
                      column: 'user_id'
                  );

            $table->foreignId('assignment_id')
                  ->constrained(
                      table: 'assignments',
                      column: 'assignment_id'
                  );

            $table->string('title',150);

            $table->text('message');

            $table->string('type',50);

            $table->boolean('is_read');

            $table->timestamp('created_at')
                  ->useCurrent();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};