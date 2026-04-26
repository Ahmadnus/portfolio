<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Portfolio CMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: { display: ['Syne', 'sans-serif'], body: ['DM Sans', 'sans-serif'] },
            }}
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-[#0a0c0f] text-white font-body min-h-screen flex">

    {{-- Sidebar --}}
    <aside class="w-64 flex-shrink-0 border-r border-white/[0.06] flex flex-col min-h-screen">
        <div class="p-6 border-b border-white/[0.06]">
            <a href="{{ route('home') }}" class="font-display font-bold text-xl">
                Ahmad<span class="text-[#0ea5e9]">.</span>
                <span class="text-xs text-[#64748b] font-normal ml-2">Admin</span>
            </a>
        </div>

        <nav class="flex-1 p-4 space-y-1">
            @foreach([
                [route('admin.dashboard'), 'Dashboard', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>'],
                [route('admin.projects.index'), 'Projects', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>'],
                [route('admin.projects.create'), 'New Project', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/>'],
            ] as [$href, $label, $icon])
            <a href="{{ $href }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium
                      {{ request()->is(parse_url($href, PHP_URL_PATH) . '*') ? 'bg-[#0ea5e9]/10 text-[#38bdf8] border border-[#0ea5e9]/20' : 'text-[#64748b] hover:bg-white/5 hover:text-white' }}
                      transition-all duration-200">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">{!! $icon !!}</svg>
                {{ $label }}
            </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-white/[0.06]">
            <a href="{{ route('home') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-[#64748b] hover:text-white hover:bg-white/5 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                View Site
            </a>
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-1">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-[#64748b] hover:text-red-400 hover:bg-red-500/5 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-h-screen overflow-x-hidden">
        {{-- Topbar --}}
        <header class="h-16 border-b border-white/[0.06] flex items-center justify-between px-8">
            <h1 class="font-display font-semibold text-lg">@yield('page-title', 'Dashboard')</h1>
            <div class="text-sm text-[#64748b]">Ahmad Almughrabi</div>
        </header>

        {{-- Content --}}
        <main class="flex-1 p-8">
            @if(session('success'))
            <div class="mb-6 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm">
                {{ session('success') }}
            </div>
            @endif
            @yield('content')
        </main>
    </div>

</body>
</html>