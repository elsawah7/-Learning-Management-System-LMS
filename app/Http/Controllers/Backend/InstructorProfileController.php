<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\PasswordUpdateRequest;
use Illuminate\Http\Request;
use App\Http\Requests\ProfileRequest;
use App\Services\ProfileService;
use App\Services\PasswordUpdateService;

class InstructorProfileController extends Controller
{
    protected $profileService, $passwordUpdateService;
    public function __construct(ProfileService  $profileService, PasswordUpdateService $passwordUpdateService)
    {
        $this->profileService = $profileService;
        $this->passwordUpdateService = $passwordUpdateService;
    }
    public function Profile()
    {
        return view('Backend.Instructor.profile.index');
    }

    public function profileStore(ProfileRequest $request)
    {
        //pass data and photo to service
        $this->profileService->saveProfile($request->validated(), $request->file('photo'));
        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function Settings()
    {
        return view('Backend.Instructor.profile.setting');
    }
    public function PasswordUpdate(PasswordUpdateRequest $request)
    {
        $this->passwordUpdateService->updatePassword($request->validated());
        return redirect()->back()->with('success', ' Password updated successfully.');
    }
}
