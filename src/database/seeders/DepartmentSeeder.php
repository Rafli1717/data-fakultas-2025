<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Example data for departments
        $departments = [
            ['name' => 'Computer Science', 'facultie_id' => 1],
            ['name' => 'Mechanical Engineering', 'facultie_id' => 1],
            ['name' => 'Civil Engineering', 'facultie_id' => 2],
            ['name' => 'Electrical Engineering', 'facultie_id' => 2],
        ];

        foreach ($departments as $department) {
            \App\Models\Department::create($department);
        }
    }
}
