<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('full_name')->nullable()->after('username');
            $table->text('bio')->nullable()->after('full_name');
            $table->string('avatar_url')->nullable()->after('bio');
            $table->unsignedInteger('aura_score')->default(0)->after('avatar_url');
            $table->unsignedInteger('current_streak')->default(0)->after('aura_score');
            $table->date('last_mood_date')->nullable()->after('current_streak');
            $table->boolean('is_admin')->default(false)->after('last_mood_date');
            $table->boolean('is_banned')->default(false)->after('is_admin');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'full_name',
                'bio',
                'avatar_url',
                'aura_score',
                'current_streak',
                'last_mood_date',
                'is_admin',
                'is_banned',
            ]);
        });
    }
};
