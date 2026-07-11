@extends('layouts.app')

@section('content')

<div class="mx-auto max-w-5xl">

    <div class="mb-8 flex items-center justify-between">

        <div>

            <h1 class="text-3xl font-bold">
                Create Campaign
            </h1>

            <p class="text-gray-500 mt-1">
                Create a new email campaign.
            </p>

        </div>

    </div>

    <div class="rounded-xl bg-white p-8 shadow">

        <form
            action="{{ route('campaigns.store') }}"
            method="POST"
        >

            @include('campaigns._form')

        </form>

    </div>

</div>

@endsection