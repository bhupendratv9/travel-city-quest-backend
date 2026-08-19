@extends('layouts.master')

@section('content')

<div class="mx-auto">

    <div class="flex items-center justify-between flex-wrap gap-4 mb-8">

        <div>

            <h1 class="text-4xl font-black text-on-surface">
                Languages
            </h1>

            <p class="text-on-surface-variant mt-2">
                Manage application languages.
            </p>

        </div>

        <a
            href="{{ route('languages.create') }}"
            class="inline-flex items-center gap-2 bg-primary hover:bg-primary/90 text-white font-semibold px-6 py-4 rounded-2xl transition">

            <span class="material-symbols-outlined">
                add
            </span>

            Add Language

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

                        <th class="px-6 py-5 text-left">#</th>

                        <th class="px-6 py-5 text-left">
                            Language Name
                        </th>

                        <th class="px-6 py-5 text-left">
                            Code
                        </th>

                        <th class="px-6 py-5 text-left">
                            Status
                        </th>
                        <th class="px-6 py-5 text-left">
                            Default
                        </th>

                        <th class="px-6 py-5 text-right">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($languagesa as $language)

                    <tr class="border-t border-outline-variant">

                        <td class="px-6 py-5">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-5 font-semibold">
                            {{ $language->name }}
                        </td>

                        <td class="px-6 py-5">
                            {{ strtoupper($language->code) }}
                        </td>

                        <td class="px-6 py-5">

                            @if($language->is_active)

                            <span class="bg-green-500/10 text-green-400 px-4 py-2 rounded-xl text-sm">
                                Active
                            </span>

                            @else

                            <span class="bg-red-500/10 text-red-400 px-4 py-2 rounded-xl text-sm">
                                Inactive
                            </span>

                            @endif

                        </td>
                        <td class="px-6 py-5">

                            @if($language->is_default)

                            <span class="bg-blue-500/10 text-blue-400 px-4 py-2 rounded-xl text-sm">
                                Default
                            </span>

                            @else

                            <span class="text-on-surface-variant">
                                —
                            </span>

                            @endif

                        </td>
                        <td class="px-6 py-5">

                            <div class="flex items-center justify-end gap-3">

                                <a
                                    href="{{ route('languages.edit', $language->id) }}"
                                    class="inline-flex items-center justify-center bg-primary/10 hover:bg-primary/20 text-primary p-3 rounded-2xl transition">

                                    <span class="material-symbols-outlined">
                                        edit
                                    </span>

                                </a>

                                <form
                                    action="{{ route('languages.destroy', $language->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this language?')">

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
                                language
                            </span>

                            <h2 class="text-2xl font-bold text-on-surface mt-4">
                                No Languages Found
                            </h2>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


</div>

@endsection