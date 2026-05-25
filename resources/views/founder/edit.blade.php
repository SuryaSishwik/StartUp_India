@extends('layouts.app', [
    'title' => 'Edit Application | Startup India',
    'heading' => 'Edit Funding Application',
    'subheading' => 'Update your funding request before admin approval.',
])

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="POST" action="{{ route('founder.applications.update', $startup) }}">
            @method('PUT')
            @include('founder.form')
        </form>
    </section>
@endsection
