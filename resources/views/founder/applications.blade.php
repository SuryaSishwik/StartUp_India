@extends('layouts.app', [
    'title' => 'My Applications | Startup India',
    'heading' => 'My Applications',
    'subheading' => 'Founder-submitted startup applications and review status.',
])

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="flex items-center justify-between border-b border-slate-200 p-5 dark:border-slate-800">
            <h2 class="font-semibold">Submitted Startups</h2>
            <a href="{{ route('founder.applications.create') }}" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 dark:bg-white dark:text-slate-900">New application</a>
        </div>
        <div class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse ($startups as $startup)
                <div class="grid gap-3 p-5 md:grid-cols-[1fr_160px_180px] md:items-center hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition">
                    <div>
                        <a href="{{ route('founder.applications.show', $startup) }}" class="font-semibold text-slate-900 hover:text-brand-600 dark:text-white dark:hover:text-brand-400 transition">
                            {{ $startup->name }}
                        </a>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $startup->recognition_id ?: 'Recognition pending' }} | {{ $startup->sector }} | {{ $startup->state }} | Rs {{ number_format($startup->funding_amount) }} requested</p>
                    </div>
                    <div class="text-sm text-slate-600 dark:text-slate-300">{{ $startup->application_date?->format('d M Y') ?: 'Not submitted' }}</div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="w-fit rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-300">{{ $startup->status }}</span>
                        <a href="{{ route('founder.applications.show', $startup) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">View</a>
                        @if ($startup->status !== 'Approved')
                            <a href="{{ route('founder.applications.edit', $startup) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">Edit</a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-slate-500 dark:text-slate-400">No startup applications yet.</div>
            @endforelse
        </div>
        <div class="border-t border-slate-200 p-5 dark:border-slate-800">{{ $startups->links() }}</div>
    </section>
@endsection
