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

<div class="mb-6 rounded-lg bg-green-100 p-4 text-green-700">
    {{ session('success') }}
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
                    Status
                </th>

                <th class="px-6 py-4 text-center">
                    Actions
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($campaigns as $campaign)

            <tr class="border-t">

                <td class="px-6 py-4">

                    {{ $campaign->name }}

                </td>

                <td class="px-6 py-4">

                    {{ $campaign->subject }}

                </td>

                <td class="px-6 py-4">

                    {{ $campaign->interval_minutes }} mins

                </td>

                <td class="px-6 py-4">

                    @switch($campaign->status)

                    @case('draft')

                    <span class="rounded-full bg-gray-100 px-3 py-1 text-sm">

                        Draft

                    </span>

                    @break

                    @case('running')

                    <span class="rounded-full bg-green-100 px-3 py-1 text-sm text-green-700">

                        Running

                    </span>

                    @break

                    @case('paused')

                    <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm text-yellow-700">

                        Paused

                    </span>

                    @break

                    @default

                    <span class="rounded-full bg-blue-100 px-3 py-1 text-sm text-blue-700">

                        Completed

                    </span>

                    @endswitch

                </td>

                <td class="px-6 py-4">

                    <div class="flex justify-center gap-3">
                        @if($campaign->status === 'draft')

                        <form method="POST" action="{{ route('campaigns.start',$campaign) }}">

                            @csrf

                            <button class="text-green-600 hover:underline">
                                Start
                            </button>
 
                        </form>

                        @endif
                        <a href="{{ route('campaigns.edit',$campaign) }}" class="text-blue-600 hover:underline">
                            Edit
                        </a>

                        <form action="{{ route('campaigns.destroy',$campaign) }}" method="POST">

                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Delete this campaign?')"
                                class="text-red-600 hover:underline">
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