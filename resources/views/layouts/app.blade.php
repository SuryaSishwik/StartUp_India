<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ sidebarOpen: false, notificationOpen: false, darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', value => localStorage.setItem('darkMode', value))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Startup India Dashboard' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef8ff',
                            100: '#d9efff',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1'
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: "Plus Jakarta Sans", sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100 transition-colors duration-300">
    <div class="min-h-screen">
        <aside class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full border-r border-slate-200/50 bg-white/80 shadow-lg backdrop-blur-md transition-all duration-300 lg:translate-x-0 dark:border-slate-800/40 dark:bg-slate-900/85" :class="{ 'translate-x-0': sidebarOpen }">
            <div class="flex h-16 items-center gap-3 border-b border-slate-200/50 px-6 dark:border-slate-800/40">
                <div class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-600 font-bold text-white shadow-md shadow-brand-500/20">SI</div>
                <div>
                    <div class="text-sm font-bold tracking-tight text-slate-800 dark:text-slate-100">Startup India</div>
                    <div class="text-xs font-medium text-slate-400 dark:text-slate-500">Progress Monitor</div>
                </div>
            </div>

            <nav class="space-y-1.5 px-4 py-6">
                @php
                    $user = auth()->user();
                    $items = match (true) {
                        $user?->isAdmin() => [
                            ['label' => 'Dashboard', 'route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => 'M3 13h8V3H3v10Zm0 8h8v-6H3v6Zm10 0h8V11h-8v10Zm0-18v6h8V3h-8Z'],
                            ['label' => 'Review Queue', 'route' => 'admin.reviews.index', 'pattern' => 'admin.reviews.*', 'icon' => 'M9 12l2 2 4-4M5 4h14v16H5V4Z'],
                            ['label' => 'Startups', 'route' => 'startups.index', 'pattern' => 'startups.*', 'icon' => 'M4 6h16M4 12h16M4 18h16'],
                            ['label' => 'Investments', 'route' => 'admin.investments.index', 'pattern' => 'admin.investments.*', 'icon' => 'M12 8c-2.2 0-4 .9-4 2s1.8 2 4 2 4 .9 4 2-1.8 2-4 2m0-8v8m0 4v4M4 6h16v12H4V6Z'],
                            ['label' => 'Reports', 'route' => 'reports.index', 'pattern' => 'reports.*', 'icon' => 'M4 19.5V4.5A2.5 2.5 0 0 1 6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5Zm3.5-13h9m-9 4h9m-9 4h6'],
                            ['label' => 'Users', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'M16 11a4 4 0 1 0-8 0m8 0a4 4 0 0 1-8 0m8 0v1a4 4 0 0 1-8 0v-1m-4 9a6 6 0 0 1 12 0m2 0a5 5 0 0 1 5 0'],
                        ],
                        $user?->hasRole(\App\Models\User::ROLE_INVESTOR) => [
                            ['label' => 'Dashboard', 'route' => 'investor.dashboard', 'pattern' => 'investor.dashboard', 'icon' => 'M3 13h8V3H3v10Zm0 8h8v-6H3v6Zm10 0h8V11h-8v10Zm0-18v6h8V3h-8Z'],
                            ['label' => 'Opportunities', 'route' => 'investor.opportunities', 'pattern' => 'investor.opportunities', 'icon' => 'M4 7h16M4 12h10M4 17h16'],
                            ['label' => 'Watchlist', 'route' => 'investor.watchlist', 'pattern' => 'investor.watchlist', 'icon' => 'M12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21 12 17.27Z'],
                        ],
                        default => [
                            ['label' => 'Dashboard', 'route' => 'founder.dashboard', 'pattern' => 'founder.dashboard', 'icon' => 'M3 13h8V3H3v10Zm0 8h8v-6H3v6Zm10 0h8V11h-8v10Zm0-18v6h8V3h-8Z'],
                            ['label' => 'Applications', 'route' => 'founder.applications', 'pattern' => 'founder.applications*', 'icon' => 'M4 6h16M4 12h16M4 18h16'],
                            ['label' => 'Resources', 'route' => 'founder.resources', 'pattern' => 'founder.resources', 'icon' => 'M4 19.5V4.5A2.5 2.5 0 0 1 6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5Zm3.5-13h9m-9 4h9m-9 4h6'],
                        ],
                    };

                    $items[] = ['label' => 'Settings', 'route' => 'settings.index', 'pattern' => 'settings.*', 'icon' => 'M12 15.5A3.5 3.5 0 1 0 12 8a3.5 3.5 0 0 0 0 7.5Zm7.43-2.53c.04-.32.07-.64.07-.97s-.02-.65-.07-.97l2.11-1.65-2-3.46-2.49 1a7.28 7.28 0 0 0-1.68-.97L15 2.25h-4l-.37 2.7c-.6.24-1.16.56-1.68.97l-2.49-1-2 3.46 2.11 1.65c-.04.32-.07.64-.07.97s.02.65.07.97l-2.11 1.65 2 3.46 2.49-1c.52.41 1.08.73 1.68.97l.37 2.7h4l.37-2.7c.6-.24 1.16-.56 1.68-.97l2.49 1 2-3.46-2.11-1.65Z'];
                @endphp

                @foreach ($items as $item)
                    @php
                        $isActive = request()->routeIs($item['pattern']);
                    @endphp
                    <a href="{{ route($item['route']) }}" class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition-all duration-300 hover:translate-x-1 {{ $isActive ? 'bg-gradient-to-r from-brand-600 to-indigo-600 text-white shadow-md shadow-brand-500/20' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 dark:text-slate-350 dark:hover:bg-slate-800/40 dark:hover:text-white' }}">
                        <svg class="h-5 w-5 transition-transform duration-300 group-hover:scale-110 {{ $isActive ? 'text-white' : 'text-slate-400 group-hover:text-brand-500' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="lg:pl-72">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white/90 px-4 backdrop-blur lg:px-8 dark:border-slate-800 dark:bg-slate-950/80">
                <div class="flex items-center gap-3">
                    <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden dark:hover:bg-slate-800" @click="sidebarOpen = true">
                        <span class="sr-only">Open sidebar</span>
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div>
                        <h1 class="text-lg font-semibold">{{ $heading ?? 'Dashboard' }}</h1>
                        <p class="hidden text-sm text-slate-500 sm:block dark:text-slate-400">{{ $subheading ?? 'Monitor Startup India progress across sectors and states.' }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    @php
                        $headerNotifications = auth()->user()?->portalNotifications()->latest()->limit(5)->get() ?? collect();
                        $unreadNotifications = auth()->user()?->portalNotifications()->whereNull('read_at')->count() ?? 0;
                    @endphp
                    <div class="relative" @click.outside="notificationOpen = false">
                        <button type="button" class="relative rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800" @click="notificationOpen = !notificationOpen">
                            <span class="sr-only">Notifications</span>
                            @if ($unreadNotifications > 0)
                                <span class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-rose-600 px-1 text-[10px] font-bold text-white">{{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}</span>
                            @endif
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2c0 .53-.2 1.04-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0"/></svg>
                        </button>
                        <div x-show="notificationOpen" x-transition x-cloak class="absolute right-0 mt-2 w-80 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-xl dark:border-slate-800 dark:bg-slate-900">
                            <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                                <div class="text-sm font-semibold">Notifications</div>
                                <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">View all</a>
                            </div>
                            <div class="max-h-80 overflow-y-auto">
                                @forelse ($headerNotifications as $notification)
                                    <a href="{{ $notification->action_url ?: route('notifications.index') }}" class="block border-b border-slate-100 px-4 py-3 hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                                        <div class="flex gap-3">
                                            <span class="mt-1 h-2 w-2 rounded-full {{ $notification->read_at ? 'bg-slate-300 dark:bg-slate-700' : 'bg-rose-500' }}"></span>
                                            <div>
                                                <div class="text-sm font-semibold">{{ $notification->title }}</div>
                                                <p class="mt-1 line-clamp-2 text-xs leading-5 text-slate-500 dark:text-slate-400">{{ $notification->message }}</p>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-4 py-8 text-center text-sm text-slate-500 dark:text-slate-400">No notifications yet.</div>
                                @endforelse
                            </div>
                            @if ($unreadNotifications > 0)
                                <form method="POST" action="{{ route('notifications.read') }}" class="border-t border-slate-200 p-3 dark:border-slate-800">
                                    @csrf
                                    <button class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">Mark all as read</button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800" @click="darkMode = !darkMode">
                        <span class="sr-only">Toggle dark mode</span>
                        <svg x-show="!darkMode" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.36 6.36-.7-.7M6.34 6.34l-.7-.7m12.02 0-.7.7M6.34 17.66l-.7.7M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/></svg>
                        <svg x-show="darkMode" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A8.5 8.5 0 1 1 11.2 3 6.8 6.8 0 0 0 21 12.8Z"/></svg>
                    </button>
                    <div class="hidden items-center gap-3 rounded-lg border border-slate-200 px-3 py-2 sm:flex dark:border-slate-800">
                        <div class="grid h-8 w-8 place-items-center rounded-lg bg-slate-900 text-xs font-semibold text-white dark:bg-white dark:text-slate-900">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                        <div class="leading-tight">
                            <div class="text-sm font-medium">{{ auth()->user()->name ?? 'Admin' }}</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">{{ auth()->user()?->roleLabel() ?? 'Team Member' }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-lg bg-slate-900 px-3 py-2 text-sm font-medium text-white hover:bg-slate-700 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200">Logout</button>
                    </form>
                </div>
            </header>

            <main class="p-4 lg:p-8">
                @if (session('status'))
                    <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>

        <div class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" x-cloak></div>
    </div>
</body>
</html>
