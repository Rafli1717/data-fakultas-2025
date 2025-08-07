<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LecturerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Example data for lecturers
        $lecturers = [
            ['name' => 'Dr. Alice Smith', 'department_id' => 1, 'registered_at' => now()],
            ['name' => 'Prof. Bob Johnson', 'department_id' => 2, 'registered_at' => now()],
            ['name' => 'Dr. Charlie Brown', 'department_id' => 3, 'registered_at' => now()],
            ['name' => 'Prof. Dana White', 'department_id' => 4, 'registered_at' => now()],
        ];

        foreach ($lecturers as $lecturer) {
            \App\Models\Lecturer::create($lecturer);
        }
    }
}
