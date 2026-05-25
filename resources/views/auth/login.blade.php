<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Startup India Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1.05fr_.95fr]">
        <section class="hidden overflow-hidden bg-slate-900 lg:block">
            <div class="relative flex h-full flex-col justify-between p-12">
                <div class="absolute inset-0 opacity-40" style="background-image: radial-gradient(circle at 20% 20%, #38bdf8 0, transparent 34%), radial-gradient(circle at 78% 35%, #22c55e 0, transparent 30%), linear-gradient(135deg, #0f172a, #020617);"></div>
                <div class="relative">
                    <div class="mb-12 flex items-center gap-3">
                        <div class="grid h-11 w-11 place-items-center rounded-lg bg-white font-bold text-slate-950">SI</div>
                        <div>
                            <div class="font-semibold">Startup India</div>
                            <div class="text-sm text-slate-300">Progress Monitoring Dashboard</div>
                        </div>
                    </div>
                    <h1 class="max-w-xl text-5xl font-semibold leading-tight tracking-tight">One platform for admins, founders, and investors to move startup growth forward.</h1>
                </div>
                <div class="relative grid max-w-xl grid-cols-3 gap-4">
                    <div class="rounded-lg border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <div class="text-2xl font-semibold">28</div>
                        <div class="text-sm text-slate-300">States tracked</div>
                    </div>
                    <div class="rounded-lg border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <div class="text-2xl font-semibold">12+</div>
                        <div class="text-sm text-slate-300">Sectors</div>
                    </div>
                    <div class="rounded-lg border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <div class="text-2xl font-semibold">Live</div>
                        <div class="text-sm text-slate-300">Analytics</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-md">
                <div class="mb-8 lg:hidden">
                    <div class="mb-4 grid h-11 w-11 place-items-center rounded-lg bg-white font-bold text-slate-950">SI</div>
                    <h1 class="text-3xl font-semibold">Startup India Dashboard</h1>
                </div>

                <div class="rounded-lg border border-white/10 bg-white p-8 text-slate-900 shadow-2xl">
                    <h2 class="text-2xl font-semibold">Portal login</h2>
                    <p class="mt-2 text-sm text-slate-500">Use your role-based credentials to continue.</p>

                    <form method="POST" action="{{ route('login.store') }}" autocomplete="off" class="mt-8 space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="text-sm font-medium">Email</label>
                            <input id="email" name="email" type="email" value="" autocomplete="off" required autofocus class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                            @error('email')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="text-sm font-medium">Password</label>
                            <input id="password" name="password" type="password" autocomplete="new-password" required class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                            @error('password')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                            Remember me
                        </label>

                        <button class="w-full rounded-lg bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Sign in</button>
                    </form>

                    <div class="mt-6 border-t border-slate-200 pt-6 text-center">
                        <p class="text-sm text-slate-500">New to the portal?</p>
                        <a href="{{ route('register') }}" class="mt-3 inline-flex w-full items-center justify-center rounded-lg border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50">
                            Create founder or investor account
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
