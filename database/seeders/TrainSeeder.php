<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Train;


class TrainSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 50; $i++) {
            Train::create([
                'azienda' => fake()->company(),
                'stazione_partenza' => fake()->city(),
                'stazione_arrivo' => fake()->city(),
                'orario_partenza' => fake()->dateTimeBetween('now', '+3 days'),
                'orario_arrivo' => fake()->dateTimeBetween('+3 days', '+5 days'),
                'codice_treno' => fake()->bothify('TR###'),
                'numero_carrozze' => fake()->numberBetween(5, 15),
                'in_orario' => fake()->boolean(),
                'cancellato' => fake()->boolean(),
            ]);
        }
    }
}
