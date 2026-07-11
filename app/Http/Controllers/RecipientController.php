<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportRecipientsRequest;
use App\Models\Campaign;
use App\Services\CsvImportService;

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
            ->route('campaigns.index')
            ->with(
                'success',
                'Recipients imported successfully.'
            );
    }
}