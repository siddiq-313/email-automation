<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\Recipient;
use App\Models\SenderEmail;
use Illuminate\Support\Facades\DB;
use Exception;

class CampaignPreparationService
{
    /**
     * Prepare a campaign before starting.
     *
     * @throws Exception
     */
    public function prepare(Campaign $campaign): void
    {
        DB::transaction(function () use ($campaign) {

            /*
            |--------------------------------------------------------------------------
            | Get Active Sender Emails
            |--------------------------------------------------------------------------
            */

            $senders = SenderEmail::where('is_active', true)
                ->orderBy('id')
                ->get();

            if ($senders->isEmpty()) {
                throw new Exception('No active sender email found.');
            }

            /*
            |--------------------------------------------------------------------------
            | Get Campaign Recipients
            |--------------------------------------------------------------------------
            */

            $recipients = Recipient::where('campaign_id', $campaign->id)
                ->orderBy('id')
                ->get();

            if ($recipients->isEmpty()) {
                throw new Exception('This campaign has no recipients.');
            }

            /*
            |--------------------------------------------------------------------------
            | Assign Sender Emails
            |--------------------------------------------------------------------------
            */

            $scheduled = now();

            foreach ($recipients as $index => $recipient) {

                $sender = $senders[$index % $senders->count()];

                $recipient->update([
                    'sender_email_id' => $sender->id,
                    'scheduled_at' => $scheduled,
                    'status' => 'pending',
                    'attempts' => 0,
                    'error' => null,
                    'sent_at' => null,
                    'last_attempt_at' => null,
                ]);

                $scheduled = $scheduled->copy()->addMinutes($campaign->interval_minutes);
            }

            /*
            |--------------------------------------------------------------------------
            | Update Campaign
            |--------------------------------------------------------------------------
            */

            $campaign->update([

                'status' => 'ready',

                'total_recipients' => $recipients->count(),

                'current_recipient_index' => 0,

                'sent_count' => 0,

                'failed_count' => 0,

                'next_send_at' => now(),

                'last_processed_recipient_id' => 0,

                'started_at' => null,

                'completed_at' => null,

            ]);
        });
    }
}