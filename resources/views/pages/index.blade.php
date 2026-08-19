@extends('layouts.master')

@section('content')

<div class="mx-auto">

    <div class="flex items-center justify-between flex-wrap gap-4 mb-8">

        <div>

            <h1 class="text-4xl font-black text-on-surface">
                Pages
            </h1>

            <p class="text-on-surface-variant mt-2">
                Manage application pages and content.
            </p>

        </div>

        <a
            href="{{ route('pages.create') }}"
            class="inline-flex items-center gap-2 bg-primary hover:bg-primary/90 text-white font-semibold px-6 py-4 rounded-2xl transition">

            <span class="material-symbols-outlined">
                add
            </span>

            Create Page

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
                            Page Name
                        </th>

                        <th class="px-6 py-5 text-left">
                            Slug
                        </th>

                        <th class="px-6 py-5 text-left">
                            Status
                        </th>

                        <th class="px-6 py-5 text-left">
                            Translation
                        </th>

                        <th class="px-6 py-5 text-right">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($pages as $page)

                    <tr class="border-t border-outline-variant">

                        <td class="px-6 py-5 text-on-surface">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-5 text-on-surface font-semibold">
                            {{ $page->page_name }}
                        </td>

                        <td class="px-6 py-5 text-on-surface">
                            {{ $page->page_slug }}
                        </td>

                        <td class="px-6 py-5">

                            @if($page->status)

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

                            @php
                            $progress = $page->translation_progress;
                            @endphp

                            <div class="w-full bg-gray-200 rounded-full h-3">

                                <div
                                    class="bg-green-500 h-3 rounded-full"
                                    style="width: {{ $progress }}%">
                                </div>

                            </div>

                            <span class="text-sm mt-1 inline-block">
                                {{ $progress }}%
                            </span>

                        </td>
                        <td class="px-6 py-5">

                            <div class="flex items-center justify-end gap-3">
                                <form
                                    action="{{ route('pages.translate', $page->id) }}"
                                    method="POST">

                                    @csrf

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
                                    href="{{ route('pages.edit', $page->id) }}"
                                    class="inline-flex items-center justify-center bg-primary/10 hover:bg-primary/20 text-primary p-3 rounded-2xl transition">

                                    <span class="material-symbols-outlined">
                                        edit
                                    </span>

                                </a>

                                <form
                                    action="{{ route('pages.destroy', $page->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this page?')">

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
                                description
                            </span>

                            <h2 class="text-2xl font-bold text-on-surface mt-4">
                                No Pages Found
                            </h2>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-8">

        {{ $pages->links() }}

    </div>

</div>

@endsection