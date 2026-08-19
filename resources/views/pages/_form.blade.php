@csrf

@php

$pageData = old('page_data', $page->page_data ?? []);

$activeLanguage = $languages
->where('code', $currentLanguage)
->first();

@endphp

<div class="grid grid-cols-12 gap-6">

    {{-- PAGE DROPDOWN --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Select Page
        </label>

        <select
            name="page_slug"
            id="pageSelector"
            onchange="redirectToEdit(this.value)"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition"
            {{ isset($page) ? 'disabled' : '' }}>

            <option value="">
                Select Page
            </option>

            <option
                value="dashboard_page"
                {{ old('page_slug', $page->page_slug ?? '') == 'dashboard_page' ? 'selected' : '' }}>

                Dashboard Page

            </option>

            <option
                value="signin_page"
                {{ old('page_slug', $page->page_slug ?? '') == 'signin_page' ? 'selected' : '' }}>

                SignIn Page

            </option>

            <option
                value="leaderboard_page"
                {{ old('page_slug', $page->page_slug ?? '') == 'leaderboard_page' ? 'selected' : '' }}>

                Leaderboard Page

            </option>

            <option
                value="question_result_page"
                {{ old('page_slug', $page->page_slug ?? '') == 'question_result_page' ? 'selected' : '' }}>

                Question Result Page

            </option>

            <option
                value="final_result_page"
                {{ old('page_slug', $page->page_slug ?? '') == 'final_result_page' ? 'selected' : '' }}>

                Final Result Page

            </option>

            <option
                value="how_to_play_page"
                {{ old('page_slug', $page->page_slug ?? '') == 'how_to_play_page' ? 'selected' : '' }}>

                How To Play

            </option>

        

             <option
                value="feedback_question_page"
                {{ old('page_slug', $page->page_slug ?? '') == 'feedback_question_page' ? 'selected' : '' }}>

               Feedback Question Page

            </option>

        </select>

        @if(isset($page))

        <input
            type="hidden"
            name="page_slug"
            value="{{ $page->page_slug }}">

        @endif

    </div>


    {{-- STATUS --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Status
        </label>

        <select
            name="status"
            class="w-full appearance-none bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

            <option
                value="1"
                {{ old('status', $page->status ?? 1) == 1 ? 'selected' : '' }}>

                Active

            </option>

            <option
                value="0"
                {{ old('status', $page->status ?? 1) == 0 ? 'selected' : '' }}>

                Inactive

            </option>

        </select>

    </div>

    <div
        class="page-block col-span-12"
        id="feedback_question_page-block"
        style="display:none;">

        <div class="grid grid-cols-12 gap-6">

            {{-- =======================
            Visited Question
        ======================== --}}
            <div class="col-span-12">
                <h3 class="text-lg font-bold mb-4">
                    Visited Question
                </h3>
            </div>

            <div class="col-span-12">
                <label class="block text-sm font-semibold text-on-surface mb-2">
                    Question ({{ strtoupper($activeLanguage->code) }})
                </label>

                <input
                    type="text"
                    name="page_data[feedback_question][visited_question][question_1][{{ $activeLanguage->code }}]"
                    value="{{ old(
                    'page_data.feedback_question.visited_question.question_1.' . $activeLanguage->code,
                    $pageData['feedback_question']['visited_question']['question_1'][$activeLanguage->code] ?? ''
                ) }}"
                    class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">
            </div>

            @for($i = 1; $i <= 2; $i++)
                <div class="col-span-12 md:col-span-6">
                <label class="block text-sm font-semibold text-on-surface mb-2">
                    Button {{ $i }}
                    ({{ strtoupper($activeLanguage->code) }})
                </label>

                <input
                    type="text"
                    name="page_data[feedback_question][visited_question][button][button_{{ $i }}][{{ $activeLanguage->code }}]"
                    value="{{ old(
                        'page_data.feedback_question.visited_question.button.button_' . $i . '.' . $activeLanguage->code,
                        $pageData['feedback_question']['visited_question']['button']['button_' . $i][$activeLanguage->code] ?? ''
                    ) }}"
                    class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">
        </div>
        @endfor


        {{-- =======================
            Visit Again Question
        ======================== --}}
        <div class="col-span-12 mt-8">
            <h3 class="text-lg font-bold mb-4">
                Visit Again Question
            </h3>
        </div>

        <div class="col-span-12">
            <label class="block text-sm font-semibold text-on-surface mb-2">
                Question ({{ strtoupper($activeLanguage->code) }})
            </label>

            <input
                type="text"
                name="page_data[feedback_question][visit_again_question][question_1][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.feedback_question.visit_again_question.question_1.' . $activeLanguage->code,
                    $pageData['feedback_question']['visit_again_question']['question_1'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">
        </div>

        @for($i = 1; $i <= 2; $i++)
            <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold text-on-surface mb-2">
                Button {{ $i }}
                ({{ strtoupper($activeLanguage->code) }})
            </label>

            <input
                type="text"
                name="page_data[feedback_question][visit_again_question][button][button_{{ $i }}][{{ $activeLanguage->code }}]"
                value="{{ old(
                        'page_data.feedback_question.visit_again_question.button.button_' . $i . '.' . $activeLanguage->code,
                        $pageData['feedback_question']['visit_again_question']['button']['button_' . $i][$activeLanguage->code] ?? ''
                    ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">
    </div>
    @endfor

</div>

</div>
{{-- DASHBOARD PAGE --}}
<div
    class="page-block col-span-12"
    id="dashboard_page-block"
    style="display:none;">

    <div class="grid grid-cols-12 gap-6">

        <div class="col-span-12">

            <label class="block text-sm font-semibold text-on-surface mb-2">
                Description Title
                ({{ strtoupper($activeLanguage->code) }})
            </label>

            <textarea
                rows="5"
                name="page_data[dashboard][description][title][{{ $activeLanguage->code }}]"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">{{ old(
                        'page_data.dashboard.description.title.' . $activeLanguage->code,
                        $pageData['dashboard']['description']['title'][$activeLanguage->code] ?? ''
                    ) }}</textarea>

        </div>

        @for($i = 1; $i <= 4; $i++)

            <div class="col-span-12 md:col-span-6">

            <label class="block text-sm font-semibold text-on-surface mb-2">
                Button {{ $i }}
                ({{ strtoupper($activeLanguage->code) }})
            </label>

            <input
                type="text"
                name="page_data[dashboard][button][button_{{ $i }}][{{ $activeLanguage->code }}]"
                value="{{ old(
                        'page_data.dashboard.button.button_' . $i . '.' . $activeLanguage->code,
                        $pageData['dashboard']['button']['button_' . $i][$activeLanguage->code] ?? ''
                    ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

    </div>

    @endfor

