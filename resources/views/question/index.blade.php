@extends('layouts.master')

@section('title', 'Questions Library')

@section('content')

{{-- Header Section --}}


<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">

    @php
    $selectedDate = request('date');

    $isPastDate = $selectedDate &&
    \Carbon\Carbon::parse($selectedDate)->lt(now()->startOfDay());
    @endphp

    {{-- Left Content --}}
    <div>

        <h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">
            Questions Library
        </h2>

        <p class="text-on-surface-variant font-body-md">
            Manage and curate the global database of urban exploration challenges.
        </p>

    </div>

    {{-- Right Buttons --}}
    <div class="flex items-center gap-4 ml-auto">

        {{-- Calendar Button --}}
        <a href="{{ route('question.calendar') }}"
            class="px-8 py-4 bg-secondary text-on-secondary font-label-bold rounded-xl flex items-center gap-3 hover:opacity-90 transition-all">

            <span class="material-symbols-outlined">
                calendar_month
            </span>

            Calendar View

        </a>

        {{-- Add Question Button --}}
        @if(!$isPastDate)

        <a href="{{ route('question.create') }}"
            class="px-8 py-4 bg-primary text-on-primary font-label-bold rounded-xl flex items-center gap-3 hover:opacity-90 active:scale-95 transition-all shadow-lg shadow-primary/20">

            <span class="material-symbols-outlined">
                library_add
            </span>

            Add New Question

        </a>

        @endif

    </div>

</div>



