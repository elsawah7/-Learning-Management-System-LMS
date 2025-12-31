<?php

namespace App\Repositories;

use App\Models\User;

use Illuminate\Support\Facades\Auth;

use App\Traits\FileUploadTrait;

class ProfileRepository
{

    use FileUploadTrait;

    public function findProfile()
    {
        // Logic to find and return the profile from the database
        // This is a placeholder implementation
        $user_id = Auth::user()->id;
        return User::where('id', $user_id)->first();
    }


    public function creatOrUpdateProfile($data, $photo)
    {
        // Logic to create or update the profile in the database
        // This is a placeholder implementation
        $profile = $this->findProfile();

        // Handle photo upload 
        if ($photo) {
            $data['photo'] = $this->uploadFile($photo, 'user', $profile->photo);
        }

        $profile->update($data);
        return $profile;
    }
}
