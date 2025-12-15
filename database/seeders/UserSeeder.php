<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $users = [
             [
            'name' => 'Michael Narh',
            'email' => 'admin@superlaxtech.com',
            'password' => 'passWord@123',
            ] , 
            [
            'name' => 'Emmanuel Agmortey',
            'email' => 'emmanuel@krispossghana.com',
            'password' => 'password',
            ] , 
            [
            'name' => 'User',
            'email' => 'user@krispossghana.com',
            'password' => 'password',
            ] 
 
        ];
        
        foreach ($users as $user) {
            \App\Models\User::factory()->create($user);
        }
    }
}




