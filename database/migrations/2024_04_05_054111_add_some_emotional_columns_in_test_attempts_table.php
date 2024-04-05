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
            $table->integer('self_awareness_percent')->nullable();
            $table->integer('self_confidence_percent')->nullable();
            $table->integer('self_control_percent')->nullable();
            $table->integer('empaty_percent')->nullable();
            $table->integer('motivation_percent')->nullable();
            $table->integer('social_competence_percent')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->dropColumn('self_awareness_percent');
            $table->dropColumn('self_confidence_percent');
            $table->dropColumn('self_control_percent');
            $table->dropColumn('empaty_percent');
            $table->dropColumn('motivation_percent');
            $table->dropColumn('social_competence_percent');
        });
    }
};
