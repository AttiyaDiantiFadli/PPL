<?php

use App\Models\Skripsi;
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
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['Seminar Proposal', 'Seminar Hasil', 'Sidang Skripsi', 'Uji Kompetensi']);
            $table->datetime('tanggal');
            $table->foreignId('penguji_id')->nullable()->constrained('dosens')->cascadeOnDelete();
            $table->foreignId('penguji2_id')->nullable()->constrained('dosens')->cascadeOnDelete();
            $table->foreignId('penguji3_id')->nullable()->constrained('dosens')->cascadeOnDelete();
            $table->foreignId('skripsi_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            if (Schema::hasColumn('jadwals', 'penguji1_id')) {
                $table->dropForeign(['penguji_id']);
            }
            if (Schema::hasColumn('jadwals', 'penguji2_id')) {
                $table->dropForeign(['penguji2_id']);
            }
            if (Schema::hasColumn('jadwals', 'penguji3_id')) {
                $table->dropForeign(['penguji3_id']);
            }
        });
        
        Schema::dropIfExists('jadwals');
    }
};
