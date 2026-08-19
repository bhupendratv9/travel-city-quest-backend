@extends('layouts.master')

@section('content')

<div class="mx-auto">

    <div class="flex items-center justify-between mb-8">

        <div>
            <h1 class="text-4xl font-black text-on-surface">
                Travel Promotions
            </h1>

            <p class="text-on-surface-variant mt-2">
                Manage players travel promotion data
            </p>
        </div>

    </div>

    <div class="overflow-hidden rounded-3xl border border-outline-variant bg-surface-container-low">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-[#081B4B] text-white">
                    <tr>
                        <th class="px-6 py-5 text-left">#</th>
                        <th class="px-6 py-5 text-left">Player</th>
                        <th class="px-6 py-5 text-left">Total Cities Added</th>
                        <th class="px-6 py-5 text-left">Total Feedbacks</th>
                        <th class="px-6 py-5 text-right">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($feedbacks as $feedback)

                    <tr class="border-t border-outline-variant">

                        <td class="px-6 py-5">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-5">

                            <div class="font-semibold">
                                {{ $feedback->user?->name ?? 'Guest User' }}
                            </div>

                            <div class="text-sm text-gray-400">
                                {{ $feedback->user?->email }}
                            </div>

                        </td>

                        <td class="px-6 py-5">
                            <span class="bg-blue-500/10 text-blue-400 px-3 py-1 rounded-xl">
                                {{ $feedback->total_cities }}
                            </span>
                        </td>

                        <td class="px-6 py-5">
                            <span class="bg-green-500/10 text-green-400 px-3 py-1 rounded-xl">
                                {{ $feedback->total_feedbacks }}
                            </span>
                        </td>

                        <td class="px-6 py-5 text-right">

                            @if($feedback->user_id)
                            <a href="{{ route('travel-feedback.show', ['id' => $feedback->user_id]) }}"
                                class="bg-primary/10 text-primary p-3 rounded-xl inline-flex">
                                👁
                            </a>
                            @else
                            <span class="text-gray-400">N/A</span>
                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center py-10 text-gray-500">
                            No Promotion Found
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-8">
        {{ $feedbacks->appends([
        'city_page' => request('city_page')
    ])->links() }}
    </div>
    <div class="mt-12">

        <div class="mb-6">
            <h2 class="text-3xl font-black text-on-surface">
                City Wise Interested Players
            </h2>

            <p class="text-on-surface-variant mt-2">
                Download interested players list city wise
            </p>
        </div>

        <div class="overflow-hidden rounded-3xl border border-outline-variant bg-surface-container-low">

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-[#081B4B] text-white">
                        <tr>
                            <th class="px-6 py-5 text-left">City</th>
                            <th class="px-6 py-5 text-center">Interested Players</th>
                            <th class="px-6 py-5 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($cities as $city)

                        <tr class="border-t border-outline-variant">

                            <td class="px-6 py-5 font-semibold">
                                {{ $city->city_name['en'] ?? '-' }}
                            </td>

                            <td class="px-6 py-5 text-center">
                                <span class="bg-blue-500/10 text-blue-400 px-3 py-1 rounded-xl">
                                    {{ $city->total_users }}
                                </span>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('travel-feedback.city-view', $city->city_id) }}"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl">
                                        View
                                    </a>
                                    <a href="{{ route('travel-feedback.download', $city->city_id) }}"
                                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl">
                                        Download Excel
                                    </a>
                                </div>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="3" class="text-center py-10 text-gray-500">
                                No interested players found
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
    <div class="mt-8">
        {{ $cities->appends([
        'feedback_page' => request('feedback_page')
    ])->links() }}
    </div>
</div>

@endsection