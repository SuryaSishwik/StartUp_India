@extends('layouts.app', [
    'title' => 'Notifications | Startup India',
    'heading' => 'Notifications',
    'subheading' => 'Role-specific alerts, review updates, and investor activity.',
])

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">
            <div>
                <h2 class="font-semibold">Notification Center</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ number_format($notifications->total()) }} notifications</p>
            </div>
            <form method="POST" action="{{ route('notifications.read') }}">
                @csrf
                <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">Mark all read</button>
            </form>
        </div>

        <div class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse ($notifications as $notification)
                <a href="{{ $notification->action_url ?: route('notifications.index') }}" class="block p-5 hover:bg-slate-50 dark:hover:bg-slate-800/60">
                    <div class="flex gap-4">
                        <span class="mt-2 h-2.5 w-2.5 rounded-full {{ $notification->read_at ? 'bg-slate-300 dark:bg-slate-700' : 'bg-rose-500' }}"></span>
                        <div>
                            <div class="font-semibold">{{ $notification->title }}</div>
                            <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $notification->message }}</p>
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ $notification->created_at?->diffForHumans() }}</p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="p-12 text-center text-sm text-slate-500 dark:text-slate-400">No notifications yet.</div>
            @endforelse
        </div>

        <div class="border-t border-slate-200 p-5 dark:border-slate-800">
            {{ $notifications->links() }}
        </div>
    </section>
@endsection
