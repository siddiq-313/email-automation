@csrf

<div class="space-y-6">

    <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">
            Campaign Name
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $campaign->name ?? '') }}"
            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-blue-500"
            required
        >

        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">
            Subject
        </label>

        <input
            type="text"
            name="subject"
            value="{{ old('subject', $campaign->subject ?? '') }}"
            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-blue-500"
            required
        >

        @error('subject')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>

        <label class="block mb-2 text-sm font-medium text-gray-700">
            Email Body
        </label>

        <textarea
            rows="10"
            name="body"
            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-blue-500"
            required
        >{{ old('body', $campaign->body ?? '') }}</textarea>

        @error('body')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

    </div>

    <div>

        <label class="block mb-2 text-sm font-medium text-gray-700">
            Send Every (Minutes)
        </label>

        <input
            type="number"
            min="1"
            name="interval_minutes"
            value="{{ old('interval_minutes', $campaign->interval_minutes ?? 5) }}"
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
            required
        >

        @error('interval_minutes')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

    </div>

</div>

<div class="mt-8 flex justify-end gap-3">

    <a
        href="{{ route('campaigns.index') }}"
        class="rounded-lg border border-gray-300 px-6 py-3 hover:bg-gray-100"
    >
        Cancel
    </a>

    <button
        type="submit"
        class="rounded-lg bg-blue-600 px-6 py-3 text-white hover:bg-blue-700"
    >
        Save Campaign
    </button>

</div>