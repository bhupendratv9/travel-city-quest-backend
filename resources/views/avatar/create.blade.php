@extends('layouts.master')

@section('content')

<div class="mx-auto">

    <div class="mb-8">

        <h1 class="text-4xl font-black text-on-surface">
            Create Avatar
        </h1>

        <p class="text-on-surface-variant mt-2">
            Add a new avatar image and publish status.
        </p>

    </div>

    <form
        action="{{ route('avatar.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @include('avatar._form')

    </form>

</div>

@endsection