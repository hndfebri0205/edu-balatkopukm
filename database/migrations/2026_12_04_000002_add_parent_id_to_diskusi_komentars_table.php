<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('diskusi_komentars', function (Blueprint $table) {
            $table->foreignId('parent_id')
                ->nullable()
                ->after('user_id')
                ->constrained('diskusi_komentars')
                ->cascadeOnDelete();

            $table->index(['materi_id', 'parent_id', 'created_at'], 'diskusi_komentars_thread_idx');
        });
    }

    public function down(): void
    {
        Schema::table('diskusi_komentars', function (Blueprint $table) {
            $table->dropIndex('diskusi_komentars_thread_idx');
            $table->dropConstrainedForeignId('parent_id');
        });
    }
};
