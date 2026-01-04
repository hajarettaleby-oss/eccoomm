<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Faker\Factory as Faker;
class prod extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $categories = Category::pluck('id')->toArray();

        for ($i = 0; $i < 10; $i++) {
            Product::create([
                'name'            => $faker->word(),
                'description'     => $faker->text(100),
                'production_date' => $faker->date(),
                'type'            => $faker->randomElement(['W', 'U']),
                'price'           => $faker->numberBetween(10, 100),
                'picture'         => null, 
                'cat_id'          => $faker->randomElement($categories),
            ]);
        }
    }
    }

