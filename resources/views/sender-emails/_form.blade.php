<div class="space-y-5">

    <div>
        <label class="block mb-2 font-medium">Name</label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $senderEmail->name ?? '') }}"
            class="w-full border rounded-lg p-3"
            required
        >
    </div>

    <div>
        <label class="block mb-2 font-medium">Email</label>

        <input
            type="email"
            name="email"
            value="{{ old('email', $senderEmail->email ?? '') }}"
            class="w-full border rounded-lg p-3"
            required
        >
    </div>

    <div>
        <label class="block mb-2 font-medium">App Password</label>

        <input
            type="text"
            name="app_password"
            value="{{ old('app_password', $senderEmail->app_password ?? '') }}"
            class="w-full border rounded-lg p-3"
            required
        >
    </div>

    <div class="flex items-center gap-2">

        <input
            type="checkbox"
            name="is_active"
            value="1"
            {{ old('is_active', $senderEmail->is_active ?? true) ? 'checked' : '' }}
        >

        <label>Active</label>

    </div>

</div>