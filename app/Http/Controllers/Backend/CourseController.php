<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Category;
use App\Models\CourseGoal;
use App\Models\SubCategory;
use App\Services\CourseService;

class CourseController extends Controller
{

    protected $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $instructor_id = Auth::user()->id;
        $courses = $this->courseService->getAllCourses()->where('instructor_id', $instructor_id);
        return view('backend.instructor.course.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name', 'ASC')->get();
        $subcategories = SubCategory::orderBy('name', 'ASC')->get();
        return view('backend.instructor.course.create', compact('categories', 'subcategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CourseRequest $request)
    {
        $validated = $request->validated();
        $course = $this->courseService->saveCourse($request->validated(), $request->file('course_image'));
        if (!empty($validated['course_goals'])) {
            $this->courseService->saveCourseGoals($course->id, $validated['course_goals']);
        }
        return redirect()->back()->with('success', 'Course created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $categories = Category::orderBy('name', 'ASC')->get();
        $subcategories = SubCategory::orderBy('name', 'ASC')->get();
        $course = $this->courseService->findCourseById($id);
        $course_goals = CourseGoal::where('course_id', $id)->get();
        return view('backend.instructor.course.edit', compact('course', 'categories', 'subcategories', 'course_goals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourseRequest $request, string $id)
    {
        $validated = $request->validated();
        $course = $this->courseService->updateCourse($id, $validated, $request->file('course_image'));
        if (!empty($validated['course_goals'])) {
            $this->courseService->updateCourseGoals($course->id, $request->course_goals);
        }
        return redirect()->back()->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->courseService->deleteCourse($id);
        return redirect()->back()->with('success', 'Course deleted successfully.');
    }
}
