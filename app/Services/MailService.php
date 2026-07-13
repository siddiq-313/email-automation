<?php

namespace App\Services;

use App\Mail\CampaignMail;
use App\Models\Recipient;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;

class MailService
{
    public function send(Recipient $recipient): void
    {
        $sender = $recipient->sender;

        /*
        |--------------------------------------------------------------------------
        | Configure SMTP Dynamically
        |--------------------------------------------------------------------------
        */

        Config::set('mail.default', 'smtp');

        Config::set('mail.mailers.smtp.host', 'smtp.gmail.com');

        Config::set('mail.mailers.smtp.port', 587);

        Config::set('mail.mailers.smtp.encryption', 'tls');

        Config::set('mail.mailers.smtp.username', $sender->email);

        Config::set('mail.mailers.smtp.password', $sender->app_password);

        Config::set('mail.from.address', $sender->email);

        Config::set('mail.from.name', $sender->name);

        // Purge the SMTP mailer to force Laravel to resolve it using the new config values
        Mail::purge('smtp');

        /*
        |--------------------------------------------------------------------------
        | Send Mail
        |--------------------------------------------------------------------------
        |
        */

        Mail::to($recipient->email)
            ->send(
                new CampaignMail(
                    $recipient->campaign,
                    $recipient
                )
            );
    }
}