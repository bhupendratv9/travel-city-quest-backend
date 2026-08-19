@extends('layouts.master')

@section('content')

@php
$activeLanguage = $languages
->where('code', $currentLanguage)
->first();
@endphp

<div class="mx-auto">

    <div class="flex items-center justify-between flex-wrap gap-4 mb-8">

        <div>

            <h1 class="text-4xl font-black text-on-surface">
                Cities
            </h1>

            <p class="text-on-surface-variant mt-2">
                Manage cities and states.
            </p>

        </div>

        <a
            href="{{ route('cities.create') }}"
            class="inline-flex items-center gap-2 bg-primary hover:bg-primary/90 text-white font-semibold px-6 py-4 rounded-2xl transition">

            <span class="material-symbols-outlined">
                add
            </span>

            Add City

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
                            #
                        </th>

                        <th class="px-6 py-5 text-left">
                            {{ __('messages.city_name') }}
                        </th>

                        <th class="px-6 py-5 text-left">
                            {{ __('messages.state_name') }}
                        </th>

                        <th class="px-6 py-5 text-left">
                            {{ __('messages.status') }}
                        </th>

                        <th class="px-6 py-5 text-left">
                            Translation
                        </th>

                        <th class="px-6 py-5 text-right">
                            {{ __('messages.actions') }}
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($cities as $city)

                    <tr class="border-t border-outline-variant">

                        <td class="px-6 py-5 text-on-surface">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-5 text-on-surface font-semibold">
                            {{ translate_field($city->city_name, $currentLanguage) }}
                        </td>

                        <td class="px-6 py-5 text-on-surface">
                            {{ translate_field($city->state_name, $currentLanguage) }}
                        </td>

                        <td class="px-6 py-5">

                            @if($city->status)

                            <span class="bg-green-500/10 text-green-400 px-4 py-2 rounded-xl text-sm">
                                {{ __('messages.active') }}
                            </span>

                            @else

                            <span class="bg-red-500/10 text-red-400 px-4 py-2 rounded-xl text-sm">
                                {{ __('messages.inactive') }}
                            </span>

                            @endif

                        </td>
                        <td class="px-6 py-5">

                            @php
                            $progress = $city->translation_progress;
                            @endphp

                            <div class="w-32 bg-gray-200 rounded-full h-3">
                                <div
                                    class="bg-green-500 h-3 rounded-full"
                                    style="width: {{ $progress }}%">
                                </div>
                            </div>

                            <span class="text-sm">
                                {{ $progress }}%
                            </span>

                        </td>

                        <td class="px-6 py-5">

                            <div class="flex items-center justify-end gap-3">
                                <form
                                    action="{{ route('cities.translate', $city->id) }}"
                                    method="POST">

                                    @csrf

                                    <input
                                        type="hidden"
                                        name="page"
                                        value="{{ request('page', 1) }}">

                                    <button
                                        type="submit"
                                        onclick="return confirm('Translate missing content?')"
                                        class="inline-flex items-center justify-center bg-blue-500/10 hover:bg-blue-500/20 text-blue-500 p-3 rounded-2xl transition">

                                        <span class="material-symbols-outlined">
                                            translate
                                        </span>

                                    </button>

                                </form>
                                <a
                                    href="{{ route('cities.edit', $city->id) }}"
                                    class="inline-flex items-center justify-center bg-primary/10 hover:bg-primary/20 text-primary p-3 rounded-2xl transition">

                                    <span class="material-symbols-outlined">
                                        edit
                                    </span>

                                </a>

                                <form
                                    action="{{ route('cities.destroy', $city->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this city?')">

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
                                location_city
                            </span>

                            <h2 class="text-2xl font-bold text-on-surface mt-4">
                                No Cities Found
                            </h2>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-8">
        {{ $cities->links() }}
    </div>

</div>

@endsection