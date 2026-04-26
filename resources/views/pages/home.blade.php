@extends('layouts.app')

@section('title', 'Ahmad Almughrabi — Full-Stack & Mobile Developer')

@section('content')

{{-- ═══════════════════════════════════════════════
     HERO SECTION
     ═══════════════════════════════════════════════ --}}
<section id="hero" class="relative min-h-screen flex items-center pt-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full">
        <div class="grid lg:grid-cols-2 gap-16 items-center">

            {{-- Left: Text Content --}}
            <div class="order-2 lg:order-1">

                {{-- Eyebrow --}}
                <div class="inline-flex items-center gap-3 mb-8 px-4 py-2 rounded-full glass-card" style="opacity:0; animation: slideUp 0.7s ease 0.2s forwards;">
                    <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                    <span class="text-xs font-medium text-emerald-400 tracking-wider uppercase">Available for opportunities</span>
                </div>

                {{-- Name --}}
                <h1 class="font-display font-extrabold text-5xl lg:text-7xl text-white leading-[0.95] mb-6"
                    style="opacity:0; animation: slideUp 0.7s ease 0.35s forwards;">
                    Ahmad<br>
                    <span class="text-electric-400">Almughrabi</span>
                </h1>

                {{-- Typing Animation --}}
                <div class="text-xl lg:text-2xl font-light text-slate-accent mb-8 h-10"
                     style="opacity:0; animation: slideUp 0.7s ease 0.5s forwards;">
                    <span id="typed-text"></span><span class="animate-blink text-electric-400 font-normal">|</span>
                </div>

                {{-- Summary --}}
                <p class="text-slate-accent leading-relaxed text-base lg:text-lg mb-10 max-w-xl"
                   style="opacity:0; animation: slideUp 0.7s ease 0.65s forwards;">
                    Crafting scalable web architectures and cross-platform mobile experiences. Specialized in Laravel backends, Flutter applications, and performance-first engineering.
                </p>

                {{-- CTAs --}}
                <div class="flex flex-wrap gap-4" style="opacity:0; animation: slideUp 0.7s ease 0.8s forwards;">
                    <a href="/Ahmad_Almughrabi_CV.pdf" download
                       class="inline-flex items-center gap-3 px-7 py-3.5 rounded-xl bg-electric-500 hover:bg-electric-400 text-white font-medium transition-all duration-300 hover:shadow-[0_8px_30px_rgba(14,165,233,0.35)] hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download CV
                    </a>
                    <a href="#projects"
                       class="inline-flex items-center gap-3 px-7 py-3.5 rounded-xl glass-card text-white font-medium hover:border-electric-500/40 transition-all duration-300 hover:-translate-y-0.5">
                        View Work
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>
                </div>

                {{-- Quick Stats --}}
                <div class="flex gap-10 mt-14 pt-10 border-t border-white/[0.06]"
                     style="opacity:0; animation: slideUp 0.7s ease 0.95s forwards;">
                    <div>
                        <div class="font-display font-bold text-3xl text-white">6+</div>
                        <div class="text-xs text-slate-muted mt-1 uppercase tracking-wider">Projects</div>
                    </div>
                    <div>
                        <div class="font-display font-bold text-3xl text-white">2+</div>
                        <div class="text-xs text-slate-muted mt-1 uppercase tracking-wider">Years Exp.</div>
                    </div>
                    <div>
                        <div class="font-display font-bold text-3xl text-white">2</div>
                        <div class="text-xs text-slate-muted mt-1 uppercase tracking-wider">Stacks</div>
                    </div>
                </div>
            </div>

            {{-- Right: Profile Card --}}
            <div class="order-1 lg:order-2 flex justify-center lg:justify-end"
                 style="opacity:0; animation: fadeIn 1s ease 0.5s forwards;">
                <div class="relative">

                    {{-- Glow Ring --}}
                    <div class="absolute inset-0 rounded-3xl opacity-30 blur-2xl"
                         style="background: radial-gradient(circle, #0ea5e9 0%, transparent 70%); transform: scale(1.1);"></div>

                    {{-- Profile Card --}}
                    <div class="relative w-72 lg:w-80 glass-card rounded-3xl p-8 animate-float">

                        {{-- Avatar --}}
                        <div class="w-32 h-32 mx-auto mb-6 rounded-2xl overflow-hidden bg-charcoal-700 border-2 border-electric-500/30 flex items-center justify-center">
                            @if(file_exists(public_path('images/profile.jpg')))
                                <img src="{{ asset('images/profile.jpg') }}" alt="Ahmad" class="w-full h-full object-cover">
                            @else
                                <div class="text-4xl font-display font-bold text-electric-400">A</div>
                            @endif
                        </div>

                        <div class="text-center">
                            <h3 class="font-display font-bold text-xl text-white mb-1">Ahmad Almughrabi</h3>
                            <p class="text-sm text-slate-muted mb-4">Damascus, Syria</p>
                            <div class="flex flex-wrap justify-center gap-2 mb-5">
                                <x-tech-badge tech="Laravel" size="sm" />
                                <x-tech-badge tech="Flutter" size="sm" />
                                <x-tech-badge tech="PHP" size="sm" />
                            </div>
                        </div>

                        {{-- Info rows --}}
                        <div class="space-y-3 border-t border-white/[0.06] pt-5">
                            <div class="flex items-center gap-3 text-sm">
                                <div class="w-8 h-8 rounded-lg bg-electric-500/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-electric-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <span class="text-slate-accent text-xs truncate">ahmadmog.2091@gmail.com</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <span class="text-slate-accent text-xs">+963 939 115 126</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scroll Indicator --}}
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 animate-bounce">
        <span class="text-xs text-slate-muted uppercase tracking-widest">Scroll</span>
        <div class="w-px h-8 bg-gradient-to-b from-electric-400 to-transparent"></div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════
     ABOUT SECTION
     ═══════════════════════════════════════════════ --}}
