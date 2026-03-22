<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Employe::factory()->count(10)
            ->has(\App\Models\Voiture::factory()->count(rand(0, 2)))
            ->create();
    } 
}
