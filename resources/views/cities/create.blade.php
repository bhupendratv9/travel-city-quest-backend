@extends('layouts.master')

@section('content')

<div class="mx-auto">

    <div class="mb-8">

        <h1 class="text-4xl font-black text-on-surface">
            Create City
        </h1>

        <p class="text-on-surface-variant mt-2">
            Add a new city and state.
        </p>

    </div>

    <form
        action="{{ route('cities.store') }}"
        method="POST">

        @include('cities._form')

    </form>

</div>

@endsection