<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />

    <title>{{ $title ?? 'Travel9-CityQuest' }}</title>

    {{-- Fav Icons --}}
    <link rel="icon" type="image/png" href="{{ asset('images/fav_icon/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/fav_icon/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('images/fav_icon/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/fav_icon/apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('images/fav_icon/site.webmanifest') }}" />

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;600&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <style>
        body {
            /*background-color: #101415;
            background-image: radial-gradient(#1d2022 1px, transparent 1px);*/
            background: url(images/admin-bg.png);
            background-size: cover;
            color: #e0e3e4;
        }

        .glass-card {
            background: #1d2022;
            border: 1px solid rgba(68, 70, 82, 0.3);
            backdrop-filter: blur(12px);
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-error-container": "#ffdad6",
                        "background": "#101415",
                        "inverse-primary": "#4d5c90",
                        "tertiary-container": "#b5c4ff",
                        "secondary": "#e1c384",
                        "on-error": "#690005",
                        "primary-container": "#b5c4ff",
                        "surface-container-low": "#181c1d",
                        "inverse-on-surface": "#2d3132",
                        "on-surface": "#e0e3e4",
                        "on-secondary": "#3f2e00",
                        "surface": "#101415",
                        "secondary-fixed-dim": "#e1c384",
                        "on-primary-fixed-variant": "#354477",
                        "inverse-surface": "#e0e3e4",
                        "on-tertiary-container": "#2e4ca4",
                        "on-primary-container": "#415083",
                        "on-surface-variant": "#c6c6d0",
                        "on-tertiary-fixed": "#00164e",
                        "primary-fixed": "#dce1ff",
                        "primary-fixed-dim": "#b5c4ff",
                        "surface-container-lowest": "#0b0f10",
                        "surface-tint": "#b5c4ff",
                        "secondary-container": "#584411",
                        "surface-active-nav": "rgba(15, 52, 140, 0.2)",
                        "tertiary": "#dbe1ff",
                        "on-tertiary": "#00287c",
                        "on-primary-fixed": "#041749",
                        "status-error": "#ffb4ab",
                        "on-tertiary-fixed-variant": "#204098",
                        "on-background": "#e0e3e4",
                        "surface-card": "#1d2022",
                        "outline": "#8f909a",
                        "surface-bg": "#101415",
                        "grid-pattern": "#1d2022",
                        "surface-bright": "#363a3b",
                        "error": "#ffb4ab",
                        "tertiary-fixed": "#dce1ff",
                        "surface-variant": "#313536",
                        "status-online": "#ffdf9e",
                        "on-primary": "#1d2d5f",
                        "surface-dim": "#101415",
                        "on-secondary-container": "#cfb275",
                        "surface-container": "#1c2021",
                        "tertiary-fixed-dim": "#b5c4ff",
                        "on-secondary-fixed": "#251a00",
                        "on-secondary-fixed-variant": "#584411",
                        "outline-variant": "#45464f",
                        "error-container": "#93000a",
                        "primary": "#dbe1ff",
                        "secondary-fixed": "#ffdf9e",
                        "surface-container-high": "#272b2c",
                        "surface-container-highest": "#313536"
                    },

                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },

                    spacing: {
                        base: "8px",
                        "margin-mobile": "16px",
                        "header-height": "64px",
                        "sidebar-width": "256px",
                        "margin-desktop": "40px",
                        "gutter": "24px"
                    },

                    fontFamily: {
                        "headline-lg": ["Plus Jakarta Sans"],
                        "caption": ["Inter"],
                        "display-lg": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-bold": ["Inter"]
                    },

                    fontSize: {
                        "headline-lg": [
                            "32px", {
                                lineHeight: "1.3",
                                fontWeight: "700"
                            }
                        ],

                        "caption": [
                            "12px", {
                                lineHeight: "1.4",
                                fontWeight: "400"
                            }
                        ],

                        "display-lg": [
                            "48px", {
                                lineHeight: "1.2",
                                letterSpacing: "-0.02em",
                                fontWeight: "800"
                            }
                        ],

                        "headline-md": [
                            "24px", {
                                lineHeight: "1.4",
                                fontWeight: "600"
                            }
                        ],

                        "body-md": [
                            "16px", {
                                lineHeight: "1.5",
                                fontWeight: "400"
                            }
                        ],

                        "body-lg": [
                            "18px", {
                                lineHeight: "1.6",
                                fontWeight: "400"
                            }
                        ],

                        "label-bold": [
                            "14px", {
                                lineHeight: "1.2",
                                letterSpacing: "0.05em",
                                fontWeight: "600"
                            }
                        ]
                    }
                },
            },
        }
    </script>
</head>

<body class="font-body-md text-on-surface bg-background">

    {{-- Sidebar --}}
    @include('partials.sidebar')

    {{-- Header --}}
    @include('partials.header')

    {{-- Main Content --}}
    <main class="ml-64 pt-[104px] px-margin-desktop pb-12">

        {{-- Success Message --}}
        @if(session('success'))
        <div class="mb-6 px-4 py-3 rounded-xl bg-green-500/10 border border-green-500 text-green-400 glass-card success">
            {{ session('success') }}
        </div>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
        <div class="mb-6 px-4 py-3 rounded-xl bg-red-500/10 border border-red-500 text-red-400 glass-card error">
            {{ session('error') }}
        </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
        <div class="mb-6 px-4 py-3 rounded-xl bg-red-500/10 border border-red-500 text-red-400 glass-card error">
            <ul class="list-disc ml-5 space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Dynamic Page Content --}}
        @yield('content')

    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    {{-- Auto Hide Alerts --}}
    <script>
        setTimeout(() => {
            document.querySelectorAll('.success, .error').forEach(el => {
                el.style.transition = 'opacity 0.5s ease';
                el.style.opacity = '0';

                setTimeout(() => el.remove(), 500);
            });
        }, 3000);
    </script>

    @stack('scripts')

</body>

</html>