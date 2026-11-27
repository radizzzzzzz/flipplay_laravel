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
        // [Eloquent Relationship] Tabel pivot many-to-many antara media dan users
        Schema::create('media_user', function (Blueprint $table) {
            $table->id();
            // Foreign key ke tabel media & users; hapus otomatis jika data induk dihapus (cascadeOnDelete)
            $table->foreignId('media_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_user');
    }
};
