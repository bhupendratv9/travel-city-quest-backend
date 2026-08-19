@csrf

<div class="grid grid-cols-12 gap-6">

    {{-- LANGUAGE NAME --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Language Name
        </label>

        @if(isset($language))

        {{-- Edit Mode --}}
        <input
            type="text"
            value="{{ $language->name }}"
            readonly
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface cursor-not-allowed">

        <input
            type="hidden"
            name="name"
            value="{{ $language->name }}">

        @else

        {{-- Create Mode --}}
        <select
            name="name"
            id="language_name"
            class="w-full appearance-none bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

            <option value="">Select Language</option>

            @foreach($languageMap as $code => $lang)
            <option
                value="{{ $lang['name'] }}"
                data-code="{{ $code }}"
                data-native="{{ $lang['native'] }}"
                {{ in_array($code, $existingCodes ?? []) ? 'disabled' : '' }}>

                {{ $lang['name'] }} ({{ strtoupper($code) }})
                {{ in_array($code, $existingCodes ?? []) ? ' - Already Added' : '' }}

            </option>
            @endforeach

        </select>

        @endif

        @error('name')
        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>

    {{-- LANGUAGE CODE --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Language Code
        </label>

        <input
            type="text"
            name="code"
            id="language_code"
            value="{{ old('code', $language->code ?? '') }}"
            placeholder="Auto generated"
            readonly
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

        @error('code')
        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>
    {{-- NATIVE LANGUAGE NAME --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Native Name
        </label>

        <input
            type="text"
            name="native_name"
            id="native_name"
            value="{{ old('native_name', $language->native_name ?? '') }}"
            placeholder="Auto generated"
            readonly
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

        @error('native_name')
        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>
    {{-- STATUS --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Status
        </label>

        <select
            name="is_active"
            class="w-full appearance-none bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

            <option value="1"
                {{ old('is_active', $language->is_active ?? 1) == 1 ? 'selected' : '' }}>
                Active
            </option>

            <option value="0"
                {{ old('is_active', $language->is_active ?? 1) == 0 ? 'selected' : '' }}>
                Inactive
            </option>

        </select>

    </div>
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Default Language
        </label>

        <select
            name="is_default"
            class="w-full appearance-none bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

            <option value="0"
                {{ old('is_default', $language->is_default ?? 0) == 0 ? 'selected' : '' }}>
                No
            </option>

            <option value="1"
                {{ old('is_default', $language->is_default ?? 0) == 1 ? 'selected' : '' }}>
                Yes
            </option>

        </select>

    </div>

    {{-- BUTTON --}}
    <div class="col-span-12">

        <button
            type="submit"
            class="bg-primary hover:bg-primary/90 text-white font-semibold px-8 py-4 rounded-2xl transition">

            {{ isset($language) ? 'Update Language' : 'Create Language' }}

        </button>

    </div>

</div>

<!-- <script>
    const languageMap = @json($languageMap);

    // name → code mapping
    const nameToCode = {};
    Object.entries(languageMap).forEach(([code, name]) => {
        nameToCode[name] = code;
    });

    document.getElementById('language_name').addEventListener('change', function() {
        const selectedName = this.value;
        const code = nameToCode[selectedName] || '';

        document.getElementById('language_code').value = code;
    });
</script> -->

<script>
    const languageMap = @json($languageMap);

    document.addEventListener('DOMContentLoaded', function() {

        const languageSelect = document.getElementById('language_name');

        if (!languageSelect) return; // edit mode

        languageSelect.addEventListener('change', function() {

            const selectedOption = this.options[this.selectedIndex];

            document.getElementById('language_code').value =
                selectedOption.dataset.code || '';

            document.getElementById('native_name').value =
                selectedOption.dataset.native || '';
        });

    });
</script>