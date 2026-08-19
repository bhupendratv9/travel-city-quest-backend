@extends('layouts.master')

@section('content')

<div class="mx-auto">

    <div class="mb-8">

        <h1 class="text-4xl font-black text-on-surface">
            Create Language
        </h1>

        <p class="text-on-surface-variant mt-2">
            Add a new language.
        </p>

    </div>

    <form
        action="{{ route('languages.store') }}"
        method="POST">

        @include('languages._form')

    </form>

</div>

@endsection