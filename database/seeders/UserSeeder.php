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
    // Créer le Gestionnaire
    \App\Models\User::create([
        'name' => 'Gestionnaire ISI',
        'email' => 'admin@isiburger.sn',
        'password' => bcrypt('password'),
        'role' => 'gestionnaire',
    ]);

    // Créer un Client de test
    \App\Models\User::create([
        'name' => 'Client Test',
        'email' => 'client@gmail.com',
        'password' => bcrypt('password'),
        'role' => 'client',
    ]);
}
}