</div>

</div>


{{-- SIGNIN PAGE --}}
<div
    class="page-block col-span-12"
    id="signin_page-block"
    style="display:none;">

    <div class="grid grid-cols-12 gap-6">

        <div class="col-span-12">
            <h2 class="text-xl font-bold text-on-surface">
                OTP Form
            </h2>
        </div>

        @php

        $otpFields = [
        'label',
        'placeholder',
        'message_0',
        'message_1',
        'label_2',
        'message_2',
        'message_3',
        'message_4'
        ];

        @endphp

        @foreach($otpFields as $field)

        <div class="col-span-12 md:col-span-6">

            <label class="block text-sm font-semibold text-on-surface mb-2">
                {{ ucfirst(str_replace('_', ' ', $field)) }}
                ({{ strtoupper($activeLanguage->code) }})
            </label>

            <input
                type="text"
                name="page_data[signin][otpform][{{ $field }}][{{ $activeLanguage->code }}]"
                value="{{ old(
                        'page_data.signin.otpform.' . $field . '.' . $activeLanguage->code,
                        $pageData['signin']['otpform'][$field][$activeLanguage->code] ?? ''
                    ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

        </div>

        @endforeach


        @for($i = 1; $i <= 3; $i++)

            <div class="col-span-12 md:col-span-4">

            <label class="block text-sm font-semibold text-on-surface mb-2">
                OTP Button {{ $i }}
                ({{ strtoupper($activeLanguage->code) }})
            </label>

            <input
                type="text"
                name="page_data[signin][otpform][button][button_{{ $i }}][{{ $activeLanguage->code }}]"
                value="{{ old(
                        'page_data.signin.otpform.button.button_' . $i . '.' . $activeLanguage->code,
                        $pageData['signin']['otpform']['button']['button_' . $i][$activeLanguage->code] ?? ''
                    ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

    </div>

    @endfor

</div>

</div>


