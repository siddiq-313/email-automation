<?php

namespace App\Jobs;

use App\Models\Recipient;
use App\Services\EmailLogService;
use App\Services\MailService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $recipientId;
    public int $tries = 3;

    public function __construct(int $recipientId)
    {
        $this->recipientId = $recipientId;
    }

    public function handle(
        MailService $mailService,
        EmailLogService $emailLogService
    ): void {
        $recipient = Recipient::find($this->recipientId);

        if (! $recipient || ! $recipient->isPending()) {
            return;
        }

        $recipient->update([
            'status' => 'processing',
            'attempts' => $recipient->attempts + 1,
            'last_attempt_at' => now(),
            'error' => null,
        ]);

        try {
            $mailService->send($recipient);

            $recipient->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            $recipient->campaign->increment('sent_count');

            $emailLogService->success($recipient);
        } catch (Exception $exception) {
            $recipient->update([
                'status' => 'failed',
                'error' => $exception->getMessage(),
            ]);

            $recipient->campaign->increment('failed_count');

            $emailLogService->failed(
                $recipient,
                $exception->getMessage()
            );
        }
    }
}
