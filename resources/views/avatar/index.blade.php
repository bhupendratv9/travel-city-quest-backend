@extends('layouts.master')

@section('content')


    {{-- ====================================================== --}}
    {{-- HEADER --}}
    {{-- ====================================================== --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">

        <div>

            <h1 class="text-4xl font-black text-on-surface">
                Avatar Management
            </h1>

            <p class="text-on-surface-variant mt-2">
                Manage all uploaded avatars.
            </p>

        </div>

        <a
            href="{{ route('avatar.create') }}"
            class="inline-flex items-center gap-2 bg-primary hover:bg-primary/90 text-white font-semibold px-6 py-4 rounded-2xl transition">

            <span class="material-symbols-outlined">
                add
            </span>

            Add Avatar

        </a>

    </div>


    {{-- ====================================================== --}}
    {{-- SUCCESS MESSAGE --}}
    {{-- ====================================================== --}}
    @if(session('success'))

    <div class="mb-6 bg-green-500/10 border border-green-500 text-green-400 px-6 py-4 rounded-2xl">
        {{ session('success') }}
    </div>

    @endif


    {{-- ====================================================== --}}
    {{-- GRID --}}
    {{-- ====================================================== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        @forelse($avatars as $avatar)

        <div class="bg-surface-container-low border border-outline-variant rounded-3xl overflow-hidden">

            {{-- IMAGE --}}
            <div class="h-72 bg-surface-container-lowest overflow-hidden">

                @if($avatar->image)

                <img
                    src="{{ asset($avatar->image) }}"
                    class="w-full h-full object-cover">

                @endif

            </div>


            {{-- CONTENT --}}
            <div class="p-6">

                <div class="flex items-start justify-between gap-4">

                    <div>

                        <h2 class="text-xl font-bold text-on-surface">
                            {{ $avatar->name }}
                        </h2>

                        <p class="text-sm text-on-surface-variant mt-2">
                            Avatar Profile
                        </p>

                    </div>

                    <div class="
                        px-3 py-1 rounded-full text-xs font-semibold
                        {{ $avatar->status
                            ? 'bg-green-500/10 text-green-400'
                            : 'bg-red-500/10 text-red-400' }}">

                        {{ $avatar->status ? 'Active' : 'Inactive' }}

                    </div>

                </div>


                {{-- ACTIONS --}}
                <div class="flex items-center gap-3 mt-6">

                    <a
                        href="{{ route('avatar.edit', $avatar->id) }}"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-primary/10 hover:bg-primary/20 text-primary font-semibold px-4 py-3 rounded-2xl transition">

                        <span class="material-symbols-outlined text-[20px]">
                            edit
                        </span>

                        Edit

                    </a>

                    <form
                        action="{{ route('avatar.destroy', $avatar->id) }}"
                        method="POST"
                        onsubmit="return confirm('Delete this avatar?')">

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

            </div>

        </div>

        @empty

        <div class="col-span-12">

            <div class="bg-surface-container-low border border-outline-variant rounded-3xl p-16 text-center">

                <span class="material-symbols-outlined text-7xl text-outline">
                    imagesmode
                </span>

                <h2 class="text-2xl font-bold text-on-surface mt-4">
                    No Avatars Found
                </h2>

                <p class="text-on-surface-variant mt-2">
                    Start by creating your first avatar.
                </p>

            </div>

        </div>

        @endforelse

    </div>


    {{-- PAGINATION --}}
    <div class="mt-10">
        {{ $avatars->links() }}
    </div>

@endsection