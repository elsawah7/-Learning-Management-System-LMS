<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    public function googleLogin()
    {
        return Socialite::driver('google')->redirect();
    }

    public function googleAuthentication()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $user = User::where('email', $googleUser->email)->first();

            if (!$user) {
                // create a new user
                $nameParts = explode(' ', $googleUser->name, 2);
                $firstName = $nameParts[0] ?? $googleUser->name;
                $lastName = $nameParts[1] ?? '';

                $user = User::create([
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'password' => Hash::make('password'),
                    'role' => 'user',
                ]);
            }
            //user session
            Auth::login($user);

            return redirect()->route('user.dashboard');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Google Authentication Failed');
        }
    }
}
