@extends('layouts.master')

@section('content')

<div class=" mx-auto">

    <div class="mb-8">

        <h1 class="text-4xl font-black text-on-surface">
            Edit Avatar
        </h1>

        <p class="text-on-surface-variant mt-2">
            Update avatar details and image.
        </p>

    </div>

    <form
        action="{{ route('avatar.update', $avatar->id) }}"
        method="POST"
        enctype="multipart/form-data">

        @include('avatar._form')

    </form>

</div>

@endsection