<?php

namespace App\Providers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class MailConfigServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $mailConfig = \App\Models\Smtp::first();
        if ($mailConfig) {
            Config::set('mail.default', $mailConfig->mailer);
            Config::set('mail.mailers.smtp.host', $mailConfig->host);
            Config::set('mail.mailers.smtp.port', $mailConfig->port);
            Config::set('mail.mailers.smtp.username', $mailConfig->username);
            Config::set('mail.mailers.smtp.password', $mailConfig->password);
            Config::set('mail.mailers.smtp.encryption', $mailConfig->encryption);
            Config::set('mail.from.address', $mailConfig->from_address);
            Config::set('mail.from.name', env('MAIL_FROM_NAME', 'Example'));
        }
    }
}
