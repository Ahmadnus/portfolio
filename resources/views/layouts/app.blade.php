<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ahmad Almughrabi — Full-Stack & Mobile Developer">
    <title>@yield('title', 'Ahmad Almughrabi — Developer')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Fonts: Syne (display) + DM Sans (body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Syne', 'sans-serif'],
                        body: ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        charcoal: {
                            950: '#0a0c0f',
                            900: '#0f1117',
                            800: '#161b24',
                            700: '#1e2535',
                            600: '#252d3d',
                        },
                        slate: {
                            accent: '#94a3b8',
                            muted: '#64748b',
                        },
                        electric: {
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                        },
                        emerald: {
                            400: '#34d399',
                            500: '#10b981',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'slide-up': 'slideUp 0.8s ease forwards',
                        'fade-in': 'fadeIn 1s ease forwards',
                        'blink': 'blink 1s step-end infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        slideUp: {
                            from: { opacity: '0', transform: 'translateY(40px)' },
                            to: { opacity: '1', transform: 'translateY(0)' },
                        },
                        fadeIn: {
                            from: { opacity: '0' },
                            to: { opacity: '1' },
                        },
                        blink: {
                            '0%, 100%': { opacity: '1' },
                            '50%': { opacity: '0' },
                        }
                    },
                    backdropBlur: {
                        xs: '2px',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-charcoal-950 text-white font-body antialiased overflow-x-hidden">

    {{-- Ambient Background Orbs --}}
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute top-[-20%] left-[-10%] w-[600px] h-[600px] rounded-full opacity-[0.07]"
             style="background: radial-gradient(circle, #0ea5e9 0%, transparent 70%);"></div>
        <div class="absolute bottom-[-20%] right-[-10%] w-[500px] h-[500px] rounded-full opacity-[0.06]"
             style="background: radial-gradient(circle, #10b981 0%, transparent 70%);"></div>
        <div class="absolute top-[40%] left-[50%] w-[400px] h-[400px] rounded-full opacity-[0.04]"
             style="background: radial-gradient(circle, #0ea5e9 0%, transparent 70%); transform: translateX(-50%);"></div>
    </div>

    {{-- Noise Texture Overlay --}}
    <div class="fixed inset-0 pointer-events-none z-0 opacity-[0.03]"
         style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%220 0 256 256%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22noise%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.9%22 numOctaves=%224%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23noise)%22/%3E%3C/svg%3E');"></div>

    {{-- Navigation --}}
    <x-navigation />

    {{-- Main Content --}}
    <main class="relative z-10">
        @yield('content')
    </main>

    {{-- Footer --}}
    <x-footer />

    {{-- Global JS --}}
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>