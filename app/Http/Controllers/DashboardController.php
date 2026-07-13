<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\SenderEmail;
use App\Models\Recipient;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('layouts.dashboard', [
            'campaignsCount' => Campaign::count(),
            'sendersCount' => SenderEmail::count(),
            'activeSendersCount' => SenderEmail::where('is_active', true)->count(),
            'pendingCount' => Recipient::where('status', 'pending')->count(),
            'sentCount' => Recipient::where('status', 'sent')->count(),
            'failedCount' => Recipient::where('status', 'failed')->count(),
            'processingCount' => Recipient::where('status', 'processing')->count(),
        ]);
    }
}
