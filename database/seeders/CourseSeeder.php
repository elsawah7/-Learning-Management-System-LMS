<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first user as instructor
        $instructor = User::first();

        if (!$instructor) {
            // Create a dummy instructor if none exists
            $instructor = User::create([
                'first_name' => 'Test',
                'last_name' => 'Instructor',
                'name' => 'Test Instructor',
                'email' => 'instructor@example.com',
                'password' => bcrypt('password'),
                'role' => 'instructor',
            ]);
        }

        $courses = [
            [
                'category_id' => 1, // Programming
                'subcategory_id' => 1, // Assuming first subcategory
                'instructor_id' => $instructor->id,
                'course_image' => 'course/default.jpg',
                'course_name' => 'Introduction to Laravel',
                'course_title' => 'Learn Laravel from Scratch',
                'course_name_slug' => 'introduction-to-laravel',
                'description' => 'A comprehensive course on Laravel framework.',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', // Sample YouTube URL
                'label' => 'Beginner',
                'resources' => 'Source Code',
                'certificate' => 'Yes',
                'selling_price' => 99,
                'discount_price' => 79,
                'prerequisites' => 'Basic PHP knowledge',
                'best_seller' => '1',
                'featured' => '1',
                'highest_rated' => '1',
                'status' => 1,
            ],
        ];

        foreach ($courses as $course) {
            DB::table('courses')->updateOrInsert(
                ['course_name_slug' => $course['course_name_slug']],
                $course + ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
