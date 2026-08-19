@extends('layouts.master')

@section('content')

<div class="p-6">

    <h1 class="text-2xl font-bold mb-6">
        Edit Page
    </h1>

    <form
        action="{{ route('pages.update', $page->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        @include('pages._form')

    </form>

</div>

@endsection