@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="text-sm font-medium">Name</label>
        <input id="name" name="name" value="{{ old('name', $startup->name) }}" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
        @error('name') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="founder_name" class="text-sm font-medium">Founder Name</label>
        <input id="founder_name" name="founder_name" value="{{ old('founder_name', $startup->founder_name) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
        @error('founder_name') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="contact_email" class="text-sm font-medium">Contact Email</label>
        <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $startup->contact_email) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
        @error('contact_email') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="recognition_id" class="text-sm font-medium">Recognition ID</label>
        <input id="recognition_id" name="recognition_id" value="{{ old('recognition_id', $startup->recognition_id) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
        @error('recognition_id') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="sector" class="text-sm font-medium">Sector</label>
        <input id="sector" name="sector" value="{{ old('sector', $startup->sector) }}" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
        @error('sector') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="state" class="text-sm font-medium">State</label>
        <input id="state" name="state" value="{{ old('state', $startup->state) }}" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
        @error('state') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="city" class="text-sm font-medium">City</label>
        <input id="city" name="city" value="{{ old('city', $startup->city) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
        @error('city') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="funding_amount" class="text-sm font-medium">Funding Amount</label>
        <input id="funding_amount" name="funding_amount" type="number" min="0" step="0.01" value="{{ old('funding_amount', $startup->funding_amount) }}" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
        @error('funding_amount') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="text-sm font-medium">Status</label>
        <select id="status" name="status" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
            @foreach (\App\Models\Startup::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', $startup->status ?: 'Pending') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="application_date" class="text-sm font-medium">Application Date</label>
        <input id="application_date" name="application_date" type="date" value="{{ old('application_date', $startup->application_date?->format('Y-m-d')) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
        @error('application_date') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="approval_date" class="text-sm font-medium">Approval Date</label>
        <input id="approval_date" name="approval_date" type="date" value="{{ old('approval_date', $startup->approval_date?->format('Y-m-d')) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
        @error('approval_date') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="notes" class="text-sm font-medium">Notes</label>
        <textarea id="notes" name="notes" rows="4" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">{{ old('notes', $startup->notes) }}</textarea>
        @error('notes') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-8 flex justify-end gap-3">
    <a href="{{ route('startups.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">Cancel</a>
    <button class="rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Save startup</button>
</div>
