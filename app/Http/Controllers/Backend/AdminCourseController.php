<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class AdminCourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::latest()->with('user', 'category')->get();
        return view('backend.admin.course.index', compact('courses'));
    }

    /**
     * Update course status (AJAX).
     */
    public function courseStatus(Request $request)
    {
        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'status'    => 'required|in:0,1',
        ]);

        $course = Course::findOrFail($data['course_id']);
        $course->status = $data['status'];
        $course->save();

        return response()->json([]);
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course = Course::where('id', $id)->with('user', 'category', 'subcategory')->first();
        return view('backend.admin.course.show', compact('course'));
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
        //
    }
}
