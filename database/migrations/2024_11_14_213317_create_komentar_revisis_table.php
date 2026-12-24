<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKomentarRevisisTable extends Migration
{
    public function up()
    {
        Schema::create('komentar_revisis', function (Blueprint $table) {
            $table->id();
            // Foreign key untuk bimbingan_id
            $table->foreignId('bimbingan_id')
                ->constrained('bimbingans') // Pastikan nama tabel 'bimbingans' sudah benar
                ->onDelete('cascade');
            
            // Foreign key untuk dosen_id
            $table->foreignId('dosen_id')
                ->constrained('dosens') // Pastikan nama tabel 'dosens' sudah benar
                ->onDelete('cascade');
            
            $table->text('komentar');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('komentar_revisis');
    }
}
