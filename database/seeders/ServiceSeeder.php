<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = ['Scolarité', 'RH', 'Comptabilité', 'Direction', 'Informatique'];
        foreach ($services as $nom) {
            \App\Models\Service::create(['nom' => $nom]);
        }
    }
}
