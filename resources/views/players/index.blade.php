@extends('layouts.master')

@section('content')

<div class="mx-auto">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-8 flex-wrap gap-4">

        <div>
            <h1 class="text-4xl font-black text-on-surface">
                Players
            </h1>

            <p class="text-on-surface-variant mt-2">
                Manage all registered players
            </p>
        </div>

    </div>

    {{-- TABLE --}}
    <div class="overflow-hidden rounded-3xl border border-outline-variant bg-surface-container-low">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-[#081B4B] text-white">

                    <tr>
                        <th class="px-6 py-5 text-left">#</th>
                        <th class="px-6 py-5 text-left">User</th>
                        <th class="px-6 py-5 text-left">Type</th>
                        <th class="px-6 py-5 text-left">Status</th>
                        <th class="px-6 py-5 text-right">Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($players as $player)

                    <tr class="border-t border-outline-variant">

                        {{-- ID --}}
                        <td class="px-6 py-5">
                            {{ $loop->iteration }}
                        </td>

                        {{-- USER --}}
                        <td class="px-6 py-5">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-xl overflow-hidden border">

                                    <img src="{{ $player->image ? asset($player->image) : asset('images/default-user.png') }}"
                                        class="w-full h-full object-cover">

                                </div>

                                <div>
                                    <div class="font-semibold">
                                        {{ $player->name }}
                                    </div>

                                    <div class="text-sm text-on-surface-variant">
                                        {{ $player->email }}
                                    </div>
                                </div>

                            </div>

                        </td>

                        {{-- TYPE --}}
                        <td class="px-6 py-5 capitalize">
                            {{ $player->type ?? 'guest' }}
                        </td>

                        {{-- STATUS --}}
                        <td class="px-6 py-5">

                            @if($player->is_active)

                            <span class="bg-green-500/10 text-green-400 px-4 py-2 rounded-xl text-sm">
                                Active
                            </span>

                            @else

                            <span class="bg-red-500/10 text-red-400 px-4 py-2 rounded-xl text-sm">
                                Inactive
                            </span>

                            @endif

                        </td>

                        {{-- ACTION --}}
                        <td class="px-6 py-5 text-right">

                            <a href="{{ route('players.show', $player->id) }}"
                                class="bg-primary/10 text-primary p-3 rounded-xl inline-flex">

                                👁

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center py-10 text-gray-500">
                            No Players Found
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-8">
        {{ $players->links() }}
    </div>

</div>

@endsection