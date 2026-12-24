<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeSemesterColumnTypeInMahasiswasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            // Mengubah kolom 'semester' menjadi varchar dengan panjang 50
            $table->string('semester', 50)->change(); // Ubah 50 sesuai dengan panjang yang diinginkan
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            // Mengembalikan kolom 'semester' ke tipe sebelumnya, jika sebelumnya adalah 'string' tanpa panjang
            $table->string('semester')->change(); // Ubah sesuai dengan tipe sebelumnya jika perlu
        });
    }
}

