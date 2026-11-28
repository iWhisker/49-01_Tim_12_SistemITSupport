<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tabel_gangguan')) {
            Schema::create('tabel_gangguan', function (Blueprint $table) {
                $table->id();
                $table->string('jenis_gangguan', 150);
                $table->string('kategori', 50);
                $table->string('tingkat_prioritas', 20);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_gangguan');
    }
};
