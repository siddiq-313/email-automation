<?php

namespace App\Services;

use App\Jobs\SendEmailJob;
use App\Models\Campaign;
use App\Models\Recipient;

class CampaignSchedulerService
{
    public function run(): void
    {
        $campaigns = Campaign::query()
            ->where('status', 'running')
            ->whereNotNull('next_send_at')
            ->where('next_send_at', '<=', now())
            ->get();

        foreach ($campaigns as $campaign) {

            /*
            |--------------------------------------------------------------------------
            | Find Next Recipient
            |--------------------------------------------------------------------------
            */

            $recipient = Recipient::query()
                ->where('campaign_id', $campaign->id)
                ->where('status', 'pending')
                ->where('id', '>', $campaign->last_processed_recipient_id)
                ->orderBy('id')
                ->first();

            /*
            |--------------------------------------------------------------------------
            | Campaign Finished
            |--------------------------------------------------------------------------
            */

            if (! $recipient) {

                $campaign->update([

                    'status' => 'completed',

                    'completed_at' => now(),

                    'next_send_at' => null,

                ]);

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Dispatch Job
            |--------------------------------------------------------------------------
            */

            SendEmailJob::dispatch($recipient->id);

            /*
            |--------------------------------------------------------------------------
            | Update Campaign
            |--------------------------------------------------------------------------
            */

            $campaign->update([

                'last_processed_recipient_id' => $recipient->id,

                'next_send_at' => now()->addMinutes(
                    $campaign->interval_minutes
                ),

            ]);
        }
    }
}