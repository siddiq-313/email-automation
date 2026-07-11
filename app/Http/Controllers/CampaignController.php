<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Http\Requests\StoreCampaignRequest;
use App\Http\Requests\UpdateCampaignRequest;
use App\Services\CampaignPreparationService;
use Illuminate\Http\RedirectResponse;

class CampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $campaigns = Campaign::latest()->paginate(10);

        return view('campaigns.index', compact('campaigns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('campaigns.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCampaignRequest $request)
    {
        Campaign::create($request->validated());

        return redirect()
            ->route('campaigns.index')
            ->with('success', 'Campaign created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Campaign $campaign)
    {
        return view('campaigns.edit', compact('campaign'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCampaignRequest $request, Campaign $campaign)
    {
        $campaign->update($request->validated());

        return redirect()
            ->route('campaigns.index')
            ->with('success', 'Campaign updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Campaign $campaign)
    {
        $campaign->delete();

        return back()->with('success', 'Deleted.');
    }

    public function start(
        Campaign $campaign,
        CampaignPreparationService $preparationService
    ): RedirectResponse {

        if ($campaign->status !== 'draft') {

            return back()->with(
                'error',
                'Only draft campaigns can be started.'
            );
        }

        try {

            $preparationService->prepare($campaign);

            $campaign->update([

                'status' => 'running',

                'started_at' => now(),

            ]);

            return redirect()
                ->route('campaigns.index')
                ->with(
                    'success',
                    'Campaign started successfully.'
                );
        } catch (\Exception $exception) {

            return back()->with(
                'error',
                $exception->getMessage()
            );
        }
    }
}
