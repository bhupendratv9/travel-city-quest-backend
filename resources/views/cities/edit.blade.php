@extends('layouts.master')

@section('content')

<div class="mx-auto">

    <div class="mb-8">

        <h1 class="text-4xl font-black text-on-surface">
            Edit City
        </h1>

        <p class="text-on-surface-variant mt-2">
            Update city information.
        </p>

    </div>

    <form
        action="{{ route('cities.update', $city->id) }}"
        method="POST">
        @method('PUT')
        @include('cities._form')

    </form>

</div>

@endsection