@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold">Email Logs</h1>
        <p class="text-gray-500">Track sent and failed delivery attempts.</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date & Time</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Campaign</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Recipient</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Sender</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Details</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($logs as $log)
            <tr class="hover:bg-gray-50/50 transition">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                    {{ $log->sent_at ? $log->sent_at->format('d M Y H:i:s') : $log->created_at->format('d M Y H:i:s') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                    {{ $log->campaign?->name ?? 'Deleted Campaign' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                    {{ $log->recipient?->email ?? 'Deleted Recipient' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                    {{ $log->sender?->email ?? 'Deleted Sender' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($log->status === 'success')
                        <span class="inline-flex rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800 border border-green-200">
                            Success
                        </span>
                    @else
                        <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800 border border-rose-200">
                            Failed
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate" title="{{ $log->error }}">
                    @if($log->status === 'failed')
                        <span class="text-rose-600 font-mono text-xs">{{ $log->error }}</span>
                    @else
                        <span class="text-gray-400">—</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-12 text-gray-500">
                    No email logs found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $logs->links() }}
</div>

@endsection
