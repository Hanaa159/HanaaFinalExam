<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['upload_content', 'enroll_course', 'submit_assignment'] as $name) {
            Permission::firstOrCreate(['name' => $name]);
        }
    }
}
