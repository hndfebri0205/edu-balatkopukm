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
        Schema::create('learning_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->timestamp('attendance_completed_at')->nullable();
            $table->timestamp('pretest_completed_at')->nullable();
            $table->timestamp('material_completed_at')->nullable();
            $table->timestamp('posttest_completed_at')->nullable();
            $table->timestamp('evaluation_submitted_at')->nullable();
            $table->timestamps();

            $table->unique(['peserta_id', 'kelas_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_progress');
    }
};
