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
        Schema::create('quiz_credits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('quiz_id');
            $table->unsignedBigInteger('user_id');
            $table->string('receipt_file');
            $table->tinyInteger('is_used')->default(0);
            $table->tinyInteger('is_free')->default(0);
            $table->timestamps();
            $table->foreign('quiz_id')->references('id')->on('quiz');
            $table->foreign('user_id')->references('id')->on('end_users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_credits');
    }
};
