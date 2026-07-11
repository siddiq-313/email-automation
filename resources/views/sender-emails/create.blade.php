@extends('layouts.app')

@section('content')

<div class="max-w-3xl bg-white rounded-lg shadow p-8">

    <h2 class="text-2xl font-bold mb-6">
        Add Sender Email
    </h2>

    <form action="{{ route('sender-emails.store') }}" method="POST">

        @csrf

        @include('sender-emails._form')

        <button
            class="mt-6 bg-blue-600 text-white px-6 py-3 rounded-lg"
        >
            Save
        </button>

    </form>

</div>

@endsection