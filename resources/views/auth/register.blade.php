<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account | Startup India Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white antialiased">
    <main class="flex min-h-screen items-center justify-center px-6 py-12">
        <section class="w-full max-w-lg rounded-lg border border-white/10 bg-white p-8 text-slate-900 shadow-2xl">
            <div class="mb-8">
                <div class="mb-4 grid h-11 w-11 place-items-center rounded-lg bg-slate-950 font-bold text-white">SI</div>
                <h1 class="text-2xl font-semibold">Create portal account</h1>
                <p class="mt-2 text-sm text-slate-500">Choose one role. New users can register only as a Startup Founder or Investor.</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" autocomplete="off" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="text-sm font-medium">Full Name</label>
                    <input id="name" name="name" value="{{ old('name') }}" required autofocus class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                    @error('name') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="text-sm font-medium">Email</label>
                    <input id="email" name="email" type="email" value="" autocomplete="off" required class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                    @error('email') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <fieldset>
                    <legend class="text-sm font-medium">Portal Type</legend>
                    <div class="mt-2 grid gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-300 p-4 hover:bg-slate-50">
                            <input type="radio" name="role" value="{{ \App\Models\User::ROLE_FOUNDER }}" @checked(old('role') === \App\Models\User::ROLE_FOUNDER) class="mt-1 text-sky-600 focus:ring-sky-500">
                            <span>
                                <span class="block text-sm font-semibold">Startup Founder</span>
                                <span class="mt-1 block text-xs leading-5 text-slate-500">Apply for startup funding and track admin verification.</span>
                            </span>
                        </label>
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-300 p-4 hover:bg-slate-50">
                            <input type="radio" name="role" value="{{ \App\Models\User::ROLE_INVESTOR }}" @checked(old('role') === \App\Models\User::ROLE_INVESTOR) class="mt-1 text-sky-600 focus:ring-sky-500">
                            <span>
                                <span class="block text-sm font-semibold">Investor</span>
                                <span class="mt-1 block text-xs leading-5 text-slate-500">View approved startups and pledge investments.</span>
                            </span>
                        </label>
                    </div>
                    @error('role') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </fieldset>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="password" class="text-sm font-medium">Password</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                        @error('password') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="text-sm font-medium">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                    </div>
                </div>

                <button class="w-full rounded-lg bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Create account</button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm font-semibold text-sky-700 hover:text-sky-800">Back to login</a>
            </div>
        </section>
    </main>
</body>
</html>
