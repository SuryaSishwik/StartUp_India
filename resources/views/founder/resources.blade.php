@extends('layouts.app', [
    'title' => 'Founder Resources | Startup India',
    'heading' => 'Founder Resources',
    'subheading' => 'Reference material for recognition, funding, and compliance readiness.',
])

@section('content')
    <div class="grid gap-6 md:grid-cols-3">
        @foreach ([
            ['Recognition Checklist', 'Prepare DPIIT details, founder information, sector, location, and proof documents.'],
            ['Funding Readiness', 'Keep traction, capital requirement, business model, and use-of-funds notes current.'],
            ['Review Timeline', 'Track pending, under review, approved, and rejected statuses from your applications portal.'],
        ] as [$title, $body])
            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="font-semibold">{{ $title }}</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $body }}</p>
            </section>
        @endforeach
    </div>
@endsection
