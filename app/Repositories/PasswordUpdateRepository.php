<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PasswordUpdateRepository
{
    public function findProfile()
    {
        // Logic to find and return the profile from the database
        // This is a placeholder implementation
        $user_id = Auth::user()->id;
        return User::where('id', $user_id)->first();
    }
    public function updatePassword($data)
    {
        $user = $this->findProfile();
        // Update the password
        if (!Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Current password is incorrect.'
            ]);
        }
        $user->password = Hash::make($data['new_password']);
        $user->save();
        return $user;
    }
}
