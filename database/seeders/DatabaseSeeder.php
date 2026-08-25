<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Departments used across the seeded faculty
    private const DEPARTMENTS = [
        'Information Technology',
        'Computer Science',
        'Information Systems',
        'Mathematics',
        'English',
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedUsers();
        $this->seedDepartmentHeads();
        $this->seedFacultyWithClasses();
        $this->seedTeachersWithoutStudents();
        $this->seedFreshmanBatch();
        $this->seedGraduatingClass();

        $this->report();
    }

    // Known accounts for logging in through Postman (password: password)
    private function seedUsers(): void
    {
        $accounts = [
            ['name' => 'Test User', 'email' => 'test@example.com'],
            ['name' => 'Admin User', 'email' => 'admin@example.com'],
            ['name' => 'Registrar', 'email' => 'registrar@example.com'],
        ];

        foreach ($accounts as $account) {
            User::factory()->create($account);
        }

        // Extra accounts so the /api/user list is not too short
        User::factory(10)->create();
    }

    // One veteran head per department, each handling a big class
    private function seedDepartmentHeads(): void
    {
        foreach (self::DEPARTMENTS as $department) {
            Teacher::factory()
                ->veteran()
                ->department($department)
                ->has(Student::factory()->count(12))
                ->create();
        }
    }

    // Regular faculty, each with a different class size
    private function seedFacultyWithClasses(): void
    {
        Teacher::factory(15)
            ->create()
            ->each(function (Teacher $teacher) {
                Student::factory()
                    ->count(fake()->numberBetween(5, 10))
                    ->for($teacher)
                    ->create();
            });
    }

    // Teachers with an empty class, useful for testing empty relationships
    private function seedTeachersWithoutStudents(): void
    {
        Teacher::factory(3)
            ->newHire()
            ->create();
    }

    // Incoming first year students grouped per course
    private function seedFreshmanBatch(): void
    {
        $courses = ['BSIT', 'BSCS', 'BSIS', 'BSEMC'];

        foreach ($courses as $course) {
            Teacher::factory()
                ->department('Information Technology')
                ->has(
                    Student::factory()
                        ->count(8)
                        ->freshman()
                        ->course($course)
                )
                ->create();
        }
    }

    // Graduating students under a single adviser
    private function seedGraduatingClass(): void
    {
        Teacher::factory()
            ->veteran()
            ->department('Computer Science')
            ->has(
                Student::factory()
                    ->count(20)
                    ->senior()
            )
            ->create();
    }

    // Print the totals so you know what to expect in Postman
    private function report(): void
    {
        $this->command->info('Users:    '.User::count());
        $this->command->info('Teachers: '.Teacher::count());
        $this->command->info('Students: '.Student::count());
    }
}
