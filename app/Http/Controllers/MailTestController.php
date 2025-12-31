<?php

namespace App\Http\Controllers;

use App\Mail\TestSmtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;


class MailTestController extends Controller
{
    public function send()
    {
        Mail::to('test@mail.com')->send(new TestSmtpMail('zezo'));

        return 'Email sent (check Mailtrap)';
    }
}