<section id="about" class="py-32">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="grid lg:grid-cols-2 gap-20 items-center">

            <div>
                <x-section-header
                    eyebrow="About Me"
                    title='Architecting Digital <span class="text-electric-400">Experiences</span>'
                    description="Motivated Software Developer with a Bachelor's degree in Informatics Engineering from the International University, Damascus. I specialize in building robust, scalable systems with clean architecture and exceptional user experience."
                />

                <p class="text-slate-accent leading-relaxed mb-8">
                    My craft spans two worlds: the precision of backend engineering — designing secure APIs, architecting database schemas, and implementing authentication systems — and the artistry of cross-platform mobile development with Flutter. I approach every project with a performance-first mindset.
                </p>

                <div class="grid grid-cols-2 gap-4">
                    @foreach([
                        ['Backend', 'Laravel Architecture'],
                        ['Mobile', 'Flutter & Dart'],
                        ['APIs', 'RESTful Design'],
                        ['Auth', 'RBAC & OTP Systems'],
                    ] as [$label, $desc])
                    <div class="p-4 rounded-xl glass-card group hover:border-electric-500/30 transition-all duration-300">
                        <div class="text-xs font-medium text-electric-400 uppercase tracking-wider mb-1">{{ $label }}</div>
                        <div class="text-sm text-slate-accent">{{ $desc }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-4">
                {{-- Education Card --}}
                <div class="glass-card rounded-2xl p-6 hover:border-electric-500/20 transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-electric-500/10 border border-electric-500/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-electric-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs text-electric-400 uppercase tracking-wider mb-1">Education</div>
                            <h4 class="font-display font-semibold text-white">Informatics Engineering</h4>
                            <p class="text-slate-muted text-sm">International University · Damascus</p>
                            <p class="text-slate-muted text-xs mt-1">Graduating January 2026</p>
                        </div>
                    </div>
                </div>

                {{-- Languages --}}
                <div class="glass-card rounded-2xl p-6">
                    <div class="text-xs text-electric-400 uppercase tracking-wider mb-3">Languages</div>
                    <div class="flex gap-3">
                        <span class="px-4 py-2 rounded-lg bg-white/5 text-sm text-slate-accent">🇬🇧 English</span>
                        <span class="px-4 py-2 rounded-lg bg-white/5 text-sm text-slate-accent">🇸🇦 Arabic</span>
                    </div>
                </div>

                {{-- Fun fact / philosophy --}}
                <div class="glass-card rounded-2xl p-6 border-l-2 border-electric-400">
                    <p class="text-slate-accent text-sm leading-relaxed italic">
                        "I believe great software isn't just about making things work — it's about making things work <span class="text-electric-400 not-italic font-medium">elegantly</span>, securely, and at scale."
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════
     EXPERIENCE SECTION
     ═══════════════════════════════════════════════ --}}
