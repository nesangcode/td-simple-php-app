<?php

namespace Database\Seeders;

use App\Models\BookCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class BookCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $batchSize = 300;
        $timestamp = date('Y-m-d H:i:s');
        $categories = [];

        echo "Seeding 3,000 book categories...\n";

        for ($i = 0; $i < 3000; $i++) {
            $categories[] = [
                'name' => $faker->words(2, true),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];

            // Insert in batches
            if (count($categories) >= $batchSize) {
                DB::table('book_categories')->insert($categories);
                unset($categories);
                $categories = [];
            }
        }

        // Insert remaining categories
        if (!empty($categories)) {
            DB::table('book_categories')->insert($categories);
            unset($categories);
        }

        echo "Book categories seeding completed!\n";
    }
}
