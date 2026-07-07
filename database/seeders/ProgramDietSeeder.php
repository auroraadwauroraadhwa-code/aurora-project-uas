<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProgramDiet;

class ProgramDietSeeder extends Seeder
{
    public function run(): void
    {
        ProgramDiet::create([
            'nama_program' => 'Diet Defisit Kalori',
            'target' => 'Turun Berat Badan',
            'deskripsi' => 'Program untuk menurunkan berat badan.'
        ]);

        ProgramDiet::create([
            'nama_program' => 'High Protein',
            'target' => 'Naik Berat Badan',
            'deskripsi' => 'Program untuk menaikkan massa tubuh.'
        ]);

        ProgramDiet::create([
            'nama_program' => 'Healthy Lifestyle',
            'target' => 'Menjaga Berat Badan',
            'deskripsi' => 'Program menjaga berat badan ideal.'
        ]);
    }
}