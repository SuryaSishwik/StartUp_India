@extends('layouts.app', [
    'title' => 'Add Startup | Startup India',
    'heading' => 'Add Startup',
    'subheading' => 'Create a new Startup India monitoring record.',
])

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="POST" action="{{ route('startups.store') }}">
            @include('startups._form')
        </form>
    </section>
@endsection