{{-- LEADERBOARD PAGE --}}
<div
    class="page-block col-span-12"
    id="leaderboard_page-block"
    style="display:none;">

    <div class="grid grid-cols-12 gap-6">

        <div class="col-span-12 md:col-span-6">

            <label class="block text-sm font-semibold text-on-surface mb-2">
                Message 1
                ({{ strtoupper($activeLanguage->code) }})
            </label>

            <input
                type="text"
                name="page_data[leaderboard][message_1][{{ $activeLanguage->code }}]"
                value="{{ old(
                        'page_data.leaderboard.message_1.' . $activeLanguage->code,
                        $pageData['leaderboard']['message_1'][$activeLanguage->code] ?? ''
                    ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

        </div>

        @for($i = 1; $i <= 2; $i++)

            <div class="col-span-12 md:col-span-6">

            <label class="block text-sm font-semibold text-on-surface mb-2">
                Button {{ $i }}
                ({{ strtoupper($activeLanguage->code) }})
            </label>

            <input
                type="text"
                name="page_data[leaderboard][button][button_{{ $i }}][{{ $activeLanguage->code }}]"
                value="{{ old(
                        'page_data.leaderboard.button.button_' . $i . '.' . $activeLanguage->code,
                        $pageData['leaderboard']['button']['button_' . $i][$activeLanguage->code] ?? ''
                    ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

    </div>

    @endfor

</div>

</div>


{{-- QUESTION RESULT PAGE --}}
<div
    class="page-block col-span-12"
    id="question_result_page-block"
    style="display:none;">

    <div class="grid grid-cols-12 gap-6">

        @for($i = 1; $i <= 5; $i++)

            <div class="col-span-12 md:col-span-6">

            <label class="block text-sm font-semibold text-on-surface mb-2">
                Message {{ $i }}
                ({{ strtoupper($activeLanguage->code) }})
            </label>

            <input
                type="text"
                name="page_data[question_result][message_{{ $i }}][{{ $activeLanguage->code }}]"
                value="{{ old(
                        'page_data.question_result.message_' . $i . '.' . $activeLanguage->code,
                        $pageData['question_result']['message_' . $i][$activeLanguage->code] ?? ''
                    ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

    </div>

    @endfor

    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Button 1
            ({{ strtoupper($activeLanguage->code) }})
        </label>

        <input
            type="text"
            name="page_data[question_result][button][button_1][{{ $activeLanguage->code }}]"
            value="{{ old(
                        'page_data.question_result.button.button_1.' . $activeLanguage->code,
                        $pageData['question_result']['button']['button_1'][$activeLanguage->code] ?? ''
                    ) }}"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

    </div>

</div>

