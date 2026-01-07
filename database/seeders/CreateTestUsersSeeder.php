<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateTestUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un utilisateur admin
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@centre-sante.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Créer un utilisateur employé
        User::create([
            'name' => 'Employé Test',
            'email' => 'employe@centre-sante.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
        ]);

        $this->command->info('Utilisateurs de test créés avec succès !');
        $this->command->info('Admin: admin@centre-sante.com / password');
        $this->command->info('Employé: employe@centre-sante.com / password');
    }
}
