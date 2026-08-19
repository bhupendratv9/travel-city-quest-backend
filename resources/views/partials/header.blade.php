<header class="fixed top-0 right-0 w-[calc(100%-256px)] h-header-height bg-surface/80 backdrop-blur-xl border-b border-outline-variant/30 flex justify-between items-center px-margin-desktop z-40">

    {{-- Left Section --}}
    <div class="flex items-center gap-gutter">

        {{-- Search --}}
        <div class="relative w-80">

            <form action="{{ route('global.search') }}" method="GET">

                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">
                    search
                </span>

                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search..."
                    class="w-full bg-surface-container-highest border-none rounded-full py-2 pl-12 pr-4 focus:ring-2 focus:ring-primary outline-none">

            </form>

        </div>

    </div>

    {{-- Right Section --}}
    <div class="flex items-center gap-6">
        {{-- Language Switch --}}
        <div class="relative" id="languageDropdown">

            {{-- Button --}}
            <button type="button"
                id="languageToggle"
                class="flex items-center gap-2 px-3 py-1.5 glass-card rounded-lg hover:bg-surface-variant transition-colors">

                <span class="text-label-bold text-on-surface-variant uppercase">
                    {{ strtoupper($currentLanguage) }}
                </span>

                <span class="material-symbols-outlined text-[16px] text-on-surface-variant">
                    expand_more
                </span>

            </button>

            {{-- Dropdown --}}
            <div id="languageMenu"
                class="absolute right-0 mt-2 w-44 bg-surface-container-high border border-outline-variant/30 rounded-xl shadow-2xl overflow-hidden z-50 hidden">

                @forelse($languages as $language)

                <a href="{{ route('language.switch', $language->code) }}"
                    class="flex items-center justify-between px-4 py-3 hover:bg-surface-variant/50 transition-colors text-sm">

                    <div>
                        <p class="uppercase font-semibold">
                            {{ $language->code }}
                        </p>

                        <p class="text-xs text-on-surface-variant">
                            {{ $language->name }}
                        </p>
                    </div>

                    @if($currentLanguage === $language->code)
                    <span class="material-symbols-outlined text-primary text-[18px]">
                        check
                    </span>
                    @endif

                </a>

                @empty

                <div class="px-4 py-3 text-sm text-on-surface-variant">
                    No Languages Found
                </div>

                @endforelse

            </div>

        </div>

        {{-- User Profile --}}
        <div class="flex items-center gap-3">

            {{-- Avatar --}}
            <div class="w-10 h-10 rounded-full border border-primary/30 bg-surface-container-high flex items-center justify-center overflow-hidden">

                <span class="material-symbols-outlined text-primary">
                    person
                </span>

            </div>

            {{-- User Info --}}
            <div class="hidden lg:block text-right">

                <p class="font-label-bold text-on-surface leading-none">
                    {{ auth()->user()?->name ?? 'Admin Hub' }}
                </p>

                <p class="text-[10px] text-on-surface-variant uppercase tracking-widest mt-1">
                    Superuser
                </p>

            </div>

        </div>

    </div>

</header>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const toggle = document.getElementById('languageToggle');
        const menu = document.getElementById('languageMenu');
        const dropdown = document.getElementById('languageDropdown');

        toggle.addEventListener('click', function(e) {
            e.stopPropagation();

            menu.classList.toggle('hidden');
        });

        document.addEventListener('click', function(e) {

            if (!dropdown.contains(e.target)) {
                menu.classList.add('hidden');
            }

        });

    });
</script>