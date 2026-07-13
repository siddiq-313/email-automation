<?php

namespace App\Mail;

use App\Models\Campaign;
use App\Models\Recipient;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CampaignMail extends Mailable
{
    use Queueable, SerializesModels;

    public Campaign $campaign;
    public Recipient $recipient;

    public function __construct(Campaign $campaign, Recipient $recipient)
    {
        $this->campaign = $campaign;
        $this->recipient = $recipient;
    }

    public function build()
    {
        $subject = str_replace('{email}', $this->recipient->email, $this->campaign->subject);
        $body = str_replace('{email}', $this->recipient->email, $this->campaign->body);

        return $this->subject($subject)
            ->view('emails.campaign', [
                'body' => $body,
            ]);
    }
}
