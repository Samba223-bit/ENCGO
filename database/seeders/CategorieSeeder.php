<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Fournitures de bureau', 'Matériel informatique', 'Mobilier', 'Papeterie'];
        foreach ($categories as $nom) {
            \App\Models\Categorie::create(['nom' => $nom]);
        }
    }
}
