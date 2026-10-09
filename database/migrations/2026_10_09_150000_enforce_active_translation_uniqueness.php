<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicate = DB::table('post_translations')->whereNull('deleted_at')
            ->select('post_id', 'language_id')->groupBy('post_id', 'language_id')->havingRaw('COUNT(*) > 1')->first();
        if ($duplicate) {
            throw new RuntimeException('Duplicate active translations exist. Run public-data:check and reconcile before migrating; no records were changed.');
        }
        // Generated NULL for deleted rows permits history, but only one active row per language.
        Schema::table('post_translations', function (Blueprint $table): void {
            $table->unsignedTinyInteger('active_slot')->nullable()->virtualAs('CASE WHEN deleted_at IS NULL THEN 1 ELSE NULL END');
            $table->unique(['post_id', 'language_id', 'active_slot'], 'post_translation_active_unique');
        });
    }

    public function down(): void
    {
        Schema::table('post_translations', function (Blueprint $table): void {
            $table->dropUnique('post_translation_active_unique');
            $table->dropColumn('active_slot');
        });
    }
};
