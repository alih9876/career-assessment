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
            $table->integer('nr_obtained')->nullable();
            $table->integer('nr_total')->nullable();
            $table->string('nr_report_level')->nullable();
            $table->string('nr_level')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->dropColumn('nr_obtained');
            $table->dropColumn('nr_total');
            $table->dropColumn('nr_report_level');
            $table->dropColumn('nr_level');
        });
    }
};