<section id="experience" class="py-32 bg-charcoal-900/40">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        <x-section-header
            eyebrow="Experience"
            title='Professional <span class="text-electric-400">Journey</span>'
        />

        <div class="relative">
            {{-- Timeline Line --}}
            <div class="absolute left-8 top-0 bottom-0 w-px bg-gradient-to-b from-electric-400 via-electric-500/30 to-transparent hidden md:block"></div>

            <div class="space-y-10">

                {{-- IXCoders --}}
                <div class="relative flex gap-8 reveal-on-scroll">
                    <div class="hidden md:flex w-16 flex-shrink-0 items-start justify-center pt-6">
                        <div class="w-4 h-4 rounded-full bg-electric-400 border-4 border-charcoal-950 z-10"></div>
                    </div>
                    <div class="flex-1 glass-card rounded-2xl p-8 hover:border-electric-500/20 transition-all duration-300">
                        <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                            <div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-electric-500/15 text-electric-400 border border-electric-500/20 mb-3">
                                    Mobile Development
                                </span>
                                <h3 class="font-display font-semibold text-xl text-white">IXCoders</h3>
                                <p class="text-slate-muted text-sm">Damascus, Syria</p>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-medium text-slate-muted">Jun 2025 — Jul 2025</div>
                            </div>
                        </div>
                        <ul class="space-y-2">
                            <li class="flex items-start gap-3 text-slate-accent text-sm">
                                <div class="w-1.5 h-1.5 rounded-full bg-electric-400 mt-2 flex-shrink-0"></div>
                                Completed hands-on training in cross-platform mobile development using Flutter
                            </li>
                            <li class="flex items-start gap-3 text-slate-accent text-sm">
                                <div class="w-1.5 h-1.5 rounded-full bg-electric-400 mt-2 flex-shrink-0"></div>
                                Developed a fully functional E-commerce mobile application from ground up
                            </li>
                            <li class="flex items-start gap-3 text-slate-accent text-sm">
                                <div class="w-1.5 h-1.5 rounded-full bg-electric-400 mt-2 flex-shrink-0"></div>
                                Integrated RESTful APIs with clean architecture patterns
                            </li>
                        </ul>
                        <div class="flex gap-2 mt-5">
                            <x-tech-badge tech="Flutter" size="sm" />
                            <x-tech-badge tech="Dart" size="sm" />
                            <x-tech-badge tech="REST API" size="sm" />
                        </div>
                    </div>
                </div>

                {{-- Backend Developer --}}
                <div class="relative flex gap-8 reveal-on-scroll">
                    <div class="hidden md:flex w-16 flex-shrink-0 items-start justify-center pt-6">
                        <div class="w-4 h-4 rounded-full bg-emerald-400 border-4 border-charcoal-950 z-10"></div>
                    </div>
                    <div class="flex-1 glass-card rounded-2xl p-8 hover:border-emerald-500/20 transition-all duration-300">
                        <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                            <div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/15 text-emerald-400 border border-emerald-500/20 mb-3">
                                    Backend Developer
                                </span>
                                <h3 class="font-display font-semibold text-xl text-white">Trainee Software Engineer</h3>
                                <p class="text-slate-muted text-sm">Damascus, Syria</p>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-medium text-slate-muted">Aug 2024 — Jul 2025</div>
                            </div>
                        </div>
                        <ul class="space-y-2">
                            <li class="flex items-start gap-3 text-slate-accent text-sm">
                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 mt-2 flex-shrink-0"></div>
                                Built secure RESTful APIs with Laravel, implementing advanced authentication flows
                            </li>
                            <li class="flex items-start gap-3 text-slate-accent text-sm">
                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 mt-2 flex-shrink-0"></div>
                                Designed role-based access control (RBAC) systems with granular permissions
                            </li>
                            <li class="flex items-start gap-3 text-slate-accent text-sm">
                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 mt-2 flex-shrink-0"></div>
                                Integrated payment processing and real-time notification systems
                            </li>
                        </ul>
                        <div class="flex flex-wrap gap-2 mt-5">
                            <x-tech-badge tech="Laravel" size="sm" />
                            <x-tech-badge tech="PHP" size="sm" />
                            <x-tech-badge tech="MySQL" size="sm" />
                            <x-tech-badge tech="RBAC" size="sm" />
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════
     PROJECTS SECTION
     ═══════════════════════════════════════════════ --}}
