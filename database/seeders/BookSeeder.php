<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $batchSize = 500;
        $timestamp = date('Y-m-d H:i:s');

        echo "Seeding 100,000 books...\n";

        for ($i = 0; $i < 100000; $i++) {
            $books[] = [
                'title' => $faker->sentence(3),
                'author_id' => rand(1, 1000),
                'category_id' => rand(1, 3000),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];

            // Insert in batches and clear memory
            if (count($books) >= $batchSize) {
                DB::table('books')->insert($books);
                unset($books);
                $books = [];
                
                if (($i + 1) % 10000 == 0) {
                    echo "Inserted " . ($i + 1) . " books\n";
                    gc_collect_cycles(); // Force garbage collection
                }
            }
        }

        // Insert remaining books
        if (!empty($books)) {
            DB::table('books')->insert($books);
            unset($books);
        }

        echo "Books seeding completed!\n";
    }
}
