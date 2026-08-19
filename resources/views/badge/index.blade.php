@extends('layouts.master')

@section('content')

<div class="mx-auto">

    <div class="flex items-center justify-between flex-wrap gap-4 mb-8">

        <div>

            <h1 class="text-4xl font-black text-on-surface">
                Badge Tiers
            </h1>

            <p class="text-on-surface-variant mt-2">
                Manage leaderboard badge tiers.
            </p>

        </div>

        <a
            href="{{ route('badge.create') }}"
            class="inline-flex items-center gap-2 bg-primary hover:bg-primary/90 text-white font-semibold px-6 py-4 rounded-2xl transition">

            <span class="material-symbols-outlined">
                add
            </span>

            Add Badge

        </a>

    </div>


    @if(session('success'))

    <div class="mb-6 bg-green-500/10 border border-green-500 text-green-400 px-6 py-4 rounded-2xl">
        {{ session('success') }}
    </div>

    @endif


    <div class="overflow-hidden rounded-3xl border border-outline-variant bg-surface-container-low">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-[#081B4B] text-white">

                    <tr>

                        <th class="px-6 py-5 text-left">
                            Tier
                        </th>

                        <th class="px-6 py-5 text-left">
                            Badge
                        </th>

                        <th class="px-6 py-5 text-left">
                            Threshold
                        </th>

                        <th class="px-6 py-5 text-left">
                            Icon
                        </th>

                        <th class="px-6 py-5 text-right">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($badges as $badge)

                    <tr class="border-t border-outline-variant">

                        <td class="px-6 py-5 text-on-surface font-semibold">
                            {{ $badge->tier }}
                        </td>

                        <td class="px-6 py-5 text-on-surface">
                            {{ $badge->name }}
                        </td>

                        <td class="px-6 py-5 text-on-surface">

                            {{ number_format($badge->min_points) }}

                            -

                            {{ $badge->max_points
                                ? number_format($badge->max_points)
                                : '∞' }}

                            pts

                        </td>

                        <td class="px-6 py-5">

                            @if($badge->icon)

                            <img
                                src="{{ asset($badge->icon) }}"
                                class="w-12 h-12 object-contain">

                            @endif

                        </td>

                        <td class="px-6 py-5">

                            <div class="flex items-center justify-end gap-3">

                                <a
                                    href="{{ route('badge.edit', $badge->id) }}"
                                    class="inline-flex items-center justify-center bg-primary/10 hover:bg-primary/20 text-primary p-3 rounded-2xl transition">

                                    <span class="material-symbols-outlined">
                                        edit
                                    </span>

                                </a>

                                <form
                                    action="{{ route('badge.destroy', $badge->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this badge?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex items-center justify-center bg-red-500/10 hover:bg-red-500/20 text-red-400 p-3 rounded-2xl transition">

                                        <span class="material-symbols-outlined">
                                            delete
                                        </span>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="px-6 py-20 text-center">

                            <span class="material-symbols-outlined text-7xl text-outline">
                                military_tech
                            </span>

                            <h2 class="text-2xl font-bold text-on-surface mt-4">
                                No Badges Found
                            </h2>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-8">
        {{ $badges->links() }}
    </div>

</div>

@endsection