</div>
{{-- HOW TO PLAY PAGE --}}
<div
    class="page-block col-span-12"
    id="how_to_play_page-block"
    style="display:none;">

    <div class="grid grid-cols-12 gap-6">

        {{-- Title --}}
        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold text-on-surface mb-2">
                Title ({{ strtoupper($activeLanguage->code) }})
            </label>

            <input
                type="text"
                name="page_data[how_to_play][title][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.how_to_play.title.' . $activeLanguage->code,
                    $pageData['how_to_play']['title'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">
        </div>

        {{-- Intro Message --}}
        <div class="col-span-12">
            <label class="block text-sm font-semibold text-on-surface mb-2">
                Intro Message ({{ strtoupper($activeLanguage->code) }})
            </label>

            <input
                type="text"
                name="page_data[how_to_play][intro][message][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.how_to_play.intro.message.' . $activeLanguage->code,
                    $pageData['how_to_play']['intro']['message'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">
        </div>

        {{-- STEP 1 --}}
        <div class="col-span-12">
            <h3 class="text-lg font-bold text-on-surface">Step 1</h3>
        </div>

        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold mb-2">
                Step 1 Title ({{ strtoupper($activeLanguage->code) }})
            </label>
            <input
                type="text"
                name="page_data[how_to_play][step_1][title][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.how_to_play.step_1.title.' . $activeLanguage->code,
                    $pageData['how_to_play']['step_1']['title'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
        </div>

        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold mb-2">
                Step 1 Description ({{ strtoupper($activeLanguage->code) }})
            </label>
            <input
                type="text"
                name="page_data[how_to_play][step_1][description][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.how_to_play.step_1.description.' . $activeLanguage->code,
                    $pageData['how_to_play']['step_1']['description'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
        </div>

        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold mb-2">
                Example Label ({{ strtoupper($activeLanguage->code) }})
            </label>
            <input
                type="text"
                name="page_data[how_to_play][step_1][example][label][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.how_to_play.step_1.example.label.' . $activeLanguage->code,
                    $pageData['how_to_play']['step_1']['example']['label'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
        </div>

        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold mb-2">
                Example City ({{ strtoupper($activeLanguage->code) }})
            </label>
            <input
                type="text"
                name="page_data[how_to_play][step_1][example][city][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.how_to_play.step_1.example.city.' . $activeLanguage->code,
                    $pageData['how_to_play']['step_1']['example']['city'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
        </div>

        {{-- STEP 2 --}}
        <div class="col-span-12">
            <h3 class="text-lg font-bold text-on-surface">Step 2</h3>
        </div>

        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold mb-2">
                Step 2 Title ({{ strtoupper($activeLanguage->code) }})
            </label>
            <input
                type="text"
                name="page_data[how_to_play][step_2][title][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.how_to_play.step_2.title.' . $activeLanguage->code,
                    $pageData['how_to_play']['step_2']['title'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
        </div>

        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold mb-2">
                Step 2 Description ({{ strtoupper($activeLanguage->code) }})
            </label>
            <input
                type="text"
                name="page_data[how_to_play][step_2][description][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.how_to_play.step_2.description.' . $activeLanguage->code,
                    $pageData['how_to_play']['step_2']['description'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
        </div>

        {{-- STEP 3 --}}
        <div class="col-span-12">
            <h3 class="text-lg font-bold text-on-surface">Step 3</h3>
        </div>

        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold mb-2">
                Step 3 Title ({{ strtoupper($activeLanguage->code) }})
            </label>
            <input
                type="text"
                name="page_data[how_to_play][step_3][title][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.how_to_play.step_3.title.' . $activeLanguage->code,
                    $pageData['how_to_play']['step_3']['title'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
        </div>

        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold mb-2">
                Step 3 Description ({{ strtoupper($activeLanguage->code) }})
            </label>
            <input
                type="text"
                name="page_data[how_to_play][step_3][description][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.how_to_play.step_3.description.' . $activeLanguage->code,
                    $pageData['how_to_play']['step_3']['description'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
        </div>

        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold mb-2">
                Correct Pick
            </label>
            <input
                type="text"
                name="page_data[how_to_play][step_3][points][correct_pick]"
                value="{{ old(
                    'page_data.how_to_play.step_3.points.correct_pick',
                    $pageData['how_to_play']['step_3']['points']['correct_pick'] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
        </div>

        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold mb-2">
                Wrong Pick
            </label>
            <input
                type="text"
                name="page_data[how_to_play][step_3][points][wrong_pick]"
                value="{{ old(
                    'page_data.how_to_play.step_3.points.wrong_pick',
                    $pageData['how_to_play']['step_3']['points']['wrong_pick'] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
        </div>

        {{-- STEP 4 --}}
        <div class="col-span-12">
            <h3 class="text-lg font-bold text-on-surface">Step 4</h3>
        </div>

        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold mb-2">
                Step 4 Title ({{ strtoupper($activeLanguage->code) }})
            </label>
            <input
                type="text"
                name="page_data[how_to_play][step_4][title][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.how_to_play.step_4.title.' . $activeLanguage->code,
                    $pageData['how_to_play']['step_4']['title'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
        </div>

        <div class="col-span-12 md:col-span-6">
            <label class="block text-sm font-semibold mb-2">
                Step 4 Description ({{ strtoupper($activeLanguage->code) }})
            </label>
            <input
                type="text"
                name="page_data[how_to_play][step_4][description][{{ $activeLanguage->code }}]"
                value="{{ old(
                    'page_data.how_to_play.step_4.description.' . $activeLanguage->code,
                    $pageData['how_to_play']['step_4']['description'][$activeLanguage->code] ?? ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
        </div>

        @for($i = 1; $i <= 4; $i++)
            <div class="col-span-12 md:col-span-3">
            <label class="block text-sm font-semibold mb-2">
                City {{ $i }} ({{ strtoupper($activeLanguage->code) }})
            </label>

            <input
                type="text"
                name="page_data[how_to_play][step_4][cities][city_{{ $i }}][{{ $activeLanguage->code }}]"
                value="{{ old(
                        'page_data.how_to_play.step_4.cities.city_' . $i . '.' . $activeLanguage->code,
                        $pageData['how_to_play']['step_4']['cities']['city_' . $i][$activeLanguage->code] ?? ''
                    ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
    </div>
    @endfor

    {{-- Tip --}}
    <div class="col-span-12">
        <h3 class="text-lg font-bold text-on-surface">Tip Section</h3>
    </div>

    <div class="col-span-12 md:col-span-6">
        <label class="block text-sm font-semibold mb-2">
            Tip Title ({{ strtoupper($activeLanguage->code) }})
        </label>

        <input
            type="text"
            name="page_data[how_to_play][tip][title][{{ $activeLanguage->code }}]"
            value="{{ old(
                    'page_data.how_to_play.tip.title.' . $activeLanguage->code,
                    $pageData['how_to_play']['tip']['title'][$activeLanguage->code] ?? ''
                ) }}"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
    </div>

    <div class="col-span-12 md:col-span-6">
        <label class="block text-sm font-semibold mb-2">
            Tip Message ({{ strtoupper($activeLanguage->code) }})
        </label>

        <input
            type="text"
            name="page_data[how_to_play][tip][message][{{ $activeLanguage->code }}]"
            value="{{ old(
                    'page_data.how_to_play.tip.message.' . $activeLanguage->code,
                    $pageData['how_to_play']['tip']['message'][$activeLanguage->code] ?? ''
                ) }}"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
    </div>

    {{-- Button --}}
    <div class="col-span-12 md:col-span-6">
        <label class="block text-sm font-semibold mb-2">
            Button 1 ({{ strtoupper($activeLanguage->code) }})
        </label>

        <input
            type="text"
            name="page_data[how_to_play][button][button_1][{{ $activeLanguage->code }}]"
            value="{{ old(
                    'page_data.how_to_play.button.button_1.' . $activeLanguage->code,
                    $pageData['how_to_play']['button']['button_1'][$activeLanguage->code] ?? ''
                ) }}"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4">
    </div>

</div>
</div>

{{-- FINAL RESULT PAGE --}}
<div
    class="page-block col-span-12"
    id="final_result_page-block"
    style="display:none;">

    <div class="grid grid-cols-12 gap-6">

        @for($i = 1; $i <= 3; $i++)

            <div class="col-span-12 md:col-span-6">

            <label class="block text-sm font-semibold text-on-surface mb-2">
                Heading {{ $i }}
                ({{ strtoupper($activeLanguage->code) }})
            </label>

            <input
                type="text"
                name="page_data[final_result][heading_{{ $i }}][{{ $activeLanguage->code }}]"
                value="{{ old(
                        'page_data.final_result.heading_' . $i . '.' . $activeLanguage->code,
                        $pageData['final_result']['heading_' . $i][$activeLanguage->code] ?? ''
                    ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

    </div>

    @endfor


    @for($i = 1; $i <= 6; $i++)

        <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Message {{ $i }}
            ({{ strtoupper($activeLanguage->code) }})
        </label>

        <input
            type="text"
            name="page_data[final_result][message_{{ $i }}][{{ $activeLanguage->code }}]"
            value="{{ old(
                        'page_data.final_result.message_' . $i . '.' . $activeLanguage->code,
                        $pageData['final_result']['message_' . $i][$activeLanguage->code] ?? ''
                    ) }}"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

