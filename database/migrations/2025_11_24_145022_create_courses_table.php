<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('subcategory_id');
            $table->unsignedBigInteger('instructor_id');
            $table->string('course_image')->nullable();
            $table->string('course_name');
            $table->string('course_title');
            $table->string('course_name_slug')->unique();
            $table->longText('description');
            $table->string('video_url')->nullable();
            $table->string('label')->nullable();
            $table->string('resources')->nullable();
            $table->string('certificate')->nullable();

            $table->integer('selling_price')->nullable();
            $table->integer('discount_price')->nullable();

            $table->string('prerequisites')->nullable();
            $table->string('best_seller')->nullable();
            $table->string('featured')->nullable();

            $table->string('highest_rated')->nullable();
            $table->tinyInteger('status')->default(0)->comment('0=Inactive, 1=Active');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('subcategory_id')->references('id')->on('subcategories')->onDelete('cascade');
            $table->foreign('instructor_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
