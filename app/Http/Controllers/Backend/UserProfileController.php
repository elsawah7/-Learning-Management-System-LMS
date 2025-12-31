<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Requests\ProfileRequest;
use App\Services\PasswordUpdateService;
use App\Services\ProfileService;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{

    protected $profileService, $passwordService;
    public function __construct(ProfileService $profileService, PasswordUpdateService $passwordService)
    {
        $this->profileService = $profileService;
        $this->passwordService = $passwordService;
    }
    public function Index()
    {
        return view('backend.user.profile.index');
    }
    public function profileStore(ProfileRequest $request)
    {
        $dataValidated = $request->validated();
        $this->profileService->saveProfile($dataValidated, $request->file('photo'));
        return redirect()->back()->with('success', 'Profile updated successfully');
    }
    public function PasswordUpdate(PasswordUpdateRequest $request)
    {

        $this->passwordService->updatePassword($request->validated());
        return redirect()->back()->with('success', 'Password updated successfully');
    }
}
