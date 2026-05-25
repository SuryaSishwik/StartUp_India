@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label class="text-sm font-medium" for="name">Startup Name</label>
        <input id="name" name="name" value="{{ old('name', $startup->name) }}" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
        @error('name') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium" for="recognition_id">Recognition ID</label>
        <input id="recognition_id" name="recognition_id" value="{{ old('recognition_id', $startup->recognition_id) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
        @error('recognition_id') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium" for="founder_name">Founder Name</label>
        <input id="founder_name" name="founder_name" value="{{ old('founder_name', $startup->founder_name ?: auth()->user()->name) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
        @error('founder_name') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium" for="contact_email">Contact Email</label>
        <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $startup->contact_email ?: auth()->user()->email) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
        @error('contact_email') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium" for="sector">Sector</label>
        <input id="sector" name="sector" value="{{ old('sector', $startup->sector) }}" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
        @error('sector') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium" for="state">State</label>
        <input id="state" name="state" value="{{ old('state', $startup->state) }}" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
        @error('state') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium" for="city">City</label>
        <input id="city" name="city" value="{{ old('city', $startup->city) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
        @error('city') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium" for="funding_amount">Funding Requested</label>
        <input id="funding_amount" name="funding_amount" type="number" min="1" step="0.01" value="{{ old('funding_amount', $startup->funding_amount ?: 0) }}" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
        @error('funding_amount') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium" for="minimum_investment">Minimum Investment</label>
        <input id="minimum_investment" name="minimum_investment" type="number" min="0" step="0.01" value="{{ old('minimum_investment', $startup->minimum_investment ?: 0) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
        @error('minimum_investment') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium" for="equity_offered">Equity Offered (%)</label>
        <input id="equity_offered" name="equity_offered" type="number" min="0" max="100" step="0.01" value="{{ old('equity_offered', $startup->equity_offered) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
        @error('equity_offered') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="text-sm font-medium" for="pitch_summary">Pitch Summary</label>
        <textarea id="pitch_summary" name="pitch_summary" rows="4" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">{{ old('pitch_summary', $startup->pitch_summary) }}</textarea>
        @error('pitch_summary') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="text-sm font-medium" for="use_of_funds">Use of Funds</label>
        <textarea id="use_of_funds" name="use_of_funds" rows="4" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">{{ old('use_of_funds', $startup->use_of_funds) }}</textarea>
        @error('use_of_funds') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="text-sm font-medium" for="notes">Additional Notes</label>
        <textarea id="notes" name="notes" rows="3" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">{{ old('notes', $startup->notes) }}</textarea>
        @error('notes') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-8 flex justify-end gap-3">
    <a href="{{ route('founder.applications') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">Cancel</a>
    <button class="rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Submit for admin verification</button>
</div>
