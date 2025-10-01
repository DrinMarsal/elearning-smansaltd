<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->string('file_name'); // nama asli file
            $table->string('file_path'); // lokasi penyimpanan
            $table->string('file_type')->nullable(); // pdf, docx, jpg, dll
            $table->integer('file_size')->nullable(); // dalam KB
            $table->morphs('attachable'); // polymorphic: bisa Materi, Tugas, dll

            $table->foreignId('uploader_id') // siapa yang upload
                ->constrained('users')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
