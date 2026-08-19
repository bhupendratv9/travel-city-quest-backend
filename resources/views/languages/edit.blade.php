@extends('layouts.master')

@section('content')

<div class="mx-auto">

    <div class="mb-8">

        <h1 class="text-4xl font-black text-on-surface">
            Edit Language
        </h1>

        <p class="text-on-surface-variant mt-2">
            Update language information.
        </p>

    </div>

    <form
        action="{{ route('languages.update', $language->id) }}"
        method="POST">

        @method('PUT')

        @include('languages._form')

    </form>

</div>

@endsection