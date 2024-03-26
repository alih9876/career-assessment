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
            $table->integer('fw_obtained')->nullable();
            $table->integer('fw_total')->nullable();
            $table->string('fw_report_level')->nullable();
            $table->string('fw_level')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->dropColumn('fw_obtained');
            $table->dropColumn('fw_total');
            $table->dropColumn('fw_report_level');
            $table->dropColumn('fw_level');
        });
    }
};
