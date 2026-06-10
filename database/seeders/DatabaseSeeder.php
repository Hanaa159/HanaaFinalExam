<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
        ]);

        $studentRole = Role::where('name', 'student')->first();

        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $testUser->roles()->attach($studentRole);

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'is_admin' => true,
        ]);

        $instructorRole = Role::where('name', 'instructor')->first();
        $courseAdminRole = Role::where('name', 'course_admin')->first();

        $instructor = User::factory()->create([
            'name' => 'Instructor User',
            'email' => 'instructor@example.com',
        ]);
        $instructor->roles()->attach($instructorRole);

        $courseAdmin = User::factory()->create([
            'name' => 'Course Admin User',
            'email' => 'courseadmin@example.com',
        ]);
        $courseAdmin->roles()->attach($courseAdminRole);

        Course::create([
            'title' => 'Introduction to Laravel',
            'description' => 'Learn the Laravel framework from scratch.',
            'user_id' => $instructor->id,
        ]);
    }
}
