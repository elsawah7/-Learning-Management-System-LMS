<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Programming',
                'slug' => 'programming',
                'image' => null,
            ],
            [
                'name' => 'Design',
                'slug' => 'design',
                'image' => null,
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'image' => null,
            ],
            [
                'name' => 'Marketing',
                'slug' => 'marketing',
                'image' => null,
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                $category + ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
