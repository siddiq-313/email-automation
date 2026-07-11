<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\Recipient;
use App\Models\SenderEmail;
use Carbon\Carbon;

class CsvImportService
{
    public function import($file, Campaign $campaign)
    {
        $senders = SenderEmail::where('is_active', true)->get();

        if ($senders->isEmpty()) {
            throw new \Exception('No active sender email found.');
        }

        $handle = fopen($file->getRealPath(), 'r');

        $index = 0;

        $scheduled = now();

        while (($row = fgetcsv($handle)) !== false) {

            $email = trim($row[0]);

            if (
                strtolower($email) === 'email' ||
                ! filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {
                continue;
            }

            $sender = $senders[$index % $senders->count()];

            Recipient::updateOrCreate(

                [
                    'campaign_id' => $campaign->id,
                    'email' => $email,
                ],

                [
                    'sender_email_id' => $sender->id,

                    'scheduled_at' => $scheduled,

                    'status' => 'pending',
                ]

            );

            $scheduled = Carbon::parse($scheduled)
                ->addMinutes($campaign->interval_minutes);

            $index++;
        }

        fclose($handle);
    }
}