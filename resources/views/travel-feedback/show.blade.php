@extends('layouts.master')

@section('content')

<div class="mx-auto">

    <div class="flex items-center justify-between mb-8">

        <h1 class="text-4xl font-black">
            Travel Feedback Details
        </h1>

        <a href="{{ route('travel-feedback.index') }}"
            class="bg-primary text-white px-6 py-4 rounded-2xl">
            Back
        </a>

    </div>

    <div class="bg-surface-container-low border rounded-3xl p-8 mb-8">

        <h2 class="text-2xl font-bold mb-6">
            {{ $user?->name }}
        </h2>

        <div class="grid grid-cols-3 gap-6">

            <div>
                <div class="text-sm text-gray-400">Email</div>
                <div>{{ $user?->email }}</div>
            </div>

            <div>
                <div class="text-sm text-gray-400">Cities Added</div>
                <div>{{ $feedbacks->unique('city_id')->count() }}</div>
            </div>

            <div>
                <div class="text-sm text-gray-400">Total Feedbacks</div>
                <div>{{ $feedbacks->count() }}</div>
            </div>

        </div>

    </div>

    <div class="overflow-hidden rounded-3xl border bg-surface-container-low">

        <table class="w-full">

            <thead class="bg-[#081B4B] text-white">
                <tr>
                    <th class="px-6 py-5 text-left">City</th>
                    <th class="px-6 py-5 text-left">State</th>
                    <th class="px-6 py-5 text-left">Visited Before</th>
                    <th class="px-6 py-5 text-left">Visit Again</th>
                    <th class="px-6 py-5 text-left">Would Like To Visit</th>
                    <th class="px-6 py-5 text-left">Date</th>
                </tr>
            </thead>

            <tbody>

                @foreach($feedbacks as $feedback)

                <tr class="border-t">

                    <td class="px-6 py-5">
                        {{ $feedback->city_name['en'] ?? '-' }}
                    </td>

                    <td class="px-6 py-5">
                        {{ $feedback->state_name['en'] ?? '-' }}
                    </td>

                    <td class="px-6 py-5">
                        {{ ucfirst($feedback->visited_before) }}
                    </td>

                    <td class="px-6 py-5">
                        {{ ucfirst($feedback->visit_again ?? '-') }}
                    </td>

                     <td class="px-6 py-5">
                        {{ ucfirst($feedback->would_like_to_visit ?? '-') }}
                    </td>

                    <td class="px-6 py-5">
                        {{ $feedback->created_at->format('d M Y h:i A') }}
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection