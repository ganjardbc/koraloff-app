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
            $table->string('username')->unique()->after('name');
            $table->text('bio')->nullable()->after('email');
            $table->string('avatar')->nullable()->after('bio');
            $table->string('banner')->nullable()->after('avatar');
            $table->string('location')->nullable()->after('banner');
            $table->string('website')->nullable()->after('location');
            $table->unsignedInteger('followers_count')->default(0)->after('website');
            $table->unsignedInteger('following_count')->default(0)->after('followers_count');
            $table->unsignedInteger('posts_count')->default(0)->after('following_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'bio',
                'avatar',
                'banner',
                'location',
                'website',
                'followers_count',
                'following_count',
                'posts_count',
            ]);
        });
    }
};
