<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mata_pelajarans', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // contoh: "Matematika", "Fisika"
            $table->string('kode')->unique(); // contoh: "MTK10A"
            $table->foreignId('guru_id')->nullable()->constrained('users')->onDelete('set null'); // pengampu
            $table->timestamps();
        });

        Schema::create('mata_pelajaran_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('mata_pelajaran_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_pelajarans');
        Schema::dropIfExists('mata_pelajaran_user');
    }
};
