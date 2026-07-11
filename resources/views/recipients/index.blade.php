@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-8">

    <div>

        <h1 class="text-3xl font-bold">

            Recipients

        </h1>

        <p class="text-gray-500">

            {{ $campaign->name }}

        </p>

    </div>

    <a
        href="{{ route('campaigns.recipients.create',$campaign) }}"
        class="bg-blue-600 text-white px-6 py-3 rounded-lg"
    >

        Upload CSV

    </a>

</div>

<div class="bg-white rounded-xl shadow overflow-hidden">

<table class="min-w-full">

<thead class="bg-gray-100">

<tr>

<th class="p-4 text-left">

Email

</th>

<th class="p-4 text-left">

Sender

</th>

<th class="p-4 text-left">

Scheduled

</th>

<th class="p-4 text-left">

Status

</th>

</tr>

</thead>

<tbody>

@forelse($recipients as $recipient)

<tr class="border-t">

<td class="p-4">

{{ $recipient->email }}

</td>

<td class="p-4">

{{ $recipient->sender?->email }}

</td>

<td class="p-4">

{{ optional($recipient->scheduled_at)->format('d M Y H:i') }}

</td>

<td class="p-4">

{{ ucfirst($recipient->status) }}

</td>

</tr>

@empty

<tr>

<td colspan="4" class="text-center py-10">

No recipients imported.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-6">

{{ $recipients->links() }}

</div>

@endsection