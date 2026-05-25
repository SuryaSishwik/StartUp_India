@extends('layouts.app', [
    'title' => 'New Application | Startup India',
    'heading' => 'New Application',
    'subheading' => 'Submit your startup profile for admin review.',
])

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="POST" action="{{ route('founder.applications.store') }}">
            @include('founder.form')
        </form>
    </section>
@endsection
