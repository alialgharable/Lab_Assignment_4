<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Recipe;
use Faker\Factory as Faker;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        for ($i = 0; $i < 10; $i++) {
            Recipe::create([
                'Name' => $faker->words(3, true),
                'Description' => $faker->sentence(),
                'Ingredients' => $faker->paragraph(),
                'Instructions' => $faker->paragraph(),

            ]);
        }
    }
}
