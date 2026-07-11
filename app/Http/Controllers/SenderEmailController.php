<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SenderEmail;
use App\Http\Requests\StoreSenderEmailRequest;
use App\Http\Requests\UpdateSenderEmailRequest;

class SenderEmailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $senders = SenderEmail::latest()->paginate(10);

        return view('sender-emails.index', compact('senders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('sender-emails.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSenderEmailRequest $request)
    {
        SenderEmail::create([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('sender-emails.index')
            ->with('success','Sender email added.');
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
    public function edit(SenderEmail $senderEmail)
    {
        return view('sender-emails.edit', compact('senderEmail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSenderEmailRequest $request, SenderEmail $senderEmail)
    {
        $senderEmail->update([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('sender-emails.index')
            ->with('success','Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SenderEmail $senderEmail)
    {
        $senderEmail->delete();

        return back()->with('success','Deleted.');
    }
}
