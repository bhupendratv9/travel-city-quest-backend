@csrf

@if(isset($avatar))
@method('PUT')
@endif

<div class="grid grid-cols-12 gap-6">

    {{-- ====================================================== --}}
    {{-- NAME --}}
    {{-- ====================================================== --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Avatar Name
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $avatar->name ?? '') }}"
            placeholder="Enter avatar name..."
            class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

        @error('name')
        <p class="text-status-error text-sm mt-2">
            {{ $message }}
        </p>
        @enderror

    </div>


    {{-- ====================================================== --}}
    {{-- STATUS --}}
    {{-- ====================================================== --}}
    <div class="col-span-12 md:col-span-6">

        <label class="block text-sm font-semibold text-on-surface mb-2">
            Publish Status
        </label>

        <div class="relative">

            <select
                name="status"
                class="w-full appearance-none bg-surface-container-lowest border border-outline-variant rounded-2xl px-5 py-4 text-on-surface focus:ring-2 focus:ring-primary focus:border-primary outline-none transition">

                <option value="1"
                    {{ old('status', $avatar->status ?? 1) == 1 ? 'selected' : '' }}>
                    Active
                </option>

                <option value="0"
                    {{ old('status', $avatar->status ?? 1) == 0 ? 'selected' : '' }}>
                    Inactive
                </option>

            </select>

            <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-outline pointer-events-none">
                expand_more
            </span>

        </div>

        @error('status')
        <p class="text-status-error text-sm mt-2">
            {{ $message }}
        </p>
        @enderror

    </div>


    {{-- ====================================================== --}}
    {{-- IMAGE UPLOAD --}}
    {{-- ====================================================== --}}
    <div class="col-span-12">

        <div class="bg-surface-container-low border border-outline-variant rounded-3xl p-8">

            <div class="flex items-center justify-between flex-wrap gap-4">

                <div>

                    <h2 class="text-2xl font-bold text-on-surface">
                        Avatar Image
                    </h2>

                    <p class="text-on-surface-variant mt-1">
                        Upload avatar image in JPG, PNG or WEBP format.
                    </p>

                </div>

                <div class="bg-primary/10 text-primary px-4 py-2 rounded-full text-sm font-semibold">
                    1 Image Required
                </div>

            </div>


            {{-- ====================================================== --}}
            {{-- IMAGE PREVIEW --}}
            {{-- ====================================================== --}}
            <div class="mt-8">

                <label
                    for="image-input"
                    class="relative flex flex-col items-center justify-center w-full h-80 border-2 border-dashed border-outline-variant rounded-3xl bg-surface-container-lowest cursor-pointer hover:border-primary transition overflow-hidden">

                    <div id="image-preview" class="absolute inset-0">

                        @if(isset($avatar) && $avatar->image)

                        <img
                            src="{{ asset($avatar->image) }}"
                            class="w-full h-full object-cover">

                        @else

                        <div class="w-full h-full flex flex-col items-center justify-center">

                            <span class="material-symbols-outlined text-7xl text-primary mb-3">
                                cloud_upload
                            </span>

                            <p class="text-lg font-semibold text-on-surface">
                                Choose Avatar Image
                            </p>

                            <p class="text-sm text-on-surface-variant mt-2">
                                JPG, PNG, WEBP
                            </p>

                        </div>

                        @endif

                    </div>

                </label>

                <input
                    type="file"
                    id="image-input"
                    name="image"
                    accept="image/*"
                    class="hidden">

            </div>

            @error('image')
            <p class="text-status-error text-sm mt-4">
                {{ $message }}
            </p>
            @enderror

        </div>

    </div>


    {{-- ====================================================== --}}
    {{-- ACTION BUTTONS --}}
    {{-- ====================================================== --}}
    <div class="col-span-12">

        <div class="flex items-center gap-4">

            <button
                type="submit"
                class="inline-flex items-center gap-2 bg-primary hover:bg-primary/90 text-white font-semibold px-8 py-4 rounded-2xl transition">

                <span class="material-symbols-outlined">
                    save
                </span>

                {{ isset($avatar) ? 'Update Avatar' : 'Create Avatar' }}

            </button>

            <a
                href="{{ route('avatar.index') }}"
                class="inline-flex items-center gap-2 bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant font-semibold px-8 py-4 rounded-2xl transition">

                <span class="material-symbols-outlined">
                    arrow_back
                </span>

                Back

            </a>

        </div>

    </div>

</div>


@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const imageInput = document.getElementById('image-input');

        if (!imageInput) return;

        imageInput.addEventListener('change', function(e) {

            const file = e.target.files[0];

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function(event) {

                const preview = document.getElementById('image-preview');

                preview.innerHTML = `
                    <img
                        src="${event.target.result}"
                        class="w-full h-full object-cover">
                `;
            };

            reader.readAsDataURL(file);

        });

    });
</script>

@endpush