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
        $handle = fopen($file->getRealPath(), 'r');
        if (! $handle) {
            throw new \Exception('Failed to open uploaded CSV file.');
        }

        $senders = SenderEmail::where('is_active', true)->get();
        if ($senders->isEmpty()) {
            fclose($handle);
            throw new \Exception('No active sender email found.');
        }

        // Clear existing pending recipients before importing new data.
        // This ensures re-uploading a CSV replaces the old list completely.
        $campaign->recipients()
            ->where('status', 'pending')
            ->delete();

        $emailCol = 0;
        $firstRow = fgetcsv($handle);
        $processFirstRow = false;

        if ($firstRow) {
            $foundEmailHeader = false;
            foreach ($firstRow as $idx => $val) {
                if (stripos(trim($val), 'email') !== false) {
                    $emailCol = $idx;
                    $foundEmailHeader = true;
                    break;
                }
            }

            if (! $foundEmailHeader) {
                $firstVal = trim($firstRow[0]);
                if (filter_var($firstVal, FILTER_VALIDATE_EMAIL)) {
                    $emailCol = 0;
                    $processFirstRow = true;
                }
            }
        }

        $index = 0;
        $scheduled = now();

        $processRow = function($row) use ($campaign, $senders, &$scheduled, &$index, $emailCol) {
            $email = isset($row[$emailCol]) ? trim($row[$emailCol]) : '';

            if (
                strtolower($email) === 'email' ||
                ! filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {
                return;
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

            $scheduled = \Carbon\Carbon::parse($scheduled)
                ->addMinutes($campaign->interval_minutes);

            $index++;
        };

        if ($processFirstRow && $firstRow) {
            $processRow($firstRow);
        }

        while (($row = fgetcsv($handle)) !== false) {
            $processRow($row);
        }

        fclose($handle);

        $campaign->update([
            'total_recipients' => $campaign->recipients()->count(),
        ]);
    }
}