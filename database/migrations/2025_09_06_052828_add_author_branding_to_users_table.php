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
            // Author branding fields
            $table->string('pen_name')->nullable()->after('name');
            $table->text('author_bio')->nullable()->after('pen_name');
            $table->string('author_avatar')->nullable()->after('author_bio');
            $table->json('social_links')->nullable()->after('author_avatar');
            $table->string('website_url')->nullable()->after('social_links');
            $table->string('author_tagline')->nullable()->after('website_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'pen_name',
                'author_bio',
                'author_avatar',
                'social_links',
                'website_url',
                'author_tagline'
            ]);
        });
    }
};
