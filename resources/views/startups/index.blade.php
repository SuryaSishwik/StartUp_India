@extends('layouts.app', [
    'title' => 'Startups | Startup India',
    'heading' => 'Startups',
    'subheading' => 'Search, filter, sort, and manage Startup India records.',
])

@section('content')
    @php
        $nextDirection = fn (string $column) => $sort === $column && $direction === 'asc' ? 'desc' : 'asc';
        $sortUrl = fn (string $column) => route('startups.index', array_merge(request()->query(), ['sort' => $column, 'direction' => $nextDirection($column)]));
    @endphp

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 p-5 dark:border-slate-800">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="font-semibold">Startup Registry</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ number_format($startups->total()) }} records found</p>
                </div>
                <a href="{{ route('startups.create') }}" class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200">Add startup</a>
            </div>

            <form method="GET" action="{{ route('startups.index') }}" class="mt-5 grid gap-3 xl:grid-cols-[1fr_180px_180px_180px_120px_120px_auto]">
                <input type="hidden" name="sort" value="{{ $sort }}">
                <input type="hidden" name="direction" value="{{ $direction }}">
                <input name="search" value="{{ request('search') }}" placeholder="Search name, founder, ID, city" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
                <select name="sector" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
                    <option value="">All sectors</option>
                    @foreach ($sectors as $sector)
                        <option value="{{ $sector }}" @selected(request('sector') === $sector)>{{ $sector }}</option>
                    @endforeach
                </select>
                <select name="state" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
                    <option value="">All states</option>
                    @foreach ($states as $state)
                        <option value="{{ $state }}" @selected(request('state') === $state)>{{ $state }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <input name="from" type="date" value="{{ request('from') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
                <input name="to" type="date" value="{{ request('to') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100 dark:border-slate-700 dark:bg-slate-950 dark:focus:ring-sky-500/20">
                <div class="flex gap-2">
                    <button class="rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Filter</button>
                    <a href="{{ route('startups.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">Reset</a>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-950 dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-3"><a href="{{ $sortUrl('name') }}" class="hover:text-slate-900 dark:hover:text-white">Name</a></th>
                        <th class="px-5 py-3">Recognition</th>
                        <th class="px-5 py-3"><a href="{{ $sortUrl('sector') }}" class="hover:text-slate-900 dark:hover:text-white">Sector</a></th>
                        <th class="px-5 py-3"><a href="{{ $sortUrl('state') }}" class="hover:text-slate-900 dark:hover:text-white">State</a></th>
                        <th class="px-5 py-3 text-right"><a href="{{ $sortUrl('funding_amount') }}" class="hover:text-slate-900 dark:hover:text-white">Funding Amount</a></th>
                        <th class="px-5 py-3"><a href="{{ $sortUrl('status') }}" class="hover:text-slate-900 dark:hover:text-white">Status</a></th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse ($startups as $startup)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60">
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="font-medium">{{ $startup->name }}</div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">{{ $startup->founder_name ?: 'No founder recorded' }}</div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">{{ $startup->recognition_id ?: 'Unassigned' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">{{ $startup->sector }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">{{ $startup->city ? $startup->city . ', ' : '' }}{{ $startup->state }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-medium">₹{{ number_format($startup->funding_amount, 2) }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $startup->status === 'Approved' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300' : ($startup->status === 'Rejected' ? 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300') }}">{{ $startup->status }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    @if (! in_array($startup->status, ['Approved', 'Rejected'], true))
                                        <form method="POST" action="{{ route('startups.approve', $startup) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-lg border border-emerald-200 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-50 dark:border-emerald-500/30 dark:text-emerald-300 dark:hover:bg-emerald-500/10">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('startups.reject', $startup) }}" onsubmit="return confirm('Reject this startup application?')">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:border-rose-500/30 dark:hover:bg-rose-500/10">Reject</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('startups.show', $startup) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">View</a>
                                    <a href="{{ route('startups.edit', $startup) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">Edit</a>
                                    <form method="POST" action="{{ route('startups.destroy', $startup) }}" onsubmit="return confirm('Delete this startup?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:border-rose-500/30 dark:hover:bg-rose-500/10">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-500 dark:text-slate-400">No startups match the current filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 p-5 dark:border-slate-800">
            {{ $startups->links() }}
        </div>
    </section>
@endsection
