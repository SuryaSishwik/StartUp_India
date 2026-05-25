@extends('layouts.app', [
    'title' => 'Users | Startup India',
    'heading' => 'User Portals',
    'subheading' => 'Review who can access each role-based area.',
])

@section('content')
    <div class="grid gap-6 md:grid-cols-3">
        @foreach (\App\Models\User::ROLES as $role => $label)
            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ $label }}</p>
                <div class="mt-3 text-3xl font-semibold">{{ number_format($roleCounts[$role] ?? 0) }}</div>
            </section>
        @endforeach
    </div>

    <section class="mt-6 rounded-lg border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 p-5 dark:border-slate-800">
            <h2 class="font-semibold">Portal Access</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-950 dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-3">Name</th>
                        <th class="px-5 py-3">Email</th>
                        <th class="px-5 py-3">Role</th>
                        <th class="px-5 py-3">Joined</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @foreach ($users as $user)
                        <tr>
                            <td class="px-5 py-4 font-medium">{{ $user->name }}</td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $user->email }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 dark:bg-sky-500/10 dark:text-sky-300">{{ $user->roleLabel() }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $user->created_at?->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-5 dark:border-slate-800">{{ $users->links() }}</div>
    </section>
@endsection
