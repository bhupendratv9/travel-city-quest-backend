@extends('layouts.master')

@section('title', 'Edit Question')

@section('content')

<div class="glass-card p-6 rounded-2xl">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-on-surface">
            Edit Question
        </h2>

        <a href="{{ route('question.index') }}"
            class="text-primary hover:underline">
            Back
        </a>
    </div>

    <form method="POST"
        action="{{ route('question.update', $question->id) }}"
        enctype="multipart/form-data">

        @include('question._form', [
        'question' => $question,
        'cities' => $cities
        ])

        <div class="flex justify-end gap-3 mt-6">

            <a href="{{ route('question.index') }}"
                class="px-4 py-2 border rounded-lg">
                Cancel
            </a>

            <button class="px-6 py-2 bg-primary text-white rounded-lg">
                Update
            </button>

        </div>

    </form>

</div>

@endsection