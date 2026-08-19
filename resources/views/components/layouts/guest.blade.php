<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />

    <title>{{ $title ?? config('app.name', 'T9 City Quest') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/fav_icon/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/fav_icon/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('images/fav_icon/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/fav_icon/apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('images/fav_icon/site.webmanifest') }}" />

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&family=JetBrains+Mono&display=swap"
        rel="stylesheet" />

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />

    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-error-container": "#ffdad6",
                        "inverse-primary": "#0061a4",
                        "on-secondary-fixed": "#0d1c32",
                        "on-secondary-fixed-variant": "#39475f",
                        "on-tertiary-container": "#452200",
                        "secondary-fixed-dim": "#b9c7e4",
                        "on-surface-variant": "#bfc7d4",
                        "secondary": "#b9c7e4",
                        "tertiary-fixed-dim": "#ffb77b",
                        "inverse-on-surface": "#2d3137",
                        "surface-tint": "#9ecaff",
                        "on-error": "#690005",
                        "outline-variant": "#404752",
                        "tertiary-fixed": "#ffdcc2",
                        "surface-container-lowest": "#0a0e14",
                        "tertiary-container": "#db7900",
                        "on-tertiary-fixed-variant": "#6d3900",
                        "primary-fixed": "#d1e4ff",
                        "on-secondary": "#233148",
                        "on-background": "#dfe2ea",
                        "on-primary-fixed": "#001d36",
                        "secondary-fixed": "#d6e3ff",
                        "inverse-surface": "#dfe2ea",
                        "secondary-container": "#3c4962",
                        "on-surface": "#dfe2ea",
                        "on-primary-fixed-variant": "#00497d",
                        "surface-container-high": "#262a30",
                        "surface-container-low": "#181c22",
                        "background": "#0f1419",
                        "on-tertiary-fixed": "#2e1500",
                        "on-primary-container": "#002c4f",
                        "primary-container": "#2196f3",
                        "error-container": "#93000a",
                        "surface-variant": "#31353b",
                        "outline": "#89919d",
                        "on-tertiary": "#4d2700",
                        "surface": "#0f1419",
                        "surface-bright": "#353940",
                        "primary-fixed-dim": "#9ecaff",
                        "surface-container": "#1c2026",
                        "surface-container-highest": "#31353b",
                        "primary": "#9ecaff",
                        "on-secondary-container": "#abb9d6",
                        "surface-dim": "#0f1419",
                        "error": "#ffb4ab",
                        "on-primary": "#003258",
                        "tertiary": "#ffb77b"
                    },

                    borderRadius: {
                        DEFAULT: "0.125rem",
                        lg: "0.25rem",
                        xl: "0.5rem",
                        full: "0.75rem"
                    },

                    spacing: {
                        "header-height": "64px",
                        "stack-sm": "0.5rem",
                        "sidebar-width": "260px",
                        "gutter": "1.5rem",
                        "margin-page": "2rem",
                        "stack-lg": "1.5rem",
                        "stack-md": "1rem"
                    },

                    fontFamily: {
                        mono: ["JetBrains Mono"],
                        body: ["Inter"],
                        display: ["Inter"],
                        headline: ["Inter"]
                    },

                    fontSize: {
                        mono: ["13px", {
                            lineHeight: "20px",
                            fontWeight: "400"
                        }],

                        body: ["14px", {
                            lineHeight: "20px",
                            fontWeight: "400"
                        }],

                        headline: ["24px", {
                            lineHeight: "32px",
                            fontWeight: "600"
                        }],

                        display: ["30px", {
                            lineHeight: "38px",
                            letterSpacing: "-0.02em",
                            fontWeight: "700"
                        }]
                    }
                },
            },
        }
    </script>

    <style>
        body {
            background: url(../images/admin-bg.png) repeat;
            background-size: cover;
            font-family: 'Inter', sans-serif;
        }

        .login-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow:
                0 4px 6px -1px rgba(0, 0, 0, 0.1),
                0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24;
        }
    </style>
</head>

<body class="min-h-screen bg-background text-on-surface font-body">

    <div class="min-h-screen flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-md">

            <!-- Logo -->
           

            <!-- Auth Card -->
            <div class="login-card p-6 sm:p-8">

                {{ $slot }}

            </div>

        </div>

    </div>

</body>

</html>