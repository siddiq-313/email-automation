@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold">Recipients</h1>
        <p class="text-gray-500 mt-1">Campaign: <span class="font-semibold text-gray-700">{{ $campaign->name }}</span></p>
    </div>

    <div class="flex items-center gap-3">

        @if($campaign->status === 'draft')

        {{-- Clear all recipients --}}
        @if($recipients->total() > 0)
        <form
            method="POST"
            action="{{ route('campaigns.recipients.clear', $campaign) }}"
            onsubmit="return confirm('Are you sure you want to delete ALL {{ $recipients->total() }} recipient(s)? This cannot be undone.')"
        >
            @csrf
            @method('DELETE')

            <button type="submit" class="rounded-lg bg-rose-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-rose-700 transition flex items-center gap-2">
                🗑 Clear All Recipients
            </button>
        </form>
        @endif

        {{-- Upload / re-upload CSV --}}
        <a
            href="{{ route('campaigns.recipients.create', $campaign) }}"
            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition flex items-center gap-2"
        >
            ↑ {{ $recipients->total() > 0 ? 'Re-upload CSV' : 'Upload CSV' }}
        </a>

        @endif

        <a href="{{ route('campaigns.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
            ← Back
        </a>

    </div>
</div>

{{-- Flash messages --}}
@if(session('success'))
<div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800 flex items-center gap-3">
    <span class="text-green-600 text-lg">✓</span>
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 p-4 text-rose-800 flex items-center gap-3">
    <span class="text-rose-600 text-lg">⚠</span>
    {{ session('error') }}
</div>
@endif

{{-- Summary bar --}}
@if($recipients->total() > 0)
<div class="mb-5 flex items-center gap-6 rounded-lg border border-gray-200 bg-white px-6 py-3 text-sm shadow-sm">
    <span class="text-gray-500">Total: <strong class="text-gray-900">{{ $recipients->total() }}</strong></span>
    <span class="text-amber-600">Pending: <strong>{{ $campaign->pendingRecipients()->count() }}</strong></span>
    <span class="text-green-600">Sent: <strong>{{ $campaign->sentRecipients()->count() }}</strong></span>
    <span class="text-rose-600">Failed: <strong>{{ $campaign->failedRecipients()->count() }}</strong></span>
</div>
@endif

<div class="bg-white rounded-xl shadow overflow-hidden">

<table class="min-w-full">

<thead class="bg-gray-100">
<tr>
    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Sender</th>
    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Scheduled</th>
    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
</tr>
</thead>

<tbody class="divide-y divide-gray-100">

@forelse($recipients as $i => $recipient)

<tr class="hover:bg-gray-50/50 transition">

    <td class="px-5 py-3 text-sm text-gray-400">
        {{ ($recipients->currentPage() - 1) * $recipients->perPage() + $i + 1 }}
    </td>

    <td class="px-5 py-3 text-sm font-medium text-gray-900">
        {{ $recipient->email }}
    </td>

    <td class="px-5 py-3 text-sm text-gray-500">
        {{ $recipient->sender?->email ?? '—' }}
    </td>

    <td class="px-5 py-3 text-sm text-gray-500">
        {{ optional($recipient->scheduled_at)->format('d M Y H:i') ?? '—' }}
    </td>

    <td class="px-5 py-3">
        @switch($recipient->status)
            @case('pending')
                <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Pending</span>
                @break
            @case('processing')
                <span class="inline-flex rounded-full bg-cyan-100 px-2.5 py-0.5 text-xs font-semibold text-cyan-800">Processing</span>
                @break
            @case('sent')
                <span class="inline-flex rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">Sent</span>
                @break
            @case('failed')
                <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800">Failed</span>
                @break
        @endswitch
    </td>

</tr>

@empty

<tr>
    <td colspan="5" class="text-center py-12 text-gray-400">
        <div class="text-4xl mb-3">📭</div>
        <p class="font-medium">No recipients imported yet.</p>
        @if($campaign->status === 'draft')
            <a href="{{ route('campaigns.recipients.create', $campaign) }}" class="mt-3 inline-block text-blue-600 hover:underline text-sm">
                Upload a CSV file →
            </a>
        @endif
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