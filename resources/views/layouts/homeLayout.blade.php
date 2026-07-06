<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Kost Booking | Marketplace Kos Premium Terpercaya</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "border": "#E2E8F0",
                    "on-primary-container": "#dad7ff",
                    "on-secondary-fixed": "#002113",
                    "primary-container": "#4f46e5",
                    "secondary-fixed-dim": "#4edea3",
                    "background": "#FFFFFF",
                    "on-error": "#ffffff",
                    "text-muted": "#64748B",
                    "on-secondary": "#ffffff",
                    "outline-variant": "#c7c4d8",
                    "surface-container-high": "#e2e7ff",
                    "error-container": "#ffdad6",
                    "secondary": "#006c49",
                    "tertiary": "#7e3000",
                    "surface-tint": "#4d44e3",
                    "tertiary-fixed": "#ffdbcc",
                    "error": "#ba1a1a",
                    "primary-fixed-dim": "#c3c0ff",
                    "surface-dim": "#d2d9f4",
                    "surface": "#F8FAFC",
                    "on-background": "#131b2e",
                    "surface-variant": "#dae2fd",
                    "outline": "#777587",
                    "inverse-primary": "#c3c0ff",
                    "surface-container": "#eaedff",
                    "surface-container-lowest": "#ffffff",
                    "inverse-on-surface": "#eef0ff",
                    "on-tertiary": "#ffffff",
                    "inverse-surface": "#283044",
                    "secondary-fixed": "#6ffbbe",
                    "surface-container-highest": "#dae2fd",
                    "on-primary-fixed-variant": "#3323cc",
                    "on-primary": "#ffffff",
                    "on-secondary-fixed-variant": "#005236",
                    "on-tertiary-fixed": "#351000",
                    "primary-fixed": "#e2dfff",
                    "tertiary-container": "#a44100",
                    "on-error-container": "#93000a",
                    "secondary-container": "#6cf8bb",
                    "on-surface-variant": "#464555",
                    "on-tertiary-container": "#ffd2be",
                    "on-secondary-container": "#00714d",
                    "on-surface": "#131b2e",
                    "primary": "#3525cd",
                    "surface-container-low": "#f2f3ff",
                    "surface-bright": "#faf8ff",
                    "tertiary-fixed-dim": "#ffb695",
                    "on-primary-fixed": "#0f0069",
                    "on-tertiary-fixed-variant": "#7b2f00"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "xxl": "24px",
                    "full": "9999px"
            },
            "spacing": {
                    "xs": "4px",
                    "xxl": "48px",
                    "md": "16px",
                    "sm": "8px",
                    "gutter": "24px",
                    "lg": "24px",
                    "base": "8px",
                    "xl": "32px",
                    "container-max": "1280px"
            },
            "fontFamily": {
                    "headline-lg": ["Inter", "sans-serif"],
                    "headline-md": ["Inter", "sans-serif"],
                    "body-lg": ["Inter", "sans-serif"],
                    "body-md": ["Inter", "sans-serif"],
                    "label-md": ["Inter", "sans-serif"]
            }
          },
        },
      }
    </script>
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .fill-icon {
            font-variation-settings: 'FILL' 1;
        }
        .bento-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .bento-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.05);
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F8FAFC;
        }
        ::-webkit-scrollbar-thumb {
            background: #E2E8F0;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #CBD5E1;
        }
    </style>
</head>
<body class="bg-background text-on-surface font-body-md overflow-x-hidden">

    <!-- TopNavBar -->
    @include('partials.navbar')

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    @include('partials.footer')

    <!-- Scripts -->
    @yield('scripts')

</body>
</html>