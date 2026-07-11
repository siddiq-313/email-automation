@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h2 class="text-2xl font-bold">
        Sender Emails
    </h2>

    <a
        href="{{ route('sender-emails.create') }}"
        class="bg-blue-600 text-white px-5 py-3 rounded-lg"
    >
        + Add Sender
    </a>

</div>

@if(session('success'))

    <div class="bg-green-100 text-green-700 p-4 rounded mb-5">
        {{ session('success') }}
    </div>

@endif

<div class="bg-white rounded-lg shadow overflow-hidden">

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>

                <th class="text-left p-4">Name</th>

                <th class="text-left p-4">Email</th>

                <th class="text-left p-4">Status</th>

                <th class="text-left p-4">Actions</th>

            </tr>

        </thead>

        <tbody>

        @forelse($senders as $sender)

            <tr class="border-t">

                <td class="p-4">
                    {{ $sender->name }}
                </td>

                <td class="p-4">
                    {{ $sender->email }}
                </td>

                <td class="p-4">

                    @if($sender->is_active)

                        <span class="text-green-600">
                            Active
                        </span>

                    @else

                        <span class="text-red-600">
                            Inactive
                        </span>

                    @endif

                </td>

                <td class="p-4 flex gap-3">

                    <a
                        href="{{ route('sender-emails.edit', $sender) }}"
                        class="text-blue-600"
                    >
                        Edit
                    </a>

                    <form
                        action="{{ route('sender-emails.destroy', $sender) }}"
                        method="POST"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('Delete this sender?')"
                            class="text-red-600"
                        >
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="4" class="p-8 text-center text-gray-500">

                    No sender emails found.

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

<div class="mt-6">

    {{ $senders->links() }}

</div>

@endsection