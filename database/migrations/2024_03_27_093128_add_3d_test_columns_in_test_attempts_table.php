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
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->integer('three_d_obtained')->nullable();
            $table->integer('three_d_total')->nullable();
            $table->string('three_d_report_level')->nullable();
            $table->string('three_d_level')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->dropColumn('three_d_obtained');
            $table->dropColumn('three_d_total');
            $table->dropColumn('three_d_report_level');
            $table->dropColumn('three_d_level');
        });
    }
};
