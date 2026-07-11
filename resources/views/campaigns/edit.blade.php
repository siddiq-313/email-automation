@extends('layouts.app')

@section('content')

<div class="mx-auto max-w-5xl">

    <div class="mb-8">

        <h1 class="text-3xl font-bold">

            Edit Campaign

        </h1>

    </div>

    <div class="rounded-xl bg-white p-8 shadow">

        <form
            action="{{ route('campaigns.update',$campaign) }}"
            method="POST"
        >

            @method('PUT')

            @include('campaigns._form')

        </form>

    </div>

</div>

@endsection