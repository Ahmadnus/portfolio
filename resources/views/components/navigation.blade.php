<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="flex items-center justify-between h-20">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="font-display font-bold text-xl tracking-tight group">
                <span class="text-white group-hover:text-electric-400 transition-colors duration-300">Ahmad</span>
                <span class="text-electric-400">.</span>
            </a>

            {{-- Desktop Nav --}}
            <div class="hidden md:flex items-center gap-10">
                @foreach([
                    ['#about', 'About'],
                    ['#experience', 'Experience'],
                    ['#projects', 'Projects'],
                    ['#skills', 'Skills'],
                    ['#contact', 'Contact'],
                ] as [$href, $label])
                <a href="{{ $href }}"
                   class="text-sm font-medium text-slate-accent hover:text-white transition-colors duration-200 relative group">
                    {{ $label }}
                    <span class="absolute -bottom-1 left-0 w-0 h-px bg-electric-400 group-hover:w-full transition-all duration-300"></span>
                </a>
                @endforeach

                <a href="{{ route('projects.index') }}"
                   class="text-sm font-medium px-5 py-2.5 rounded-lg border border-electric-500/30 text-electric-400 hover:bg-electric-500/10 hover:border-electric-400 transition-all duration-300">
                    All Projects
                </a>
            </div>

            {{-- Mobile Menu Button --}}
            <button @click="open = !open" class="md:hidden p-2 text-slate-accent hover:text-white">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open" x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="md:hidden pb-6">
            <div class="glass-card rounded-2xl p-6 flex flex-col gap-4">
                @foreach([
                    ['#about', 'About'],
                    ['#experience', 'Experience'],
                    ['#projects', 'Projects'],
                    ['#skills', 'Skills'],
                    ['#contact', 'Contact'],
                ] as [$href, $label])
                <a href="{{ $href }}" @click="open = false"
                   class="text-sm font-medium text-slate-accent hover:text-white py-2 border-b border-white/5">
                    {{ $label }}
                </a>
                @endforeach
            </div>
        </div>
    </div>
</nav>

<script src="//unpkg.com/alpinejs" defer></script>
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('navbar');
        if (window.scrollY > 50) {
            nav.style.background = 'rgba(10, 12, 15, 0.85)';
            nav.style.backdropFilter = 'blur(20px)';
            nav.style.borderBottom = '1px solid rgba(255,255,255,0.06)';
        } else {
            nav.style.background = 'transparent';
            nav.style.backdropFilter = 'none';
            nav.style.borderBottom = 'none';
        }
    });
</script>