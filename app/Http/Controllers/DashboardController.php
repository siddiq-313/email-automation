<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\SenderEmail;

class DashboardController extends Controller
{

    public function __invoke()
    {
        return view('layouts.dashboard', [
            'campaigns' => Campaign::count(),
            'senders' => SenderEmail::count(),
        ]);
    }
}
