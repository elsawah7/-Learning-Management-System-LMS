<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use App\Http\Requests\PasswordUpdateRequest;
use App\Services\PasswordUpdateService;
use App\Services\ProfileService;
use App\Traits\FileUploadTrait;
use Illuminate\Http\Request;


class AdminProfileController extends Controller
{

    protected $profileService, $passwordUpdateService;

    public function __construct(ProfileService $profileService, PasswordUpdateService $passwordUpdateService)
    {
        $this->profileService = $profileService;
        $this->passwordUpdateService = $passwordUpdateService;
    }


    public function Profile()
    {
        return view('Backend.admin.profile.index');
    }

    public function profileStore(ProfileRequest $request)
    {
        $this->profileService->saveProfile($request->validated(), $request->file('photo'));
        return redirect()->back()->with('success', 'Profile updated successfully.');
    }



    public function Settings()
    {
        return view('Backend.admin.profile.setting');
    }

    public function PasswordUpdate(PasswordUpdateRequest $request)
    {
        $this->passwordUpdateService->updatePassword($request->validated());
        return redirect()->back()->with('success', ' Password updated successfully.');
    }
}
