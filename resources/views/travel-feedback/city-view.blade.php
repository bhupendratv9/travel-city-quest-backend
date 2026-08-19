@extends('layouts.master')

@section('content')

<div class="mx-auto">

    <div class="flex items-center justify-between mb-8">

        <div>
            <h1 class="text-4xl font-black">
                Interested Players
            </h1>

            <p class="text-gray-500 mt-2">
                {{ $cityName }}
            </p>
        </div>

        <a href="{{ route('travel-feedback.index') }}"
            class="bg-primary text-white px-6 py-4 rounded-2xl">
            Back
        </a>

    </div>

    <div class="overflow-hidden rounded-3xl border bg-surface-container-low">

        <table class="w-full">

            <thead class="bg-[#081B4B] text-white">
                <tr>
                    <th class="px-6 py-5 text-left">Player Name</th>
                    <th class="px-6 py-5 text-left">Email</th>
                    <th class="px-6 py-5 text-left">Visited Before</th>
                    <th class="px-6 py-5 text-left">Visit Again</th>
                    <th class="px-6 py-5 text-left">Would Like To Visit</th>
                    <th class="px-6 py-5 text-left">Date</th>
                </tr>
            </thead>

            <tbody>

                @forelse($users as $user)
                <tr class="border-t">

                    <td class="px-6 py-5">
                        {{ $user->name ?? '-' }}
                    </td>

                    <td class="px-6 py-5">
                        {{ $user->email ?? '-' }}
                    </td>

                    <td class="px-6 py-5">
                        {{ ucfirst($user->visited_before ?? '-') }}
                    </td>

                    <td class="px-6 py-5">
                        {{ ucfirst($user->visit_again ?? '-') }}
                    </td>

                    <td class="px-6 py-5">
                        {{ ucfirst($user->would_like_to_visit ?? '-') }}
                    </td>

                    <td class="px-6 py-5">
                        {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y h:i A') }}
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-10 text-gray-500">
                        No interested players found
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection