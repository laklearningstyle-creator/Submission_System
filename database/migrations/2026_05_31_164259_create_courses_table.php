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

            $table->foreignId('created_by')
                  ->constrained(
                      table:'users',
                      column:'user_id'
                  );

            $table->string('status',20)
                  ->default('Active');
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
