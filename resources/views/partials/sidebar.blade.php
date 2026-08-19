<aside class="fixed left-0 top-0 h-screen w-[256px] bg-surface-container-low backdrop-blur-xl border-r border-outline-variant/30 flex flex-col py-base z-50 overflow-y-auto hide-scrollbar">

    @php
    $active = 'bg-surface-active-nav text-primary border-l-4 border-primary font-label-bold scale-95';
    $inactive = 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/50';

    $navClass = 'flex items-center gap-3 px-4 py-3 transition-all duration-200';
    @endphp

    {{-- Logo --}}
    <div class="px-6 mb-10">

        {{-- Option 1: Logo Image --}}
        <img src="{{ asset('images/Logo.webp') }}" alt="Logo" class="w-32 mb-2">

        {{-- Option 2: Text Logo --}}
        {{--
        <h1 class="text-headline-md font-headline-md font-extrabold text-primary tracking-tight">
          QuiTravel9-CityQuestziGo
        </h1>
        --}}

        <!-- <p class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-widest text-[10px]">
            Admin Hub
        </p> -->
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 space-y-1">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
            class="{{ $navClass }} {{ request()->routeIs('dashboard') ? $active : $inactive }}">

            <span class="material-symbols-outlined">grid_view</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('players.index') }}"
            class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('players.*') ? $active : $inactive }}">
            <span class="material-symbols-outlined">description</span>
            Players
        </a>

         {{-- Dashboard --}}
        <a href="{{ route('travel-feedback.index') }}"
            class="{{ $navClass }} {{ request()->routeIs('travel-feedback.index') ? $active : $inactive }}">

            <span class="material-symbols-outlined">grid_view</span>
            <span>Travel Promotions</span>
        </a>

        {{-- Questions --}}
        <a href="{{ route('question.calendar') }}" class="{{ $navClass }} {{ request()->routeIs('question.*') ? $active : $inactive }}"> <span class="material-symbols-outlined"> calendar_month </span> <span> Questions </span> </a>

        {{-- Avatar --}}
        <a href="{{ route('avatar.index') }}"
            class="{{ $navClass }} {{ request()->routeIs('avatar.*') ? $active : $inactive }}">

            <span class="material-symbols-outlined">
                account_circle
            </span>
            <span>Avatar</span>
        </a>

        {{-- Badge --}}
        <a href="{{ route('badge.index') }}"
            class="{{ $navClass }} {{ request()->routeIs('badge.*') ? $active : $inactive }}">

            <span class="material-symbols-outlined">
                license
            </span>
            <span>Badge</span>
        </a>

        {{-- City --}}
        <a href="{{ route('cities.index') }}"
            class="{{ $navClass }} {{ request()->routeIs('cities.*') ? $active : $inactive }}">

            <span class="material-symbols-outlined">
                map
            </span>
            <span>City</span>
        </a>


        <a href="{{ route('pages.index') }}"
            class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('pages.*') ? $active : $inactive }}">
            <span class="material-symbols-outlined">description</span>
            Page Content
        </a>

        {{-- Language --}}
        <a href="{{ route('languages.index') }}"
            class="{{ $navClass }} {{ request()->routeIs('languages.*') ? $active : $inactive }}">

            <span class="material-symbols-outlined">
                translate
            </span>
            <span>Language</span>
        </a>
    </nav>

    {{-- Footer --}}
    <div class="mt-auto px-4 pb-8 pt-4 border-t border-outline-variant/20">

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="w-full bg-primary text-on-primary py-3 rounded-xl font-label-bold hover:opacity-90 transition-all flex items-center justify-center gap-2">

                <span class="material-symbols-outlined text-[20px]">logout</span>
                Logout
            </button>
        </form>

    </div>

</aside>