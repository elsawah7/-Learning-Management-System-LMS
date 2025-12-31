<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\LectureRequest;
use App\Models\CourseLecture;
use Illuminate\Http\Request;
use App\Services\LectureService;


class LectureController extends Controller
{
    protected $lectureService;

    public function __construct(LectureService $lectureService)
    {
        $this->lectureService = $lectureService;
    }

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

    /*************  ✨ Windsurf Command 🌟  *************/
    /**
     * Store a newly created resource in storage.
     *
     * @param  LectureRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LectureRequest $request)
    {
        $lectureData = $request->validated();
        $this->lectureService->createLecture($lectureData);
        return redirect()->back()->with('success', 'Lecture created successfully');
    }
    /*******  7be70a81-0590-4210-8cec-f85051ba0f4e  *******/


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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LectureRequest $request, string $id)
    {
        $lectureData = $request->validated();
        $this->lectureService->updateLecture($lectureData, $id);
        return redirect()->back()->with('success', 'Lecture updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lecture = CourseLecture::findOrFail($id);
        $lecture->delete();
        return redirect()->back()->with('success', 'Lecture deleted successfully');
    }
}
