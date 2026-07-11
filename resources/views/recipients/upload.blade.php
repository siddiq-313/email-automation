@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-8">

        <h1 class="text-3xl font-bold">

            Upload CSV

        </h1>

        <p class="text-gray-500">

            Campaign:
            {{ $campaign->name }}

        </p>

    </div>

    <div class="bg-white rounded-xl shadow p-8">

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ route('campaigns.recipients.store',$campaign) }}"
        >

            @csrf

            <label
                class="block border-2 border-dashed rounded-xl p-12 text-center cursor-pointer hover:border-blue-500"
            >

                <input
                    type="file"
                    name="csv"
                    accept=".csv"
                    class="hidden"
                    onchange="document.getElementById('filename').innerHTML=this.files[0].name"
                >

                <div class="text-6xl">

                    📄

                </div>

                <h2 class="text-xl font-semibold mt-4">

                    Click to choose CSV

                </h2>

                <p
                    id="filename"
                    class="text-gray-500 mt-2"
                >

                    No file selected

                </p>

            </label>

            @error('csv')

            <div class="mt-3 text-red-600">

                {{ $message }}

            </div>

            @enderror

            <div class="mt-8 flex justify-end">

                <button
                    class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700"
                >

                    Import CSV

                </button>

            </div>

        </form>

    </div>

</div>

@endsection