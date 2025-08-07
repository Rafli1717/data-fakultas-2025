<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FacultieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Example data for faculties
        $faculties = [
            ['name' => 'Faculty of Science'],
            ['name' => 'Faculty of Engineering'],
            ['name' => 'Faculty of Arts'],
            ['name' => 'Faculty of Medicine'],
        ];

        foreach ($faculties as $facultie) {
            \App\Models\Facultie::create($facultie);
        }
    }
}
