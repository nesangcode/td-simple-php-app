<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $batchSize = 100;
        $timestamp = date('Y-m-d H:i:s');
        $authors = [];

        echo "Seeding 1,000 authors...\n";

        for ($i = 0; $i < 1000; $i++) {
            $authors[] = [
                'name' => $faker->name(),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];

            // Insert in batches
            if (count($authors) >= $batchSize) {
                DB::table('authors')->insert($authors);
                unset($authors);
                $authors = [];
                echo "Inserted " . ($i + 1) . " authors\n";
            }
        }

        // Insert remaining authors
        if (!empty($authors)) {
            DB::table('authors')->insert($authors);
            unset($authors);
        }

        echo "Authors seeding completed!\n";
    }
}
