@extends('layouts.app', [
    'title' => 'Opportunities | Startup India',
    'heading' => 'Opportunities',
    'subheading' => 'Approved startups available for investor discovery.',
])

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 p-5 dark:border-slate-800">
            <form method="GET" action="{{ route('investor.opportunities') }}" class="grid gap-3 lg:grid-cols-[1fr_180px_180px_auto]">
                <input name="search" value="{{ request('search') }}" placeholder="Search startup, sector, city" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
                <select name="sector" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
                    <option value="">All sectors</option>
                    @foreach ($sectors as $sector)
                        <option value="{{ $sector }}" @selected(request('sector') === $sector)>{{ $sector }}</option>
                    @endforeach
                </select>
                <select name="state" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
                    <option value="">All states</option>
                    @foreach ($states as $state)
                        <option value="{{ $state }}" @selected(request('state') === $state)>{{ $state }}</option>
                    @endforeach
                </select>
                <button class="rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Filter</button>
            </form>
        </div>

        <div class="grid gap-4 p-5 lg:grid-cols-2">
            @forelse ($startups as $startup)
                <article class="rounded-lg border border-slate-200 p-5 dark:border-slate-800">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="font-semibold">{{ $startup->name }}</h2>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $startup->sector }} | {{ $startup->city ? $startup->city . ', ' : '' }}{{ $startup->state }}</p>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300">Approved</span>
                    </div>
                    <dl class="mt-5 grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <dt class="text-slate-500 dark:text-slate-400">Funding Needed</dt>
                            <dd class="font-semibold">Rs {{ number_format($startup->funding_amount) }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500 dark:text-slate-400">Remaining</dt>
                            <dd class="font-semibold">Rs {{ number_format($startup->remainingFunding()) }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500 dark:text-slate-400">Minimum</dt>
                            <dd class="font-semibold">Rs {{ number_format($startup->minimum_investment ?: 1) }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500 dark:text-slate-400">Equity</dt>
                            <dd class="font-semibold">{{ $startup->equity_offered ? $startup->equity_offered . '%' : 'Discuss' }}</dd>
                        </div>
                        <div class="col-span-2">
                            <dt class="text-slate-500 dark:text-slate-400">Founder</dt>
                            <dd class="font-semibold">{{ $startup->founder_name ?: 'Not listed' }}</dd>
                        </div>
                    </dl>
                    @if ($startup->pitch_summary)
                        <p class="mt-4 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $startup->pitch_summary }}</p>
                    @endif
                    <form method="POST" action="{{ route('investor.opportunities.interest', $startup) }}" class="mt-5">
                        @csrf
                        @if (! in_array($startup->id, $interestedStartupIds, true))
                            <div class="mb-3">
                                <label class="text-sm font-medium" for="committed_amount_{{ $startup->id }}">Investment Amount</label>
                                <input id="committed_amount_{{ $startup->id }}" name="committed_amount" type="number" min="{{ max(1, (float) $startup->minimum_investment) }}" max="{{ max(1, $startup->remainingFunding()) }}" step="0.01" value="{{ max(1, (float) $startup->minimum_investment) }}" class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950">
                            </div>
                        @endif
                        <button class="w-full rounded-lg px-4 py-2.5 text-sm font-semibold {{ in_array($startup->id, $interestedStartupIds, true) ? 'border border-slate-300 text-slate-500 dark:border-slate-700 dark:text-slate-400' : 'bg-brand-600 text-white hover:bg-brand-700' }}" @disabled(in_array($startup->id, $interestedStartupIds, true))>
                            {{ in_array($startup->id, $interestedStartupIds, true) ? 'Already pledged' : 'Pledge investment' }}
                        </button>
                    </form>
                </article>
            @empty
                <div class="p-10 text-center text-sm text-slate-500 dark:text-slate-400 lg:col-span-2">No approved startups match the filters.</div>
            @endforelse
        </div>
        <div class="border-t border-slate-200 p-5 dark:border-slate-800">{{ $startups->links() }}</div>
    </section>
@endsection
