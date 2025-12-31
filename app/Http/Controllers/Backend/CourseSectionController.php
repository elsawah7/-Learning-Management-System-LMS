<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Models\CourseSection;

class CourseSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // تحقق من البيانات
            $request->validate([
                'section_title' => 'required|string|max:255',
            ]);

            // تأكد من وجود course_id
            if (!$request->has('course_id')) {
                return redirect()->back()
                    ->with('error', 'Course ID is required')
                    ->withInput();
            }

            // أنشئ الـ Section باستخدام البيانات النظيفة
            $section = CourseSection::create([
                'course_id' => $request->course_id,
                'section_title' => $request->section_title,

            ]);

            \Log::info('Section created successfully:', ['id' => $section->id]);

            return redirect()->back()
                ->with('success', 'Section created successfully!')
                ->with('new_section_id', $section->id);
        } catch (\Exception $e) {
            \Log::error('Section creation failed: ' . $e->getMessage(), [
                'data' => $request->all()
            ]);

            return redirect()->back()
                ->with('error', 'Failed to create section: ' . $e->getMessage())
                ->withInput();
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course = Course::findOrFail($id);
        $course_wise_lectures = CourseSection::with('lectures')->where('course_id', $id)->get();
        return view('backend.instructor.course-section.index', compact('course', 'course_wise_lectures'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        CourseSection::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
}
