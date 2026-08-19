@extends('layouts.master')

@section('title', 'Question Calendar')

@section('content')

@php
use Carbon\Carbon;

$currentMonth = Carbon::create($year, $month, 1);

$daysInMonth = $currentMonth->daysInMonth;
$startDay = $currentMonth->copy()->startOfMonth()->dayOfWeek;

$today = now()->format('Y-m-d');

$calendar = [];
$day = 1;

for ($i = 0; $i < 6; $i++) {

    $week=[];

    for ($j=0; $j < 7; $j++) {

    if (($i===0 && $j < $startDay) || $day> $daysInMonth) {

    $week[] = null;

    } else {

    $week[] = $day;
    $day++;
    }
    }

    $calendar[] = $week;

    if ($day > $daysInMonth) {
    break;
    }
    }
    @endphp



    <div class="mx-auto">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-10">

            <div>

                <h2 class="font-headline-lg text-headline-lg text-on-surface">
                    Questions Calendar
                </h2>

                <p class="text-on-surface-variant mt-1">
                    Select a date to explore available questions.
                </p>

            </div>

            <div class="flex items-center gap-3">
                <a
                    href="{{ route('question.bulk-upload.form') }}"
                    class="px-6 py-3 rounded-xl bg-primary text-on-primary font-semibold">
                    Bulk Upload Questions
                </a>
                {{-- Previous Month --}}
                <a href="{{ route('question.calendar', [
                    'month' => $currentMonth->copy()->subMonth()->month,
                    'year' => $currentMonth->copy()->subMonth()->year
                ]) }}"
                    class="p-3 rounded-xl bg-surface-container hover:bg-surface-container-high">

                    <span class="material-symbols-outlined">
                        chevron_left
                    </span>

                </a>

                {{-- Current Month --}}
                <div class="px-6 py-3 rounded-xl bg-primary text-on-primary font-semibold">

                    {{ $currentMonth->format('F Y') }}

                </div>

                {{-- Next Month --}}
                <a href="{{ route('question.calendar', [
                    'month' => $currentMonth->copy()->addMonth()->month,
                    'year' => $currentMonth->copy()->addMonth()->year
                ]) }}"
                    class="p-3 rounded-xl bg-surface-container hover:bg-surface-container-high">

                    <span class="material-symbols-outlined">
                        chevron_right
                    </span>

                </a>

            </div>

        </div>

        {{-- Calendar --}}


        <div class="glass-card rounded-3xl overflow-hidden">

            {{-- Week Days --}}
            <div class="grid grid-cols-7 bg-surface-container-high border-b border-outline-variant/20">

                @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $weekday)

                <div class="p-5 text-center font-label-bold text-on-surface-variant">

                    {{ $weekday }}

                </div>

                @endforeach

            </div>

            {{-- Dates --}}
            <div class="grid grid-cols-7">

                @foreach($calendar as $week)

                @foreach($week as $date)

                @php
                $fullDate = $date
                ? $currentMonth->format('Y-m-') . str_pad($date, 2, '0', STR_PAD_LEFT)
                : null;

                $hasQuestion = $fullDate && in_array($fullDate, $questionDates);

                $question = $fullDate
                ? ($questionsByDate[$fullDate] ?? null)
                : null;

                $isTodayOrFuture = $fullDate
                ? \Carbon\Carbon::parse($fullDate)->gte(now()->startOfDay())
                : false;

                $isPastDate = $fullDate
                ? \Carbon\Carbon::parse($fullDate)->lt(now()->startOfDay())
                : false;

                $isToday = $fullDate
                ? \Carbon\Carbon::parse($fullDate)->isToday()
                : false;
                @endphp

                <div class="h-36 border p-1 relative
    {{ $isToday
        ? 'border-blue-500 border-4 bg-blue-50'
        : 'border-outline-variant/10'
    }}">

                    @if($date)

                    {{-- Questions Available --}}
                    @if($hasQuestion)

                    <a href="{{ route('question.index', ['date' => $fullDate]) }}"
                        class="block w-full h-full rounded-2xl
                                    {{ $isPastDate
                                        ? 'bg-orange-100 hover:bg-orange-200'
                                        : 'bg-green-100 hover:bg-green-200'
                                    }}
                                    transition-all group">

                        <div class="flex flex-col justify-between h-full p-2">

                            <div class="flex justify-between items-start">
                                @if($isToday)
                                <!-- <span class="absolute top-2 right-2 bg-blue-600 text-white text-[10px] px-2 py-1 rounded-full z-10">
                                    Today
                                </span> -->
                                @endif

                                <span class="font-semibold {{ $isPastDate ? 'text-orange-600' : 'text-green-600' }} text-lg">
                                    {{ $date }}
                                </span>

                                <span class="material-symbols-outlined {{ $isPastDate ? 'text-orange-600' : 'text-green-600' }}">
                                    quiz
                                </span>

                            </div>

                            <div>

                                <span class="text-xs {{ $isPastDate ? 'text-orange-700' : 'text-green-700' }} font-label-bold">
                                    Questions Available
                                </span>

                                @if($question)

                                <form
                                    action="{{ route('question.translate', $question->id) }}"
                                    method="POST">

                                    @csrf

                                    <button
                                        type="submit"
                                        onclick="return confirm('Translate missing content?')"
                                        class="inline-flex items-center justify-center
               bg-blue-500/10 hover:bg-blue-500/20
               text-blue-500 p-2 rounded-xl mt-2">

                                        <span class="material-symbols-outlined">
                                            translate
                                        </span>

                                    </button>

                                </form>

                                <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                    <div
                                        class="bg-green-500 h-2 rounded-full"
                                        style="width: {{ $question->translation_progress }}%">
                                    </div>
                                </div>

                                <span class="absolute bottom-5 right-4 text-xs text-black">
                                    {{ $question->translation_progress }}%
                                </span>

                                @endif

                            </div>

                        </div>

                    </a>

                    {{-- Today or Future Empty Date --}}
                    @elseif($isTodayOrFuture)

                    <a href="{{ route('question.create', ['date' => $fullDate]) }}"
                        class="block w-full h-full rounded-2xl bg-red-100 hover:bg-red-200 transition-all group">

                        <div class="flex flex-col justify-between h-full p-2">

                            <div class="flex justify-between items-start">

                                <span class="font-semibold text-red-600 text-lg">
                                    {{ $date }}
                                </span>

                                <span class="material-symbols-outlined text-red-600">
                                    add_circle
                                </span>

                            </div>

                            <div>

                                <span class="text-xs text-red-700 font-label-bold">
                                    Add Question
                                </span>

                            </div>

                        </div>

                    </a>

                    {{-- Past Empty Date --}}
                    @else

                    <div class="w-full h-full rounded-2xl bg-orange-300 p-2">

                        <span class="font-medium text-orange-700">
                            {{ $date }}
                        </span>

                    </div>

                    @endif

                    @endif

                </div>

                @endforeach

                @endforeach

            </div>

        </div>

    </div>

    @endsection