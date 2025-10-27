<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Recipient;
use Faker\Factory as Faker;

class RecipientSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 1; $i <= 20; $i++) {
            Recipient::create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'status' => true,
            ]);
        }
    }
}
