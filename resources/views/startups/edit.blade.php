@extends('layouts.app', [
    'title' => 'Edit Startup | Startup India',
    'heading' => 'Edit Startup',
    'subheading' => 'Update application status, sector, state, or funding details.',
])

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="POST" action="{{ route('startups.update', $startup) }}">
            @method('PUT')
            @include('startups._form')
        </form>
    </section>
@endsection
