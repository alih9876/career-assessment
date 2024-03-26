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
            $table->integer('vr_obtained')->nullable();
            $table->integer('vr_total')->nullable();
            $table->string('vr_report_level')->nullable();
            $table->string('vr_level')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->dropColumn('vr_obtained');
            $table->dropColumn('vr_total');
            $table->dropColumn('vr_report_level');
            $table->dropColumn('vr_level');
        });
    }
};
