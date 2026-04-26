<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un admin
        User::create([
            'name' => 'Admin UREK',
            'email' => 'admin@urek.ma',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Créer un étudiant de test
        User::create([
            'name' => 'Ahmed Alaoui',
            'email' => 'ahmed@student.ma',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        // Créer 10 autres étudiants
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => 'Étudiant ' . $i,
                'email' => 'student' . $i . '@urek.ma',
                'password' => Hash::make('password123'),
                'role' => 'student',
            ]);
        }
    }
}
