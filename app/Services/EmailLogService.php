<?php

namespace App\Services;

use App\Models\EmailLog;
use App\Models\Recipient;

class EmailLogService
{
    public function success(Recipient $recipient)
    {
        EmailLog::create([

            'campaign_id' => $recipient->campaign_id,

            'recipient_id' => $recipient->id,

            'sender_email_id' => $recipient->sender_email_id,

            'status' => 'success',

            'sent_at' => now(),

        ]);
    }

    public function failed(
        Recipient $recipient,
        string $error
    )
    {
        EmailLog::create([

            'campaign_id' => $recipient->campaign_id,

            'recipient_id' => $recipient->id,

            'sender_email_id' => $recipient->sender_email_id,

            'status' => 'failed',

            'error' => $error,

            'sent_at' => now(),

        ]);
    }
}