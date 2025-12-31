<?php

namespace App\Services;

use App\Repositories\ProfileRepository;

class ProfileService
{
    protected $profileRepository;
    public function __construct(ProfileRepository $profileRepository)
    {
        $this->profileRepository = $profileRepository;
    }

    public function saveProfile(array $data, $photo = null)
    {
        //call repository to save or update profile
        return $this->profileRepository->creatOrUpdateProfile($data, $photo);
    }
}
