<?php

use Illuminate\Database\Migrations\Migration;

/**
 * Migrasi ini sebelumnya mengubah kolom `semester` menjadi varchar(50)
 * menggunakan $table->string('semester', 50)->change(), yang membutuhkan
 * paket doctrine/dbal.
 *
 * Kolom `semester` sudah dibuat sebagai string (varchar 255) pada
 * create_mahasiswas_table, sehingga perubahan ini tidak lagi diperlukan.
 * Dibuat no-op agar `php artisan migrate` bisa berjalan tanpa doctrine/dbal.
 */
class ChangeSemesterColumnTypeInMahasiswasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // No-op: kolom `semester` sudah string sejak migrasi create_mahasiswas_table.
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        // No-op.
    }
}

