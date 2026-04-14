<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        
        //
        User::factory(10)->create();

            User::factory()->create([
                'name' => 'Maria',
                'email' => 'maria@example.com'
            ]);

            User::factory()->create([
                'name' => 'Mathias',
                'email' => 'mathias@example.com'
            ]);
            
            User::factory()->create([
                'name' => 'Jose',
                'email' => 'jose@example.com'
            ]);
            
            User::factory()->create([
                'name' => 'Sergio',
                'email' => 'sergio@example.com'
            ]);
            
            User::factory()->create([
                'name' => 'Yolanda',
                'email' => 'yolanda@example.com'
            ]);
            
            User::factory()->create([
                'name' => 'Daniela',
                'email' => 'daniela@example.com'
            ]);
            
            User::factory()->create([
                'name' => 'David',
                'email' => 'david@example.com'
            ]);
            
            User::factory()->create([
                'name' => 'Susana',
                'email' => 'susana@example.com'
            ]);
            
            User::factory()->create([
                'name' => 'Miguel',
                'email' => 'miguel@example.com'
            ]);
            
            User::factory()->create([
                'name' => 'Ita',
                'email' => 'ita@example.com'
            ]);

            
    }
}