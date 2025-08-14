<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        // Admin
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@univ.edu',
        ]);
        $admin->assignRole('admin');

        // Comptable
        $comptable = User::factory()->create([
            'name' => 'Comptable',
            'email' => 'comptable@univ.edu',
        ]);
        $comptable->assignRole('comptable');

        // Enseignants
        $enseignants = User::factory()->count(5)->create();
        foreach ($enseignants as $enseignant) {
            $enseignant->assignRole('enseignant');
        }

        // Étudiants (seront créés avec StudentSeeder)

    }
}
