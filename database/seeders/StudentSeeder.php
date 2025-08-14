<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $students = Student::factory()->count(50)->create();

        foreach ($students as $student) {
            $user = $student->user;
            $user->assignRole('etudiant');
        }
    }
}
