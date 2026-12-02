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
        Schema::table('users', function (Blueprint $table) {
            $table->string('last_name')->nullable()->after('name');
            $table->string('national_id')->nullable()->unique()->after('email');
            $table->string('bio', 500)->nullable()->after('password');
            $table->string('avatar')->nullable()->after('bio');
            $table->enum('sex', ['male', 'female'])->nullable()->after('avatar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['last_name', 'national_id', 'bio', 'avatar', 'sex']);
        });
    }
};
