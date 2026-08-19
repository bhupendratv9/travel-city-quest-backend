@csrf

<!-- @if(isset($city))
@method('PUT')
@endif -->

<div class="grid grid-cols-12 gap-6">

    {{-- CITY NAME --}}
    <div class="col-span-12 md:col-span-6">
        @php
        $activeLanguage = $languages
        ->where('code', $currentLanguage)
        ->first();
        @endphp
        <label class="block text-sm font-semibold text-on-surface mb-2">
            City Name ({{ strtoupper($activeLanguage->code) }})
        </label>

        <input
            type="text"
            name="city_name[{{ $activeLanguage->code }}]"
            value="{{ old(
            'city_name.'.$activeLanguage->code,
            $city->city_name[$activeLanguage->code] ?? ''
        ) }}"
            placeholder="City Name {{ $activeLanguage->name }}"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

        @error('city_name')

        <p class="text-red-400 text-sm mt-2">
            {{ $message }}
        </p>

        @enderror

    </div>


    {{-- STATE NAME --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            State Name ({{ strtoupper($activeLanguage->code) }})
        </label>

        <input
            type="text"
            name="state_name[{{ $activeLanguage->code }}]"
            value="{{ old(
            'city_name.'.$activeLanguage->code,
            $city->state_name[$activeLanguage->code] ?? ''
        ) }}"
            placeholder="State Name {{ $activeLanguage->name }}"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

        @error('state_name')

        <p class="text-red-400 text-sm mt-2">
            {{ $message }}
        </p>

        @enderror

    </div>


    {{-- STATUS --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Status
        </label>

        <select
            name="status"
            class="w-full appearance-none bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface">

            <option value="1"
                {{ old('status', $city->status ?? 1) == 1 ? 'selected' : '' }}>
                Active
            </option>

            <option value="0"
                {{ old('status', $city->status ?? 1) == 0 ? 'selected' : '' }}>
                Inactive
            </option>

        </select>

    </div>


    {{-- BUTTON --}}
    <div class="col-span-12">

        <button
            type="submit"
            class="bg-primary hover:bg-primary/90 text-white font-semibold px-8 py-4 rounded-2xl transition">

            {{ isset($city) ? 'Update City' : 'Create City' }}

        </button>

    </div>

</div>