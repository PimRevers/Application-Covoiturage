<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Campuse;
use Illuminate\Database\Seeder;

class CampusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Campuse::factory()->count(10)
            ->has(\App\Models\Employe::factory()->count(rand(0, 4)))
            ->create();
    }
}
