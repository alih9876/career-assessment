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
            $table->integer('self_awareness')->nullable();
            $table->integer('self_confidence')->nullable();
            $table->integer('self_control')->nullable();
            $table->integer('empaty')->nullable();
            $table->integer('motivation')->nullable();
            $table->integer('social_competence')->nullable();
            $table->integer('ei_total')->nullable();
            $table->string('self_awareness_level')->nullable();
            $table->string('self_confidence_level')->nullable();
            $table->string('self_control_level')->nullable();
            $table->string('empathy_level')->nullable();
            $table->string('motivation_level')->nullable();
            $table->string('social_competence_level')->nullable();
            $table->string('ei_level')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->dropColumn('self_awareness');
            $table->dropColumn('self_confidence');
            $table->dropColumn('self_control');
            $table->dropColumn('empaty');
            $table->dropColumn('motivation');
            $table->dropColumn('social_competence');
            $table->dropColumn('ei_total');
            $table->dropColumn('self_awareness_level');
            $table->dropColumn('self_confidence_level');
            $table->dropColumn('self_control_level');
            $table->dropColumn('empathy_level');
            $table->dropColumn('motivation_level');
            $table->dropColumn('social_competence_level');
            $table->dropColumn('ei_level');
        });
    }
};
