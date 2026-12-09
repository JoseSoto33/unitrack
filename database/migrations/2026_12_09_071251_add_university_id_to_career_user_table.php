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
        Schema::table('career_user', function (Blueprint $table): void {
            $table->foreignId('university_id')->nullable()->constrained()->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('career_user', function (Blueprint $table): void {
            $table->dropForeign(['university_id']);
            $table->dropColumn('university_id');
        });
    }
};