{{-- Filter Bar --}}
<form method="GET"
    action="{{ route('question.index') }}"
    class="glass-card rounded-2xl p-6 mb-8 flex flex-wrap items-end gap-6">
    <input type="hidden"
        name="date"
        value="{{ request('date', $date ?? now()->toDateString()) }}">
    {{-- City --}}
    <div class="flex flex-col gap-2">

        <label class="font-label-bold text-caption text-outline uppercase tracking-wider">
            City Location
        </label>

        <div class="relative">

            <select name="city"
                class="bg-surface-container-highest text-on-surface border-none rounded-lg px-4 py-2 pr-10 appearance-none focus:ring-1 focus:ring-primary min-w-[180px]">

                <option value="">All Cities</option>

                @foreach($cities as $city)

                <option value="{{ translate_field($city, 'en') }}"
                    {{ request('city') == translate_field($city, 'en') ? 'selected' : '' }}>

                    {{ translate_field($city, 'en') }}

                </option>

                @endforeach

            </select>

            <span class="material-symbols-outlined absolute right-2 top-2 pointer-events-none text-on-surface-variant">
                expand_more
            </span>

        </div>

    </div>

    {{-- Status --}}
    <div class="flex flex-col gap-2">

        <label class="font-label-bold text-caption text-outline uppercase tracking-wider">
            Status
        </label>

        <div class="relative">

            <select name="status"
                class="bg-surface-container-highest text-on-surface border-none rounded-lg px-4 py-2 pr-10 appearance-none focus:ring-1 focus:ring-primary min-w-[140px]">

                <option value="">All</option>

                <option value="active"
                    {{ request('status') == 'active' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="draft"
                    {{ request('status') == 'draft' ? 'selected' : '' }}>
                    Drafts
                </option>

                <option value="archived"
                    {{ request('status') == 'archived' ? 'selected' : '' }}>
                    Archived
                </option>

            </select>

            <span class="material-symbols-outlined absolute right-2 top-2 pointer-events-none text-on-surface-variant">
                filter_list
            </span>

        </div>

    </div>
    {{-- Week Date Filter --}}
    <div class="flex flex-col gap-2">

        <label class="font-label-bold text-caption text-outline uppercase tracking-wider">
            Week Range
        </label>

        <div class="flex items-center gap-2">

            <input type="date"
                name="from_date"
                value="{{ request('from_date') }}"
                class="bg-surface-container-highest text-on-surface border-none rounded-lg px-4 py-2 focus:ring-1 focus:ring-primary">

            <span class="text-on-surface-variant">→</span>

            <input type="date"
                name="to_date"
                value="{{ request('to_date') }}"
                class="bg-surface-container-highest text-on-surface border-none rounded-lg px-4 py-2 focus:ring-1 focus:ring-primary">

        </div>
    </div>

    {{-- Search --}}
    <div class="flex flex-col gap-2 flex-1 min-w-[240px]">

        <label class="font-label-bold text-caption text-outline uppercase tracking-wider">
            Search
        </label>

        <input type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search questions..."
            class="bg-surface-container-highest text-on-surface border-none rounded-lg px-4 py-2 focus:ring-1 focus:ring-primary">

    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-3">

        <button type="submit"
            class="px-5 py-2.5 bg-primary text-on-primary rounded-lg font-label-bold hover:opacity-90 transition-all">

            Apply Filters

        </button>

        <a href="{{ route('question.index') }}"
            class="flex items-center gap-2 text-primary font-label-bold hover:underline underline-offset-4">

            <span class="material-symbols-outlined">
                restart_alt
            </span>

            Reset

        </a>

    </div>

</form>

{{-- Questions List --}}
<div class="flex flex-col gap-6">

    @forelse($questions as $question)

    <div class="glass-card rounded-2xl overflow-hidden flex flex-col md:flex-row hover:bg-surface-container/50 transition-colors group
            {{ $question->status === 'draft' ? 'opacity-60' : '' }}">

        {{-- Thumbnail Gallery --}}
        <div class="w-full md:w-64 h-48 flex-shrink-0 overflow-hidden
                {{ $question->status === 'draft' ? 'grayscale' : '' }}">

            <div class="grid grid-cols-4 grid-rows-2 gap-1 w-full h-full p-1">

                @php
                $answers = $question->answers
                ->whereNotNull('image_url')
                ->take(8);
                @endphp

                @if($answers->count())

                @foreach($answers as $answer)

                <div class="overflow-hidden rounded-md bg-surface-container-highest">

                    <img
                        src="{{ asset($answer->image_url) }}"
                        alt="{{ translate_field($question->title) }}"
                        class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">

                </div>

                @endforeach

                @for($i = $answers->count(); $i < 8; $i++)

                    <div class="bg-surface-container-highest rounded-md flex items-center justify-center">

                    <span class="material-symbols-outlined text-outline-variant text-sm">
                        image
                    </span>

            </div>

            @endfor

            @else

            @for($i = 0; $i < 8; $i++)

                <div class="bg-surface-container-highest rounded-md flex items-center justify-center">

                <span class="material-symbols-outlined text-outline-variant text-sm">
                    image
                </span>

        </div>

        @endfor

        @endif

    </div>

</div>

{{-- Content --}}
<div class="flex-1 p-6 flex flex-col justify-between">

    <div>

        {{-- Top Row --}}
        <div class="flex justify-between items-start mb-3">

            <div class="flex items-center gap-3 flex-wrap">

                <span class="bg-surface-container-highest px-3 py-1 rounded text-caption font-label-bold text-on-surface-variant">
                    ID: #QUEST-{{ $question->id }}
                </span>

                <span class="text-caption font-label-bold text-primary flex items-center gap-1">

                    <span class="material-symbols-outlined !text-[14px]">
                        {{ $question->question_type_icon }}
                    </span>
                    {{ translate_field($question->question_type, $currentLanguage) }}

                </span>

            </div>

            {{-- Difficulty --}}
            <span class="px-3 py-1 rounded-full text-[12px] font-label-bold
                            @if($question->difficulty === 'easy')
                                bg-surface-variant text-on-surface-variant
                            @elseif($question->difficulty === 'medium')
                                bg-secondary-container/30 text-secondary
                            @else
                                bg-error-container/30 text-status-error
                            @endif">

                {{ strtoupper($question->difficulty) }}

            </span>

        </div>

        {{-- Title --}}
        <h3 class="text-body-lg font-headline-md font-semibold text-on-surface mb-2 group-hover:text-primary transition-colors">

            {{ translate_field($question->title, $currentLanguage) }}

        </h3>

        @php
        $trivias = $question->trivia[$currentLanguage] ?? [];
        @endphp

        @if(is_array($trivias))
        <ul class="list-disc pl-5 space-y-2 mb-2">
            @foreach($trivias as $trivia)
            <li>{{ $trivia }}</li>
            @endforeach
        </ul>
        @else
        <p>{{ $trivias }}</p>
        @endif

        {{-- Location --}}
        <div class="flex items-center gap-2 text-on-surface-variant mt-6">

            <span class="material-symbols-outlined !text-[18px]">
                location_on
            </span>

            <span class="text-body-md">

                {{ translate_field($question->city) }}
            </span>

            <span class="material-symbols-outlined !text-[18px]">
                event
            </span>

            <span class="text-body-md">
                {{ $question->display_date->format('d-m-Y') }}
            </span>

        </div>

    </div>

    {{-- Footer --}}
    <div class="flex items-center justify-between mt-6 pt-4 border-t border-outline-variant/20">

        {{-- Answers Count --}}
        <div class="flex items-center gap-2 text-on-surface-variant text-sm">

            <span class="material-symbols-outlined text-[18px]">
                image
            </span>

            <span>
                {{ $question->answers->count() }} Answers
            </span>

        </div>
        @if(!$isPastDate)
        {{-- Actions --}}
        <div class="flex items-center gap-2">

            {{-- Edit --}}
            <a href="{{ route('question.edit', $question) }}"
                class="p-2 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-highest transition-all">

                <span class="material-symbols-outlined">
                    edit
                </span>

            </a>

            {{-- Delete --}}
            <form method="POST"
                action="{{ route('question.destroy', $question) }}"
                onsubmit="return confirm('Delete this question?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                    class="p-2 rounded-lg text-on-surface-variant hover:text-status-error hover:bg-error-container/20 transition-all">

                    <span class="material-symbols-outlined">
                        delete
                    </span>

                </button>

            </form>

        </div>
        @endif
    </div>

</div>

</div>

@empty

<div class="glass-card rounded-2xl p-12 text-center">

    <div class="flex flex-col items-center gap-4">

        <span class="material-symbols-outlined text-6xl text-outline-variant">
            quiz
        </span>

        <h3 class="text-xl font-semibold text-on-surface">
            No Questions Found
        </h3>

        <p class="text-on-surface-variant">
            Try adjusting your filters or create a new question.
        </p>

        <a href="{{ route('question.create') }}"
            class="mt-2 px-6 py-3 bg-primary text-on-primary rounded-xl font-label-bold">

            Add Question

        </a>

    </div>

</div>

@endforelse

</div>

{{-- Pagination --}}
<div class="mt-12">

    {{ $questions->withQueryString()->links() }}

</div>

@endsection