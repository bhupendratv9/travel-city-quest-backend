@csrf

@if(isset($badge))
@method('PUT')
@endif

<div class="grid grid-cols-12 gap-6">

    {{-- NAME --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Badge Name
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $badge->name ?? '') }}"
            placeholder="e.g. Explorer"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

    </div>


    {{-- TIER --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Tier Number
        </label>

        <input
            type="number"
            name="tier"
            value="{{ old('tier', $badge->tier ?? '') }}"
            placeholder="1"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

    </div>


    {{-- MIN POINTS --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Minimum Points
        </label>

        <input
            type="number"
            name="min_points"
            value="{{ old('min_points', $badge->min_points ?? '') }}"
            placeholder="0"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

    </div>


    {{-- MAX POINTS --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Maximum Points
        </label>

        <input
            type="number"
            name="max_points"
            value="{{ old('max_points', $badge->max_points ?? '') }}"
            placeholder="999"
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

        <p class="text-xs text-on-surface-variant mt-2">
            Leave empty for unlimited.
        </p>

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
                {{ old('status', $badge->status ?? 1) == 1 ? 'selected' : '' }}>
                Active
            </option>

            <option value="0"
                {{ old('status', $badge->status ?? 1) == 0 ? 'selected' : '' }}>
                Inactive
            </option>

        </select>

    </div>


    {{-- ICON --}}
    <div class="col-span-12">

        <div class="bg-surface-container-low border border-outline-variant rounded-3xl p-8">

            <div class="flex items-center justify-between flex-wrap gap-4">

                <div>

                    <h2 class="text-2xl font-bold text-on-surface">
                        Badge Icon
                    </h2>

                    <p class="text-on-surface-variant mt-1">
                        Upload badge icon image.
                    </p>

                </div>

            </div>

            <div class="mt-8">

                <label
                    for="icon-input"
                    class="relative flex flex-col items-center justify-center w-full h-72 border-2 border-dashed border-outline-variant rounded-3xl bg-surface-container-lowest cursor-pointer overflow-hidden">

                    <div id="icon-preview" class="absolute inset-0">

                        @if(isset($badge) && $badge->icon)

                        <img
                            src="{{ asset($badge->icon) }}"
                            class="w-full h-full object-contain p-10">

                        @else

                        <div class="w-full h-full flex flex-col items-center justify-center">

                            <span class="material-symbols-outlined text-7xl text-primary mb-3">
                                image
                            </span>

                            <p class="text-lg font-semibold text-on-surface">
                                Choose Badge Icon
                            </p>

                        </div>

                        @endif

                    </div>

                </label>

                <input
                    type="file"
                    id="icon-input"
                    name="icon"
                    accept="image/*"
                    class="hidden">

            </div>

        </div>

    </div>


    {{-- BUTTON --}}
    <div class="col-span-12">

        <button
            type="submit"
            class="bg-primary hover:bg-primary/90 text-white font-semibold px-8 py-4 rounded-2xl transition">

            {{ isset($badge) ? 'Update Badge' : 'Create Badge' }}

        </button>

    </div>

</div>


@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const input = document.getElementById('icon-input');

        if (!input) return;

        input.addEventListener('change', function(e) {

            const file = e.target.files[0];

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function(event) {

                document.getElementById('icon-preview').innerHTML = `
                    <img
                        src="${event.target.result}"
                        class="w-full h-full object-contain p-10">
                `;
            };

            reader.readAsDataURL(file);

        });

    });
</script>

@endpush