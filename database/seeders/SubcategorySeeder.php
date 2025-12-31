<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubcategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('subcategories')->insert([
            [
                'category_id' => 1, // Programming
                'name' => 'Web Development',
                'slug' => 'web-development',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1, // Programming
                'name' => 'Mobile Development',
                'slug' => 'mobile-development',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2, // Design
                'name' => 'Graphic Design',
                'slug' => 'graphic-design',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2, // Design
                'name' => 'UI/UX Design',
                'slug' => 'ui-ux-design',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3, // Business
                'name' => 'Entrepreneurship',
                'slug' => 'entrepreneurship',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3, // Business
                'name' => 'Finance',
                'slug' => 'finance',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 4, // Marketing
                'name' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 4, // Marketing
                'name' => 'SEO',
                'slug' => 'seo',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
