@csrf

@if(isset($question))

@method('PUT')
@endif

<div class="grid grid-cols-12 gap-6">

    {{-- ====================================================== --}}
    {{-- TITLE --}}
    {{-- ====================================================== --}}

    <div class="col-span-12">
        @php
        $activeLanguage = $languages
        ->where('code', $currentLanguage)
        ->first();
        @endphp
        <label class="block text-sm font-semibold text-on-surface mb-2">
            Question Title ({{ strtoupper($activeLanguage->code) }})
        </label>

        <input
            type="text"
            name="title[{{ $activeLanguage->code }}]"
            value="{{ old(
            'title.'.$activeLanguage->code,
            $question->title[$activeLanguage->code] ?? ''
        ) }}"
            placeholder="Title in {{ $activeLanguage->name }}"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

        @error('title')
        <p class="text-status-error text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>
    <div class="col-span-12">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            City A.K.A ({{ strtoupper($activeLanguage->code) }})
        </label>

        <input
            type="text"
            name="city_aka[{{ $activeLanguage->code }}]"
            value="{{ old(
            'city_aka.'.$activeLanguage->code,
            $question->city_aka[$activeLanguage->code] ?? ''
        ) }}"
            placeholder="City A.K.A {{ $activeLanguage->name }}"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

        @error('city_aka')
        <p class="text-status-error text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>


    {{-- ====================================================== --}}
    {{-- TRIVIA --}}
    {{-- ====================================================== --}}
    <div class="col-span-12">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Question Trivia ({{ strtoupper($activeLanguage->code) }})
        </label>

        <div id="trivia-wrapper" class="space-y-3">

            @php
            $trivias = old(
            'trivia.' . $activeLanguage->code,
            $question->trivia[$activeLanguage->code] ?? ['']
            );
            @endphp

            @foreach ($trivias as $index => $trivia)
            <div class="flex items-center gap-3 trivia-item">

                <input
                    type="text"
                    name="trivia[{{ $activeLanguage->code }}][]"
                    value="{{ $trivia }}"
                    placeholder="Write interesting trivia..."
                    class="flex-1 bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

                <button type="button"
                    class="remove-trivia px-4 py-3 rounded-xl bg-red-500 text-white hover:bg-red-600 transition">
                    Remove
                </button>

            </div>
            @endforeach

        </div>

        <button
            type="button"
            id="add-trivia"
            class="mt-4 px-5 py-3 rounded-2xl bg-primary text-white hover:opacity-90 transition">
            + Add Trivia
        </button>

        @error('trivia')
        <p class="text-status-error text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>

    {{-- ====================================================== --}}
    {{-- CITY --}}
    {{-- ====================================================== --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Target City ({{ strtoupper($activeLanguage->code) }})
        </label>

        <div class="relative">

            <select
                name="city"
                class="w-full appearance-none bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

                <option value="">Select City</option>

                @foreach($cities ?? [] as $city)

                <option
                    value="{{ $city->id }}"
                    {{ old('city', $question->city_id ?? '') == $city->id ? 'selected' : '' }}>

                    {{ translate_field($city->city_name, $currentLanguage) }}

                </option>

                @endforeach

            </select>

            <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-outline pointer-events-none">
                expand_more
            </span>

        </div>

        @error('city')
        <p class="text-status-error text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>


    {{-- ====================================================== --}}
    {{-- QUESTION TYPE --}}
    {{-- ====================================================== --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Question Type ({{ strtoupper($activeLanguage->code) }})
        </label>

        <input
            type="text"
            name="question_type[{{ $activeLanguage->code }}]"
            value="{{ old(
    'question_type.'.$activeLanguage->code,
    isset($question->question_type[$activeLanguage->code])
        ? (is_array($question->question_type[$activeLanguage->code])
            ? implode(', ', $question->question_type[$activeLanguage->code])
            : $question->question_type[$activeLanguage->code])
        : ''
) }}"
            placeholder="e.g. landmark, monument {{ $activeLanguage->name }}"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

    </div>


    {{-- ====================================================== --}}
    {{-- CREATE MODE BULK UPLOAD --}}
    {{-- ====================================================== --}}
    @if(!isset($question))

    <div class="col-span-12">

        <div class="bg-surface-container-low border border-outline-variant rounded-3xl p-8">

            <div class="flex items-center justify-between flex-wrap gap-4">

                <div>

                    <h2 class="text-2xl font-bold text-on-surface">
                        Upload Question Images
                    </h2>

                    <p class="text-on-surface-variant mt-1">
                        Upload exactly 8 images. Only 4 answers can be correct.
                    </p>

                </div>

                <div class="bg-primary/10 text-primary px-4 py-2 rounded-full text-sm font-semibold">
                    8 Images Required
                </div>

            </div>

            <div class="mt-8">

                <label
                    for="bulk-image-upload"
                    class="flex flex-col items-center justify-center w-full h-56 border-2 border-dashed border-outline-variant rounded-3xl bg-surface-container-lowest cursor-pointer hover:border-primary transition">

                    <span class="material-symbols-outlined text-6xl text-primary mb-3">
                        cloud_upload
                    </span>

                    <p class="text-lg font-semibold text-on-surface">
                        Choose 8 Images
                    </p>

                    <p class="text-sm text-on-surface-variant mt-2">
                        Supported formats: JPG, PNG, WEBP<br>
                        Maximum file size: 2 MB<br>
                        Maximum dimensions: 1024 × 1024 pixels
                    </p>

                    <input
                        type="file"
                        id="bulk-image-upload"
                        multiple
                        accept="image/*"
                        class="hidden">

                </label>

            </div>

            <div
                id="upload-error"
                style="display:none"
                class="mt-4 bg-red-500/10 border border-red-500 text-red-400 px-4 py-4 rounded-2xl">
            </div>

        </div>

    </div>

    @endif


    {{-- ====================================================== --}}
    {{-- ANSWERS --}}
    {{-- ====================================================== --}}
    <div class="col-span-12">

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

            @for($i = 0; $i < 8; $i++)

                @php
                $answer=$question->answers[$i] ?? null;

                $oldCorrect = old("answers.$i.is_correct");

                $isCorrect = !is_null($oldCorrect)
                ? (int)$oldCorrect === 1
                : (isset($answer) && (int)$answer->is_correct === 1);
                @endphp

                <div
                    id="card-{{ $i }}"
                    class="question-card bg-surface-container-low border rounded-3xl overflow-hidden transition-all duration-300
                    {{ $isCorrect
                        ? 'border-green-500 shadow-[0_0_20px_rgba(34,197,94,0.25)]'
                        : 'border-outline-variant' }}">

                    {{-- ====================================================== --}}
                    {{-- IMAGE PREVIEW --}}
                    {{-- ====================================================== --}}
                    <div
                        id="preview-{{ $i }}"
                        class="relative h-64 bg-surface-container-lowest flex items-center justify-center overflow-hidden">

                        @if($answer && $answer->image_url)

                        <img
                            src="{{ asset($answer->image_url) }}"
                            class="w-full h-full object-cover">

                        @else

                        <div class="text-center">

                            <span class="material-symbols-outlined text-6xl text-outline">
                                image
                            </span>

                            <p class="text-sm text-on-surface-variant mt-3">
                                No Image
                            </p>

                        </div>

                        @endif


                        {{-- ====================================================== --}}
                        {{-- EDIT MODE --}}
                        {{-- ====================================================== --}}
                        @if(isset($question))

                        <label
                            for="image-input-{{ $i }}"
                            class="absolute inset-0 bg-black/40 opacity-0 hover:opacity-100 flex items-center justify-center cursor-pointer transition">

                            <div class="bg-white text-black px-4 py-2 rounded-xl font-semibold flex items-center gap-2">

                                <span class="material-symbols-outlined">
                                    upload
                                </span>

                                Change

                            </div>

                        </label>

                        @endif

                    </div>


                    {{-- ====================================================== --}}
                    {{-- FILE INPUT --}}
                    {{-- ====================================================== --}}
                    <input
                        type="file"
                        name="answers[{{ $i }}][image]"
                        id="image-input-{{ $i }}"
                        accept="image/*"
                        class="hidden">


                    {{-- ====================================================== --}}
                    {{-- ANSWER ID --}}
                    {{-- ====================================================== --}}
                    @if(isset($answer))

                    <input
                        type="hidden"
                        name="answers[{{ $i }}][id]"
                        value="{{ $answer->id }}">

                    @endif


                    {{-- ====================================================== --}}
                    {{-- CONTENT --}}
                    {{-- ====================================================== --}}
                    <div class="p-5">

                        <div class="flex items-center justify-between mb-4">

                            <h4 class="font-bold text-on-surface">
                                Image #{{ $i + 1 }}
                            </h4>


                            {{-- ====================================================== --}}
                            {{-- CORRECT ANSWER --}}
                            {{-- ====================================================== --}}
                            <label class="cursor-pointer">

                                <input type="hidden"
                                    name="answers[{{ $i }}][is_correct]"
                                    value="0">

                                <input type="checkbox"
                                    name="answers[{{ $i }}][is_correct]"
                                    value="1"
                                    class="correct-checkbox hidden"
                                    data-card="{{ $i }}"
                                    {{ $isCorrect ? 'checked' : '' }}>

                                <div
                                    id="checkbox-ui-{{ $i }}"
                                    class="w-7 h-7 rounded-full border-2 flex items-center justify-center transition
                                    {{ $isCorrect
                                        ? 'bg-yellow-300 border-green-500 text-white'
                                        : 'border-outline-variant' }}">

                                    <span
                                        class="material-symbols-outlined text-sm
                                        {{ $isCorrect ? '' : 'hidden' }}">
                                        check
                                    </span>

                                </div>

                            </label>

                        </div>


                        {{-- ====================================================== --}}
                        {{-- LABEL --}}
                        {{-- ====================================================== --}}
                        <input
                            type="text"
                            id="label-{{ $i }}"
                            name="answers[{{ $i }}][label][{{ $activeLanguage->code }}]"
                            value="{{ old(
        'answers.'.$i.'.label.'.$activeLanguage->code,
        $answer->label[$activeLanguage->code] ?? ''
    ) }}"
                            placeholder="Image label {{ $activeLanguage->name }}"
                            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-4 py-3 text-sm text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

                    </div>

                </div>

                @endfor

        </div>

    </div>


    {{-- ====================================================== --}}
    {{-- DISPLAY DATE --}}
    {{-- ====================================================== --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Question Display Date
        </label>

        <div class="relative">

            <input
                type="date"
                onclick="this.showPicker()"
                name="display_date"
                min="{{ now()->format('Y-m-d') }}"
                value="{{ old(
                    'display_date',
                    isset($question->display_date)
                        ? \Carbon\Carbon::parse($question->display_date)->format('Y-m-d')
                        : ''
                ) }}"
                class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

            <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-primary">
                calendar_month
            </span>

        </div>

    </div>


    {{-- ====================================================== --}}
    {{-- STATUS --}}
    {{-- ====================================================== --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Publish Status
        </label>

        <select
            name="status"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

            @foreach(['active', 'draft', 'archived'] as $status)

            <option
                value="{{ $status }}"
                {{ old('status', $question->status ?? 'draft') == $status ? 'selected' : '' }}>

                {{ ucfirst($status) }}

            </option>

            @endforeach

        </select>

    </div>

</div>


@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {

        /*
        |--------------------------------------------------------------------------
        | CREATE MODE BULK UPLOAD
        |--------------------------------------------------------------------------
        */

        const bulkInput = document.getElementById('bulk-image-upload');

        if (bulkInput) {

            const errorBox = document.getElementById('upload-error');

            bulkInput.addEventListener('change', function(e) {

                const files = Array.from(e.target.files);

                errorBox.style.display = 'none';
                errorBox.innerHTML = '';

                if (files.length !== 8) {

                    errorBox.style.display = 'block';

                    errorBox.innerHTML = `
                    Please upload exactly 8 images.
                    Selected: <b>${files.length}</b>
                `;

                    bulkInput.value = '';

                    return;
                }

                files.forEach((file, index) => {

                    const hiddenInput = document.getElementById(`image-input-${index}`);

                    const dt = new DataTransfer();

                    dt.items.add(file);

                    hiddenInput.files = dt.files;

                    const labelInput = document.getElementById(`label-${index}`);

                    if (labelInput && !labelInput.value) {
                        labelInput.value = file.name.replace(/\.[^/.]+$/, '');
                    }

                    const reader = new FileReader();

                    reader.onload = function(event) {

                        const preview = document.getElementById(`preview-${index}`);

                        preview.innerHTML = `
                        <img
                            src="${event.target.result}"
                            class="w-full h-full object-cover">
                    `;
                    };

                    reader.readAsDataURL(file);

                });

            });

        }


        /*
        |--------------------------------------------------------------------------
        | INDIVIDUAL IMAGE CHANGE
        |--------------------------------------------------------------------------
        */

        for (let i = 0; i < 8; i++) {

            const input = document.getElementById(`image-input-${i}`);

            if (!input) continue;

            input.addEventListener('change', function(e) {

                const file = e.target.files[0];

                if (!file) return;

                const reader = new FileReader();

                reader.onload = function(event) {

                    const preview = document.getElementById(`preview-${i}`);

                    preview.innerHTML = `
                    <img
                        src="${event.target.result}"
                        class="w-full h-full object-cover">
                `;
                };

                reader.readAsDataURL(file);

            });

        }


        /*
        |--------------------------------------------------------------------------
        | CORRECT ANSWERS
        |--------------------------------------------------------------------------
        */

        const checkboxes = document.querySelectorAll('.correct-checkbox');

        checkboxes.forEach((checkbox) => {

            checkbox.addEventListener('change', function() {

                const checkedCount = document.querySelectorAll('.correct-checkbox:checked').length;

                if (checkedCount > 4) {

                    alert('Only 4 correct answers allowed.');

                    checkbox.checked = false;

                    return;
                }

                const cardId = checkbox.dataset.card;

                const card = document.getElementById(`card-${cardId}`);

                const checkboxUi = document.getElementById(`checkbox-ui-${cardId}`);

                const icon = checkboxUi.querySelector('span');

                if (checkbox.checked) {

                    card.classList.add(
                        'border-green-500',
                        'shadow-[0_0_20px_rgba(34,197,94,0.25)]'
                    );

                    card.classList.remove('border-outline-variant');

                    checkboxUi.classList.remove('border-outline-variant');

                    checkboxUi.classList.add(
                        'bg-yellow-300',
                        'border-green-500',
                        'text-white'
                    );

                    icon.classList.remove('hidden');

                } else {

                    card.classList.remove(
                        'border-green-500',
                        'shadow-[0_0_20px_rgba(34,197,94,0.25)]'
                    );

                    card.classList.add('border-outline-variant');

                    checkboxUi.classList.remove(
                        'bg-yellow-300',
                        'border-green-500',
                        'text-white'
                    );

                    checkboxUi.classList.add('border-outline-variant');

                    icon.classList.add('hidden');

                }

            });

        });

    });

    document.getElementById('add-trivia').addEventListener('click', function() {

        let wrapper = document.getElementById('trivia-wrapper');

        let html = `
            <div class="flex items-center gap-3 trivia-item">

                <input
                    type="text"
                    name="trivia[{{ $activeLanguage->code }}][]"
                    placeholder="Write interesting trivia..."
                    class="flex-1 bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

                <button
                    type="button"
                    class="remove-trivia px-4 py-3 rounded-xl bg-red-500 text-white hover:bg-red-600 transition">
                    Remove
                </button>

            </div>
        `;

        wrapper.insertAdjacentHTML('beforeend', html);

    });

    document.addEventListener('click', function(e) {

        if (e.target.classList.contains('remove-trivia')) {

            e.target.closest('.trivia-item').remove();

        }

    });
</script>

@endpush