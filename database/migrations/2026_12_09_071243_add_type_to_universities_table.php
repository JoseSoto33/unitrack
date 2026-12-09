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
        Schema::table('universities', function (Blueprint $table): void {
            $table->enum('type', ['autonomous', 'experimental', 'private', 'polytechnic', 'technological', 'institute', 'college', 'other'])->default('other')->after('acronym');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table): void {
            $table->dropColumn('type');
        });
    }
};
