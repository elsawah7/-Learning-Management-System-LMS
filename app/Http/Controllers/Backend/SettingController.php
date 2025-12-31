<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\GoogleRequest;
use App\Http\Requests\MailRequest;
use App\Http\Requests\StripeRequest;
use App\Models\Stripe;
use Illuminate\Http\Request;
use App\Models\Google;
use App\Models\Smtp;
use App\Models\Social;
use App\Models\User;

class SettingController extends Controller
{
    public function stripeSetting()
    {
        $stripeSetting = Stripe::first();
        return view('backend.admin.setting.stripe.index', compact('stripeSetting'));
    }

    public function stripeSettingUpdate(StripeRequest $request)
    {
        Stripe::updateOrCreate(
            ['id' => 1],
            $request->validated()
        );
        return redirect()->back()->with('success', 'Stripe Setting Updated Successfully');
    }
    public function googleSetting()
    {
        $google = Google::first();
        return view('backend.admin.setting.google.index', compact('google'));
    }
    public function googleSettingUpdate(GoogleRequest $request)
    {
        Google::updateOrCreate(
            ['id' => 1],
            $request->validated()
        );
        return redirect()->back()->with('success', 'Google Setting Updated Successfully');
    }

    public  function mailSetting()
    {
        $mailSetting = Smtp::first();
        return view('backend.admin.setting.mail.index', compact('mailSetting'));
    }

    public function mailSettingUpdate(MailRequest $request)
    {
        Smtp::updateOrCreate(
            ['id' => 1],
            $request->validated()
        );
        return redirect()->back()->with('success', 'Mail Setting Updated Successfully');
    }
   
}
