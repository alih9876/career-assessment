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
        Schema::create('test_attempts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('test_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('credit_id');
            $table->unsignedBigInteger('question_id');
            $table->Integer('start_time');
            $table->tinyInteger('is_complete')->default(0)->length(2);
            $table->timestamps();
            $table->foreign('test_id')->references('id')->on('quiz');
            $table->foreign('user_id')->references('id')->on('end_users');
            $table->foreign('credit_id')->references('id')->on('quiz_credits');
            $table->foreign('question_id')->references('id')->on('quiz_questions');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_attempts');
    }
};
