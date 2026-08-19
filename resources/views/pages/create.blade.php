@extends('layouts.master')

@section('content')

<div class="p-6">

    <h1 class="text-2xl font-bold mb-6">
        Create Page
    </h1>

    <form
        action="{{ route('pages.store') }}"
        method="POST">

        @include('pages._form')

    </form>

</div>

@endsection