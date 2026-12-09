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
        Schema::table('careers', function (Blueprint $table): void {
            $table->dropForeign(['university_id']);
            $table->foreign('university_id')->references('id')->on('universities')->restrictOnDelete();
        });

        Schema::table('periods', function (Blueprint $table): void {
            $table->dropForeign(['career_id']);
            $table->foreign('career_id')->references('id')->on('careers')->restrictOnDelete();
        });

        Schema::table('career_user', function (Blueprint $table): void {
            $table->dropForeign(['career_id']);
            $table->foreign('career_id')->references('id')->on('careers')->restrictOnDelete();
        });

        Schema::table('university_user', function (Blueprint $table): void {
            $table->dropForeign(['university_id']);
            $table->foreign('university_id')->references('id')->on('universities')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('careers', function (Blueprint $table): void {
            $table->dropForeign(['university_id']);
            $table->foreign('university_id')->references('id')->on('universities')->cascadeOnDelete();
        });

        Schema::table('periods', function (Blueprint $table): void {
            $table->dropForeign(['career_id']);
            $table->foreign('career_id')->references('id')->on('careers')->cascadeOnDelete();
        });

        Schema::table('career_user', function (Blueprint $table): void {
            $table->dropForeign(['career_id']);
            $table->foreign('career_id')->references('id')->on('careers')->cascadeOnDelete();
        });

        Schema::table('university_user', function (Blueprint $table): void {
            $table->dropForeign(['university_id']);
            $table->foreign('university_id')->references('id')->on('universities')->cascadeOnDelete();
        });
    }
};
