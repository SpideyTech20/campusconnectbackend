<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'name' => 'Juan dela Cruz',
                'email' => 'juan@nemsu.edu.ph',
                'course' => 'BSCS',
                'year_level' => 2,
                'student_number' => '2024-00101',
            ],
            [
                'name' => 'Maria Santos',
                'email' => 'maria@nemsu.edu.ph',
                'course' => 'BSIT',
                'year_level' => 3,
                'student_number' => '2023-00202',
            ],
            [
                'name' => 'Pedro Reyes',
                'email' => 'pedro@nemsu.edu.ph',
                'course' => 'BSCS',
                'year_level' => 4,
                'student_number' => '2022-00303',
            ],
            [
                'name' => 'Ana Gonzales',
                'email' => 'ana@nemsu.edu.ph',
                'course' => 'BSIS',
                'year_level' => 1,
                'student_number' => '2025-00404',
            ],
            [
                'name' => 'Carlo Villanueva',
                'email' => 'carlo@nemsu.edu.ph',
                'course' => 'BSIT',
                'year_level' => 2,
                'student_number' => '2024-00505',
            ],
            [
                'name' => 'Elena Bautista',
                'email' => 'elena@nemsu.edu.ph',
                'course' => 'BSCS',
                'year_level' => 1,
                'student_number' => '2025-00606',
            ],
            [
                'name' => 'Marco Aquino',
                'email' => 'marco@nemsu.edu.ph',
                'course' => 'BSIT',
                'year_level' => 4,
                'student_number' => '2022-00707',
            ],
            [
                'name' => 'Sofia Mendoza',
                'email' => 'sofia@nemsu.edu.ph',
                'course' => 'BSIS',
                'year_level' => 3,
                'student_number' => '2023-00808',
            ],
            [
                'name' => 'Gabriel Torres',
                'email' => 'gabriel@nemsu.edu.ph',
                'course' => 'BSCS',
                'year_level' => 3,
                'student_number' => '2023-00909',
            ],
            [
                'name' => 'Camille Navarro',
                'email' => 'camille@nemsu.edu.ph',
                'course' => 'BSIT',
                'year_level' => 1,
                'student_number' => '2025-01010',
            ],
            [
                'name' => 'Rafael Ramos',
                'email' => 'rafael@nemsu.edu.ph',
                'course' => 'BSIS',
                'year_level' => 2,
                'student_number' => '2024-01111',
            ],
            [
                'name' => 'Patricia Lim',
                'email' => 'patricia@nemsu.edu.ph',
                'course' => 'BSCS',
                'year_level' => 4,
                'student_number' => '2022-01212',
            ],
            [
                'name' => 'Diego Castillo',
                'email' => 'diego@nemsu.edu.ph',
                'course' => 'BSIT',
                'year_level' => 2,
                'student_number' => '2024-01313',
            ],
            [
                'name' => 'Bianca Soriano',
                'email' => 'bianca@nemsu.edu.ph',
                'course' => 'BSIS',
                'year_level' => 4,
                'student_number' => '2022-01414',
            ],
            [
                'name' => 'Nathaniel Cruz',
                'email' => 'nathaniel@nemsu.edu.ph',
                'course' => 'BSCS',
                'year_level' => 1,
                'student_number' => '2025-01515',
            ],
        ];

        foreach ($students as $student) {
            Student::firstOrCreate(
                ['email' => $student['email']],
                $student
            );
        }

        $this->command?->info('Students seeded successfully.');
    }
}