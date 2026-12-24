<?php

namespace Database\Seeders;

use App\Models\Skripsi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkripsiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Data = [
        ];
        foreach ($Data as $key => $value) {
            Skripsi::create($value);
        }
    }
}
