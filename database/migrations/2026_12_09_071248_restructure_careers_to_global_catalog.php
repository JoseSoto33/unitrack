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
            $table->dropUnique(['university_id', 'title']);
            $table->dropColumn('university_id');
            $table->string('area_conocimiento')->nullable()->after('title');
            $table->string('grado_academico')->nullable()->after('area_conocimiento');
            $table->unique('title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('careers', function (Blueprint $table): void {
            $table->dropUnique(['title']);
            $table->dropColumn(['area_conocimiento', 'grado_academico']);
            $table->foreignId('university_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unique(['university_id', 'title']);
        });
    }
};
