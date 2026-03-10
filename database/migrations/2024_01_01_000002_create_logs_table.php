<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logs', function (Blueprint $table) {
            $table->id();
            $table->string('student_id');
            $table->string('student_name');
            $table->string('course');
            $table->string('year');
            $table->enum('type', ['IN', 'OUT']);
            $table->string('device_id')->nullable()->default('manual');
            $table->timestamps();

            $table->index('student_id');
            $table->index('type');
            $table->index('created_at');
            $table->index(['student_id', 'created_at']);

            $table->foreign('student_id')
                  ->references('student_id')
                  ->on('students')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logs');
    }
};