<section id="projects" class="py-32">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        <div class="flex flex-wrap items-end justify-between gap-6 mb-16">
            <x-section-header
                eyebrow="Portfolio"
                title='Selected <span class="text-electric-400">Projects</span>'
            />
            <a href="{{ route('projects.index') }}"
               class="inline-flex items-center gap-2 text-sm font-medium text-electric-400 hover:text-white transition-colors duration-200 mb-16">
                All Projects
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($projects as $project)
                <x-project-card :project="$project" />
            @empty
                {{-- Placeholder cards for demo --}}
                @foreach([
                    ['Jiljam Store', 'E-commerce platform with Filament admin and advanced product variant system.', ['Laravel', 'Filament', 'MySQL', 'RBAC'], 'https://store.jiljam.com'],
                    ['Valet Parking System', 'Scalable backend supporting electronic and traditional valet with 6 user roles and OTP auth.', ['Laravel', 'REST API', 'MySQL', 'PHP'], null],
                    ['Tayep Multiplayer Game', 'Backend logic for multiplayer game rooms with real-time state management.', ['Laravel', 'PHP', 'MySQL'], null],
                    ['Cinema Booking System', 'Movie scheduling, seat reservation, snack ordering and mood-based movie recommendations.', ['Laravel', 'PHP', 'MySQL'], null],
                    ['Hidaya Islamic App', 'Flutter app with prayer times, daily adhkar, Quran with audio recitation.', ['Flutter', 'Dart', 'REST API'], null],
                    ['E-Commerce Mobile App', 'Full-stack Flutter + Laravel app with GetX state management and clean architecture.', ['Flutter', 'Laravel', 'GetX', 'REST API'], null],
                ] as [$title, $desc, $techs, $url])
                <article class="group relative rounded-2xl overflow-hidden glass-card hover:border-electric-500/30 transition-all duration-500 hover:-translate-y-1 hover:shadow-[0_20px_60px_rgba(14,165,233,0.1)]">
                    <div class="h-48 bg-gradient-to-br from-charcoal-700 to-charcoal-800 flex items-center justify-center border-b border-white/[0.06]">
                        <div class="w-14 h-14 rounded-2xl bg-electric-500/10 flex items-center justify-center border border-electric-500/20">
                            <svg class="w-7 h-7 text-electric-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                            </svg>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-display font-semibold text-lg text-white mb-2 group-hover:text-electric-400 transition-colors duration-300">{{ $title }}</h3>
                        <p class="text-slate-muted text-sm leading-relaxed mb-4 line-clamp-2">{{ $desc }}</p>
                        <div class="flex flex-wrap gap-2 mb-5">
                            @foreach($techs as $tech)
                            <x-tech-badge :tech="$tech" size="sm" />
                            @endforeach
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-white/[0.06]">
                            <a href="#" class="text-sm font-medium text-electric-400 hover:text-electric-300 inline-flex items-center gap-2 transition-colors">
                                View Details
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                            @if($url)
                            <a href="{{ $url }}" target="_blank"
                               class="w-8 h-8 rounded-lg bg-white/5 hover:bg-electric-500/10 flex items-center justify-center text-slate-muted hover:text-electric-400 transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                            @endif
                        </div>
                    </div>
                </article>
                @endforeach
            @endforelse
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════
     SKILLS SECTION
     ═══════════════════════════════════════════════ --}}
<section id="skills" class="py-32 bg-charcoal-900/40">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        <x-section-header
            eyebrow="Skills"
            title='Technical <span class="text-electric-400">Arsenal</span>'
            align="center"
        />

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach([
                [
                    'Backend Development',
                    'text-electric-400',
                    'bg-electric-500/10',
                    'border-electric-500/20',
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2"/>',
                    ['Laravel', 'PHP', 'MySQL', 'Redis', 'REST API']
                ],
                [
                    'Mobile Development',
                    'text-emerald-400',
                    'bg-emerald-500/10',
                    'border-emerald-500/20',
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>',
                    ['Flutter', 'Dart', 'GetX', 'Dio', 'Clean Architecture']
                ],
                [
                    'Frontend & UI',
                    'text-purple-400',
                    'bg-purple-500/10',
                    'border-purple-500/20',
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
                    ['Laravel Blade', 'Tailwind CSS', 'HTML5', 'CSS3', 'Responsive Design']
                ],
                [
                    'Authentication & Security',
                    'text-amber-400',
                    'bg-amber-500/10',
                    'border-amber-500/20',
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
                    ['Session Auth', 'OTP Verification', 'RBAC', 'JWT', 'Payment APIs']
                ],
                [
                    'Database & Architecture',
                    'text-sky-400',
                    'bg-sky-500/10',
                    'border-sky-500/20',
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>',
                    ['MySQL', 'Redis', 'Eloquent ORM', 'Database Design', 'Migrations']
                ],
                [
                    'Engineering Principles',
                    'text-rose-400',
                    'bg-rose-500/10',
                    'border-rose-500/20',
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>',
                    ['Clean Architecture', 'RESTful Design', 'Scalability', 'Performance', 'Code Review']
                ],
            ] as [$title, $textColor, $bgColor, $borderColor, $icon, $skills])

            <div class="glass-card rounded-2xl p-6 hover:border-electric-500/20 transition-all duration-300 group">
                <div class="flex items-center gap-4 mb-5">
                    <div class="w-10 h-10 rounded-xl {{ $bgColor }} border {{ $borderColor }} flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 {{ $textColor }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            {!! $icon !!}
                        </svg>
                    </div>
                    <h3 class="font-display font-semibold text-white text-base">{{ $title }}</h3>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach($skills as $skill)
                    <span class="px-3 py-1.5 rounded-lg text-xs font-medium bg-white/5 text-slate-accent hover:bg-white/10 hover:text-white transition-all duration-200 cursor-default">
                        {{ $skill }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════
     CONTACT SECTION
     ═══════════════════════════════════════════════ --}}
