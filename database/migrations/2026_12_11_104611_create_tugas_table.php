<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration

{
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')           // kolom relasi ke tabel kategori
                  ->constrained('kategori')
                  ->cascadeOnDelete();
            $table->string('nama_tugas', 150);
            $table->string('deskripsi', 255);
            $table->string('deadline', 100);
            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};