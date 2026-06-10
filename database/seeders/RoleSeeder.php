<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = Permission::pluck('id', 'name');

        $student = Role::firstOrCreate(['name' => 'student']);
        $student->permissions()->sync([
            $permissions['enroll_course'],
            $permissions['submit_assignment'],
        ]);

        $instructor = Role::firstOrCreate(['name' => 'instructor']);
        $instructor->permissions()->sync([
            $permissions['upload_content'],
        ]);

        $courseAdmin = Role::firstOrCreate(['name' => 'course_admin']);
        $courseAdmin->permissions()->sync($permissions->values()->all());
    }
}