<section id="contact" class="py-32">
    <div class="max-w-4xl mx-auto px-6 lg:px-12 text-center">

        <x-section-header
            eyebrow="Contact"
            title='Let\'s Build Something <span class="text-electric-400">Remarkable</span>'
            description="Whether you have a complex backend challenge, a mobile app concept, or just want to discuss architecture — I'm always open to great conversations."
            align="center"
        />

        <div class="grid md:grid-cols-3 gap-4 mb-12">
            <a href="mailto:ahmadmog.2091@gmail.com"
               class="glass-card rounded-2xl p-6 hover:border-electric-500/30 transition-all duration-300 hover:-translate-y-1 group">
                <div class="w-12 h-12 mx-auto mb-4 rounded-xl bg-electric-500/10 border border-electric-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-electric-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="text-xs text-electric-400 uppercase tracking-wider mb-1">Email</div>
                <div class="text-sm text-slate-accent">ahmadmog.2091@gmail.com</div>
            </a>
            <a href="tel:+963939115126"
               class="glass-card rounded-2xl p-6 hover:border-emerald-500/30 transition-all duration-300 hover:-translate-y-1 group">
                <div class="w-12 h-12 mx-auto mb-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <div class="text-xs text-emerald-400 uppercase tracking-wider mb-1">Phone</div>
                <div class="text-sm text-slate-accent">+963 939 115 126</div>
            </a>
            <div class="glass-card rounded-2xl p-6">
                <div class="w-12 h-12 mx-auto mb-4 rounded-xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="text-xs text-purple-400 uppercase tracking-wider mb-1">Location</div>
                <div class="text-sm text-slate-accent">Damascus, Syria</div>
            </div>
        </div>

        <a href="mailto:ahmadmog.2091@gmail.com"
           class="inline-flex items-center gap-3 px-10 py-4 rounded-2xl bg-electric-500 hover:bg-electric-400 text-white font-semibold text-lg transition-all duration-300 hover:shadow-[0_12px_40px_rgba(14,165,233,0.4)] hover:-translate-y-1">
            Start a Conversation
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </a>
    </div>
</section>

@endsection

@push('scripts')
<script>
// Typing Animation
const roles = [
    'Full-Stack Developer',
    'Laravel Engineer',
    'Flutter Developer',
    'API Architect',
    'Mobile App Developer',
];
let roleIndex = 0, charIndex = 0, isDeleting = false;
const el = document.getElementById('typed-text');

function type() {
    const current = roles[roleIndex];
    if (isDeleting) {
        el.textContent = current.substring(0, charIndex--);
        if (charIndex < 0) {
            isDeleting = false;
            roleIndex = (roleIndex + 1) % roles.length;
            setTimeout(type, 400);
            return;
        }
    } else {
        el.textContent = current.substring(0, charIndex++);
        if (charIndex > current.length) {
            isDeleting = true;
            setTimeout(type, 2000);
            return;
        }
    }
    setTimeout(type, isDeleting ? 60 : 100);
}
setTimeout(type, 1000);

// Reveal on scroll
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.style.opacity = '1';
            e.target.style.transform = 'translateY(0)';
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.reveal-on-scroll').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'all 0.7s ease';
    observer.observe(el);
});
</script>
@endpush