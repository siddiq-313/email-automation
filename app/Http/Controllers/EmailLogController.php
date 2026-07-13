<?php

namespace App\Http\Controllers;

use App\Models\EmailLog;
use Illuminate\Http\Request;

class EmailLogController extends Controller
{
    /**
     * Display a listing of the email logs.
     */
    public function __invoke()
    {
        $logs = EmailLog::with(['campaign', 'recipient', 'sender'])
            ->latest()
            ->paginate(20);

        return view('logs.index', compact('logs'));
    }
}
