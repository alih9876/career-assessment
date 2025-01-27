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
        Schema::create('complete_attempts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->Integer('user_id');
            $table->Integer('credit_id');
            $table->dateTime('completed_at');
            $table->tinyInteger('status')->default(0)->comment('1 For Passed, O For Fail');
            $table->tinyInteger('report_sent')->default(0)->comment('1 For Sent, O For Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complete_attempts');
    }
};
