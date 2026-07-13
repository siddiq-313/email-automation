@extends('layouts.app')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-500 mt-1">Real-time statistics of your email campaigns and deliverability.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    <!-- Sender Emails Card -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6 hover:shadow-md transition">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-gray-400 font-medium text-sm uppercase tracking-wider">Sender Emails</h2>
                <p class="text-4xl font-bold mt-2 text-gray-900">{{ $sendersCount }}</p>
                <p class="text-xs text-green-600 mt-2 font-medium">● {{ $activeSendersCount }} Active</p>
            </div>
            <div class="bg-blue-50 text-blue-600 p-3 rounded-lg text-lg">
                ✉
            </div>
        </div>
    </div>

    <!-- Campaigns Card -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6 hover:shadow-md transition">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-gray-400 font-medium text-sm uppercase tracking-wider">Campaigns</h2>
                <p class="text-4xl font-bold mt-2 text-gray-900">{{ $campaignsCount }}</p>
                <p class="text-xs text-gray-500 mt-2 font-medium">Total registered campaigns</p>
            </div>
            <div class="bg-indigo-50 text-indigo-600 p-3 rounded-lg text-lg">
                📢
            </div>
        </div>
    </div>

    <!-- Sent Emails Card -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6 hover:shadow-md transition">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-gray-400 font-medium text-sm uppercase tracking-wider">Sent Emails</h2>
                <p class="text-4xl font-bold mt-2 text-green-600">{{ $sentCount }}</p>
                <p class="text-xs text-gray-500 mt-2 font-medium">Successfully delivered</p>
            </div>
            <div class="bg-green-50 text-green-600 p-3 rounded-lg text-lg">
                ✓
            </div>
        </div>
    </div>

    <!-- Pending Emails Card -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6 hover:shadow-md transition">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-gray-400 font-medium text-sm uppercase tracking-wider">Pending Emails</h2>
                <p class="text-4xl font-bold mt-2 text-amber-500">{{ $pendingCount }}</p>
                <p class="text-xs text-gray-500 mt-2 font-medium">Scheduled for dispatch</p>
            </div>
            <div class="bg-amber-50 text-amber-600 p-3 rounded-lg text-lg">
                ⏱
            </div>
        </div>
    </div>

    <!-- Processing Emails Card -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6 hover:shadow-md transition">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-gray-400 font-medium text-sm uppercase tracking-wider">Processing</h2>
                <p class="text-4xl font-bold mt-2 text-cyan-600">{{ $processingCount }}</p>
                <p class="text-xs text-gray-500 mt-2 font-medium">Currently in queue</p>
            </div>
            <div class="bg-cyan-50 text-cyan-600 p-3 rounded-lg text-lg">
                ⚙
            </div>
        </div>
    </div>

    <!-- Failed Emails Card -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6 hover:shadow-md transition">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-gray-400 font-medium text-sm uppercase tracking-wider">Failed Emails</h2>
                <p class="text-4xl font-bold mt-2 text-rose-600">{{ $failedCount }}</p>
                <p class="text-xs text-gray-500 mt-2 font-medium">Delivery failed</p>
            </div>
            <div class="bg-rose-50 text-rose-600 p-3 rounded-lg text-lg">
                ⚠
            </div>
        </div>
    </div>

</div>

@endsection