<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Service;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
            $this->call([
           
            
            // Then other seeders
            // RoleSeeder::class,
            // PermissionSeeder::class,
            // UserSeeder::class,
            UserSeeder::class,
            ServiceSeeder::class,
            CategorySeeder::class,
            ]); 
    }
}

