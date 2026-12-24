<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Data referensi bab (Bab 1 - Bab 5)
        $this->call(BabSeeder::class);

        // Akun login: mahasiswa, dosen, admin (lihat DummyUsersSeeder)
        $this->call(DummyUsersSeeder::class);

        // Data dosen
        $this->call(DosenSeeder::class);
    }
}
