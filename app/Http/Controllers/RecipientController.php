<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportRecipientsRequest;
use App\Models\Campaign;
use App\Services\CsvImportService;
use Illuminate\Http\RedirectResponse;

class RecipientController extends Controller
{
    public function index(Campaign $campaign)
    {
        $recipients = $campaign
            ->recipients()
            ->latest()
            ->paginate(20);

        return view(
            'recipients.index',
            compact(
                'campaign',
                'recipients'
            )
        );
    }

    public function create(Campaign $campaign)
    {
        return view('recipients.upload', compact('campaign'));
    }

    public function store(
        ImportRecipientsRequest $request,
        Campaign $campaign,
        CsvImportService $service
    ) {
        $service->import(
            $request->file('csv'),
            $campaign
        );

        return redirect()
            ->route('campaigns.recipients.index', $campaign)
            ->with(
                'success',
                'Recipients imported successfully.'
            );
    }

    /**
     * Delete all pending recipients from a draft campaign.
     * Only allowed when the campaign is in draft status.
     */
    public function clearRecipients(Campaign $campaign): RedirectResponse
    {
        if ($campaign->status !== 'draft') {
            return back()->with(
                'error',
                'Recipients can only be cleared from a draft campaign.'
            );
        }

        $deleted = $campaign->recipients()->delete();

        // Reset recipient counters on the campaign
        $campaign->update([
            'total_recipients' => 0,
            'sent_count' => 0,
            'failed_count' => 0,
        ]);

        return redirect()
            ->route('campaigns.recipients.index', $campaign)
            ->with(
                'success',
                "{$deleted} recipient(s) removed successfully."
            );
    }
}