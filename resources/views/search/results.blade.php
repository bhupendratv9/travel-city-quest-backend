@extends('layouts.master')

@section('content')

<div class=" mx-auto">

    <h1 class="text-2xl font-bold mb-6">
        Search Results for "{{ $query }}"
    </h1>

    @forelse($results as $result)

    <a href="{{ $result['url'] }}"
        class="group block rounded-2xl bg-white/50 backdrop-blur-sm p-4 shadow mb-3 hover:bg-white/70 transition-all duration-300">

        <div class="font-semibold transition-all duration-300 group-hover:text-black">
            {{ $result['title'] }}
        </div>

        <div class="text-sm text-gray-500 transition-all duration-300 group-hover:text-gray-700">
            {{ $result['type'] }}
        </div>

    </a>

    @empty

    <div class="bg-red-50 text-red-600 p-4 rounded">
        No results found.
    </div>

    @endforelse

</div>

@endsection