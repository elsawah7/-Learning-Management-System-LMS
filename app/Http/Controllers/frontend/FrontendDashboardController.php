<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\InfoBox;
use App\Services\SliderService;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseLecture;
use App\Models\CourseSection;
use Illuminate\Support\Facades\Auth;

class FrontendDashboardController extends Controller
{
    protected $sliderService;
    public function __construct(SliderService $sliderService)
    {
        $this->sliderService = $sliderService;
    }
    public function home()
    {
        $sliders = $this->sliderService->getAllSliders();
        $all_Info = InfoBox::all();
        $categories = Category::inRandomOrder()->limit(6)->get();
        $all_categories = Category::all();
        $course_categories = Category::with('courses', 'courses.user', 'courses.courseGoal')->get();
        return view('frontend.index', compact('sliders', 'all_Info', 'categories', 'all_categories', 'course_categories', 'categories'));
    }

    public function View($slug)
    {
        $course = Course::where('course_name_slug', $slug)->with('category', 'subcategory', 'user', 'courseGoal')->first();
        $all_categories = Category::orderBy('name', 'ASC')->get();
        $course_content = CourseSection::where('course_id', $course->id)->with('lectures')->get();
        $total_lectures = CourseLecture::where('course_id', $course->id)->count();
        //get the currently authanticated user id
        $userId = Auth::id();

        $similar_courses = Course::where('category_id', $course->category_id)->where('id', '!=', $course->id)->with('user')->get();

        $total_minutes = CourseLecture::where('course_id', $course->id)->sum('duration');
        $hours = floor($total_minutes / 60);
        $minutes = floor($total_minutes % 60);
        $seconds = round(($total_minutes - floor($total_minutes)) * 60);
        $total_lecture_duration = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

        $more_course_instructor = Course::where('instructor_id', $course->instructor_id)->where('id', '!=', $course->id)->with('user')->get();
        return view('frontend.pages.course-details.index', compact('course', 'course_content', 'total_lectures', 'userId', 'similar_courses', 'more_course_instructor', 'all_categories', 'total_lecture_duration'));
    }
}
