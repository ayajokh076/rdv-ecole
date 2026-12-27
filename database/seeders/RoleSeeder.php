<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Etudiant',
                'description' => 'Utilisateur étudiant',
            ],
            [
                'name' => 'Professeur',
                'description' => 'Utilisateur professeur',
            ],
            [
                'name' => 'Admin',
                'description' => 'Administrateur de la plateforme',
            ],
            [
                'name' => 'Super Admin',
                'description' => 'Administrateur principal de la plateforme',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name']],
                ['description' => $role['description']]
            );
        }
    }
}