</div>

@endfor


@for($i = 1; $i <= 3; $i++)

    <div class="col-span-12 md:col-span-4">

    <label class="block text-sm font-semibold text-on-surface mb-2">
        Button {{ $i }}
        ({{ strtoupper($activeLanguage->code) }})
    </label>

    <input
        type="text"
        name="page_data[final_result][button][button_{{ $i }}][{{ $activeLanguage->code }}]"
        value="{{ old(
                        'page_data.final_result.button.button_' . $i . '.' . $activeLanguage->code,
                        $pageData['final_result']['button']['button_' . $i][$activeLanguage->code] ?? ''
                    ) }}"
        class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

    </div>

    @endfor

    </div>

    </div>


    {{-- SUBMIT --}}
    <div class="col-span-12">

        <button
            type="submit"
            class="bg-primary hover:bg-primary/90 text-white font-semibold px-8 py-4 rounded-2xl transition">

            {{ isset($page) ? 'Update Page' : 'Create Page' }}

        </button>

    </div>

    </div>


    <script>
        function redirectToEdit(value) {
            if (!value) return;

            window.location.href =
                `{{ route('pages.create') }}?page_slug=${value}`;
        }

        const pageSelector =
            document.getElementById('pageSelector');

        function showPageBlock(value) {
            document.querySelectorAll('.page-block')
                .forEach((block) => {

                    block.style.display = 'none';
                });

            if (!value) return;

            value = value.trim();

            const activeBlock =
                document.getElementById(`${value}-block`);

            if (activeBlock) {

                activeBlock.style.display = 'block';
            }
        }

        pageSelector.addEventListener(
            'change',
            function() {

                showPageBlock(this.value);
            }
        );

        window.addEventListener(
            'DOMContentLoaded',
            () => {

                showPageBlock(pageSelector.value);
            }
        );
    </script>