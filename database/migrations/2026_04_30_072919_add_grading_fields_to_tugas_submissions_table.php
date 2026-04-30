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
        Schema::table('tugas_submissions', function (Blueprint $table) {
            $table->unsignedSmallInteger('nilai_mentor')->nullable()->after('komentar');
            $table->text('catatan_mentor')->nullable()->after('nilai_mentor');
            $table->foreignId('dinilai_oleh')->nullable()->after('catatan_mentor')->constrained('users')->nullOnDelete();
            $table->timestamp('dinilai_pada')->nullable()->after('dinilai_oleh');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tugas_submissions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dinilai_oleh');
            $table->dropColumn(['nilai_mentor', 'catatan_mentor', 'dinilai_pada']);
        });
    }
};
