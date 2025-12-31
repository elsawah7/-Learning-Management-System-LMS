<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class InstructorAuth extends Middleware
{
    protected function redirectTo(Request $request)
    {
        if ($request->is('instructor/*')) {
            return route('instructor.login');
        }

        return route('login');
    }
}
