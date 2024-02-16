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
        Schema::table('quiz', function (Blueprint $table) {
            $table->text('title_ur')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ur')->nullable();
            $table->text('instruction')->nullable();
            $table->text('instruction_ur')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quiz', function (Blueprint $table) {
            $table->dropColumn('title_ur');
            $table->dropColumn('description');
            $table->dropColumn('description_ur');
            $table->dropColumn('instruction');
            $table->dropColumn('instruction_ur');
        });
    }
};
