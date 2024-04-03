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
            $table->integer('As')->nullable();
            $table->integer('Bs')->nullable();
            $table->integer('Cs')->nullable();
            $table->integer('Ds')->nullable();
            $table->integer('Es')->nullable();
            $table->integer('Fs')->nullable();
            $table->integer('Gs')->nullable();
            $table->integer('Hs')->nullable();
            $table->integer('Is')->nullable();
            $table->integer('Js')->nullable();
            $table->integer('Ks')->nullable();
            $table->string('A')->nullable();
            $table->string('B')->nullable();
            $table->string('C')->nullable();
            $table->string('D')->nullable();
            $table->string('E')->nullable();
            $table->string('F')->nullable();
            $table->string('G')->nullable();
            $table->string('H')->nullable();
            $table->string('I')->nullable();
            $table->string('J')->nullable();
            $table->string('K')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {
            $table->dropColumn('As');
            $table->dropColumn('Bs');
            $table->dropColumn('Cs');
            $table->dropColumn('Ds');
            $table->dropColumn('Es');
            $table->dropColumn('Fs');
            $table->dropColumn('Gs');
            $table->dropColumn('Hs');
            $table->dropColumn('Is');
            $table->dropColumn('Js');
            $table->dropColumn('Ks');
            $table->dropColumn('A');
            $table->dropColumn('B');
            $table->dropColumn('C');
            $table->dropColumn('D');
            $table->dropColumn('E');
            $table->dropColumn('F');
            $table->dropColumn('G');
            $table->dropColumn('H');
            $table->dropColumn('I');
            $table->dropColumn('J');
            $table->dropColumn('K');
        });
    }
};
