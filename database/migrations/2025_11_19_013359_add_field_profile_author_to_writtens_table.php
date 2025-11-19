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
        Schema::table('writtens', function (Blueprint $table) {
            $table->string('author_name')->nullable()->after('user_id');
            $table->string('pseudonym')->nullable()->after('author_name');
            $table->string('institution')->nullable()->after('pseudonym');
            $table->string('instagram_author')->nullable()->after('institution');
            $table->string('twitter_author')->nullable()->after('instagram_author');
            $table->string('linkedin_author')->nullable()->after('twitter_author');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('writtens', function (Blueprint $table) {
            $table->dropColumn([
                'author_name',
                'pseudonym',
                'institution',
                'instagram_author',
                'twitter_author',
                'linkedin_author',
            ]);
        });
    }
};
