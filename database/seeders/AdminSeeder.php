<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Utilisateur::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nom' => 'Admin par défaut',
                'mot_de_passe' => \Illuminate\Support\Facades\Hash::make('12345678'),
                'role' => 'admin',
                'service_id' => null,
            ]
        );
    }
}
