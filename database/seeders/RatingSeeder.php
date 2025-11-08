<?php

namespace Database\Seeders;

use App\Models\Rating;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $batchSize = 1000;
        $timestamp = date('Y-m-d H:i:s');

        echo "Seeding 500,000 ratings...\n";

        for ($i = 0; $i < 500000; $i++) {
            $ratings[] = [
                'book_id' => rand(1, 100000),
                'rating' => rand(1, 10),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];

            // Insert in batches and clear memory
            if (count($ratings) >= $batchSize) {
                DB::table('ratings')->insert($ratings);
                unset($ratings);
                $ratings = [];
                
                if (($i + 1) % 50000 == 0) {
                    echo "Inserted " . ($i + 1) . " ratings\n";
                    gc_collect_cycles(); // Force garbage collection
                }
            }
        }

        // Insert remaining ratings
        if (!empty($ratings)) {
            DB::table('ratings')->insert($ratings);
            unset($ratings);
        }

        echo "Ratings seeding completed!\n";
    }
}
