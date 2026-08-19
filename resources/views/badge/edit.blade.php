@extends('layouts.master')

@section('content')

<div class=" mx-auto">

    <div class="mb-8">

        <h1 class="text-4xl font-black text-on-surface">
            Edit Badge
        </h1>

        <p class="text-on-surface-variant mt-2">
            Update badge information.
        </p>

    </div>

    <form
        action="{{ route('badge.update', $badge->id) }}"
        method="POST"
        enctype="multipart/form-data">

        @include('badge._form')

    </form>

</div>

@endsection