<?php

namespace Database\Seeders;

use App\Models\Campuse;
use App\Models\Employe;
use Illuminate\Database\Seeder;

class FrequenteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $campusIds = Campuse::query()->pluck('id');
        $maxCampus = min(1, $campusIds->count());

        if ($maxCampus === 0) {
            return;
        }

        Employe::query()->each(function (Employe $employe) use ($campusIds, $maxCampus): void {
            $employe->campuses()->syncWithoutDetaching(
                $campusIds->random($maxCampus)->all()
            );
        });
    }
}
