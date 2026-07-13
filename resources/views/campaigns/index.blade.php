@extends('layouts.app')

@section('content')

<div class="flex items-center justify-between mb-8">

    <div>

        <h1 class="text-3xl font-bold">

            Campaigns

        </h1>

        <p class="text-gray-500">

            Manage your email campaigns.

        </p>

    </div>

    <a href="{{ route('campaigns.create') }}" class="rounded-lg bg-blue-600 px-6 py-3 text-white hover:bg-blue-700">
        + New Campaign
    </a>

</div>

@if(session('success'))

<div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800 flex items-center gap-2">
    <span class="text-green-600">✓</span>
    {{ session('success') }}
</div>

@endif

@if(session('error'))

<div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 p-4 text-rose-800 flex items-center gap-2">
    <span class="text-rose-600">⚠</span>
    {{ session('error') }}
</div>

@endif

<div class="overflow-hidden rounded-xl bg-white shadow">

    <table class="min-w-full">

        <thead class="bg-gray-100">

            <tr>

                <th class="px-6 py-4 text-left">
                    Name
                </th>

                <th class="px-6 py-4 text-left">
                    Subject
                </th>

                <th class="px-6 py-4 text-left">
                    Interval
                </th>

                <th class="px-6 py-4 text-left">
                    Recipients
                </th>

                <th class="px-6 py-4 text-left">
                    Status
                </th>

                <th class="px-6 py-4 text-center">
                    Actions
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($campaigns as $campaign)

            <tr class="border-t hover:bg-gray-50/50 transition">

                <td class="px-6 py-4 font-medium text-gray-900">

                    {{ $campaign->name }}

                </td>

                <td class="px-6 py-4 text-gray-600">

                    {{ $campaign->subject }}

                </td>

                <td class="px-6 py-4 text-gray-600">

                    {{ $campaign->interval_minutes }} mins

                </td>

                <td class="px-6 py-4">

                    <div class="flex flex-col">
                        <a href="{{ route('campaigns.recipients.index', $campaign) }}" class="text-blue-600 hover:underline font-semibold">
                            {{ $campaign->sent_count }} / {{ $campaign->total_recipients }}
                        </a>
                        @if($campaign->status === 'draft')
                            <a href="{{ route('campaigns.recipients.create', $campaign) }}" class="text-xs text-green-600 hover:underline mt-0.5">
                                + Import CSV
                            </a>
                        @endif
                    </div>

                </td>

                <td class="px-6 py-4">

                    @switch($campaign->status)

                    @case('draft')

                    <span class="rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-700 border border-gray-200">
                        Draft
                    </span>

                    @break

                    @case('ready')

                    <span class="rounded-full bg-blue-100 px-3 py-1 text-sm text-blue-700 border border-blue-200">
                        Ready
                    </span>

                    @break

                    @case('running')

                    <span class="rounded-full bg-green-100 px-3 py-1 text-sm text-green-700 border border-green-200 animate-pulse">
                        Running
                    </span>

                    @break

                    @case('paused')

                    <span class="rounded-full bg-amber-100 px-3 py-1 text-sm text-amber-700 border border-amber-200">
                        Paused
                    </span>

                    @break

                    @case('cancelled')

                    <span class="rounded-full bg-rose-100 px-3 py-1 text-sm text-rose-700 border border-rose-200">
                        Cancelled
                    </span>

                    @break

                    @default

                    <span class="rounded-full bg-indigo-100 px-3 py-1 text-sm text-indigo-700 border border-indigo-200">
                        Completed
                    </span>

                    @endswitch

                </td>

                <td class="px-6 py-4">

                    <div class="flex justify-center items-center gap-3">
                        @if($campaign->status === 'draft')

                        <form method="POST" action="{{ route('campaigns.start',$campaign) }}">

                            @csrf

                            <button class="text-green-600 hover:underline font-medium">
                                Start
                            </button>

                        </form>

                        @endif

                        @if($campaign->status === 'running')

                        <form method="POST" action="{{ route('campaigns.pause',$campaign) }}">

                            @csrf

                            <button class="text-amber-600 hover:underline font-medium">
                                Pause
                            </button>

                        </form>

                        @endif

                        @if($campaign->status === 'paused')

                        <form method="POST" action="{{ route('campaigns.resume',$campaign) }}">

                            @csrf

                            <button class="text-green-600 hover:underline font-medium">
                                Resume
                            </button>

                        </form>

                        @endif

                        @if(in_array($campaign->status, ['running', 'paused']))

                        <form method="POST" action="{{ route('campaigns.cancel',$campaign) }}">

                            @csrf

                            <button onclick="return confirm('Cancel this campaign?')" class="text-rose-600 hover:underline font-medium">
                                Cancel
                            </button>

                        </form>

                        @endif

                        @if(in_array($campaign->status, ['draft', 'paused']))
                        <a href="{{ route('campaigns.edit',$campaign) }}" class="text-blue-600 hover:underline font-medium">
                            Edit
                        </a>
                        @endif

                        <form action="{{ route('campaigns.destroy',$campaign) }}" method="POST">

                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Delete this campaign?')"
                                class="text-red-600 hover:underline font-medium">
                                Delete
                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="5" class="py-12 text-center text-gray-500">

                    No campaigns found.

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="mt-6">

    {{ $campaigns->links() }}

</div>

@endsection