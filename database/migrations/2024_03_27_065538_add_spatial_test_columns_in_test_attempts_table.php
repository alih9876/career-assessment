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
            $table->integer('spatial_obtained')->nullable();
            $table->integer('spatial_total')->nullable();
            $table->string('spatial_report_level')->nullable();
            $table->string('spatial_level')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->dropColumn('spatial_obtained');
            $table->dropColumn('spatial_total');
            $table->dropColumn('spatial_report_level');
            $table->dropColumn('spatial_level');
        });
    }
};
