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
            $table->integer('EES')->nullable();
            $table->integer('IES')->nullable();
            $table->integer('SES')->nullable();
            $table->integer('NES')->nullable();
            $table->integer('TES')->nullable();
            $table->integer('FES')->nullable();
            $table->integer('JES')->nullable();
            $table->integer('PES')->nullable();
            $table->string('EI')->nullable();
            $table->string('SN')->nullable();
            $table->string('TF')->nullable();
            $table->string('JP')->nullable();
            $table->string('Personality_Report_Type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->dropColumn('EES');
            $table->dropColumn('IES');
            $table->dropColumn('SES');
            $table->dropColumn('NES');
            $table->dropColumn('TES');
            $table->dropColumn('FES');
            $table->dropColumn('JES');
            $table->dropColumn('PES');
            $table->dropColumn('EI');
            $table->dropColumn('SN');
            $table->dropColumn('TF');
            $table->dropColumn('JP');
            $table->dropColumn('Personality_Report_Type');
        });
    }
};
