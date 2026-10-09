<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Include soft-deleted rows: approval must not recreate a deleted publication.
        if (DB::table('posts')->whereNotNull('written_id')->select('written_id')->groupBy('written_id')->havingRaw('COUNT(*) > 1')->exists()) {
            throw new RuntimeException('Duplicate Written publications exist. Run editorial:check and reconcile them before migration; no records were changed.');
        }

        Schema::table('posts', fn (Blueprint $table) => $table->unique('written_id', 'posts_written_publication_unique'));
        Schema::create('editorial_transitions', function (Blueprint $table): void {
            $table->id();
            // Snapshot IDs survive retention/deletion of referenced records.
            $table->unsignedBigInteger('actor_id')->nullable()->index();
            $table->string('actor_name');
            $table->unsignedBigInteger('written_id')->nullable()->index();
            $table->unsignedBigInteger('post_id')->nullable()->index();
            $table->string('action', 32);
            $table->unsignedBigInteger('from_status_id')->nullable();
            $table->unsignedBigInteger('written_from_status_id')->nullable();
            $table->date('publication_date')->nullable();
            $table->unsignedBigInteger('to_status_id');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // MySQL still needs an index for the existing Written foreign key.
        if (! Schema::hasIndex('posts', 'posts_written_id_lookup')) {
            Schema::table('posts', fn (Blueprint $table) => $table->index('written_id', 'posts_written_id_lookup'));
        }
        Schema::table('posts', fn (Blueprint $table) => $table->dropUnique('posts_written_publication_unique'));
        Schema::dropIfExists('editorial_transitions');
    }
};
