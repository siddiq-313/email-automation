@extends('layouts.app')

@section('content')

<div class="grid grid-cols-4 gap-6">

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-gray-500">Sender Emails</h2>
        <p class="text-4xl font-bold mt-2">0</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-gray-500">Campaigns</h2>
        <p class="text-4xl font-bold mt-2">0</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-gray-500">Pending</h2>
        <p class="text-4xl font-bold mt-2">0</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-gray-500">Sent</h2>
        <p class="text-4xl font-bold mt-2">0</p>
    </div>

</div>

@endsection