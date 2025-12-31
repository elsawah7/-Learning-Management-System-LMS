<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class AdminInstructorController extends Controller
{
    public function index()
    {
        $instructors = User::where('role', 'instructor')->latest()->get();
        return view('backend.admin.instructor.index', compact('instructors'));
    }
    public function updateStatus(Request $request)
    {
        $instructor = User::find($request->user_id);
        if ($instructor) {
            $instructor->status = $request->status;
            $instructor->save();
            return response()->json(['success' => true, 'message' => 'Status updated successfully']);
        }
        return response()->json(['success' => false, 'message' => 'Instructor not found']);
    }
    public function activeInstructor()
    {
        $instructors = User::where('role', 'instructor')->where('status', '=', '1')->latest()->get();



        return view('backend.admin.instructor.active', compact('instructors'));
    }
}
