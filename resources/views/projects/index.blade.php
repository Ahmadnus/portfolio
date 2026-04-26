@extends('layouts.app')

@section('title', 'Projects — Ahmad Almughrabi')

@section('content')
<div class="pt-32 pb-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        {{-- Header --}}
        <div class="mb-16">
            <div class="inline-flex items-center gap-2 mb-4">
                <div class="w-8 h-px bg-electric-400"></div>
                <span class="text-xs font-medium uppercase tracking-[0.2em] text-electric-400">Portfolio</span>
                <div class="w-8 h-px bg-electric-400"></div>
            </div>
            <h1 class="font-display font-bold text-5xl lg:text-6xl text-white mb-4">
                All <span class="text-electric-400">Projects</span>
            </h1>
            <p class="text-slate-accent text-lg max-w-2xl">
                A complete collection of web applications, mobile apps, and backend systems built with precision and purpose.
            </p>
        </div>

        {{-- Filter Tags --}}
        <div class="flex flex-wrap gap-3 mb-12" id="filters">
            <button onclick="filterProjects('all')" data-filter="all"
                    class="filter-btn active px-5 py-2 rounded-xl text-sm font-medium transition-all duration-200">
                All
            </button>
            @foreach(['Laravel', 'Flutter', 'PHP', 'MySQL', 'REST API'] as $tag)
            <button onclick="filterProjects('{{ strtolower($tag) }}')" data-filter="{{ strtolower($tag) }}"
                    class="filter-btn px-5 py-2 rounded-xl text-sm font-medium transition-all duration-200">
                {{ $tag }}
            </button>
            @endforeach
        </div>

        {{-- Projects Grid --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" id="projects-grid">
            @forelse($projects as $project)
                <div class="project-item" data-tags="{{ implode(',', array_map('strtolower', $project->tech_stack ?? [])) }}">
                    <x-project-card :project="$project" />
                </div>
            @empty
                {{-- Demo data --}}
                @foreach([
                    ['Jiljam Store', 'Dynamic E-commerce platform with Filament admin, advanced product variant system, RBAC, and optimized database schemas.', ['Laravel', 'Filament', 'MySQL', 'RBAC', 'PHP'], 'https://store.jiljam.com', 'live'],
                    ['Valet Parking System', 'Scalable backend supporting electronic and traditional valet services with 6 user roles, OTP verification, and payment processing.', ['Laravel', 'PHP', 'MySQL', 'REST API'], null, 'complete'],
                    ['Tayep Multiplayer Game', 'Backend logic for multiplayer game rooms with real-time state management and unique code-based joining system.', ['Laravel', 'PHP', 'MySQL'], null, 'complete'],
                    ['Cinema Booking System', 'Full movie scheduling, seat reservation, snack ordering and intelligent mood-based recommendation engine.', ['Laravel', 'PHP', 'MySQL'], null, 'complete'],
                    ['Servixa Marketplace', 'Scalable mobile platform for buying and renting services with advanced state management and seamless API integration.', ['Flutter', 'Dart', 'REST API', 'GetX'], null, 'in_progress'],
                    ['Hidaya Islamic App', 'Modern Islamic mobile application with prayer times, daily adhkar, full Quran with audio recitation from multiple reciters.', ['Flutter', 'Dart', 'REST API'], null, 'complete'],
                    ['E-Commerce Mobile App', 'Full-stack mobile app using Flutter with GetX/Dio and Laravel RESTful APIs with clean architecture patterns.', ['Flutter', 'Laravel', 'GetX', 'REST API', 'PHP'], null, 'complete'],
                ] as [$title, $desc, $techs, $url, $status])
                <div class="project-item" data-tags="{{ implode(',', array_map('strtolower', $techs)) }}">
                    <article class="group relative rounded-2xl overflow-hidden glass-card hover:border-electric-500/30 transition-all duration-500 hover:-translate-y-1 hover:shadow-[0_20px_60px_rgba(14,165,233,0.1)] h-full flex flex-col">
                        <div class="h-48 bg-gradient-to-br from-charcoal-700 to-charcoal-800 flex items-center justify-center border-b border-white/[0.06] relative">
                            <div class="w-14 h-14 rounded-2xl bg-electric-500/10 flex items-center justify-center border border-electric-500/20">
                                <svg class="w-7 h-7 text-electric-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                </svg>
                            </div>
                            @if($status === 'in_progress')
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 backdrop-blur-sm">
                                    In Progress
                                </span>
                            </div>
                            @endif
                        </div>
                        <div class="p-6 flex flex-col flex-1">
                            <h3 class="font-display font-semibold text-lg text-white mb-2 group-hover:text-electric-400 transition-colors duration-300">{{ $title }}</h3>
                            <p class="text-slate-muted text-sm leading-relaxed mb-4 flex-1">{{ $desc }}</p>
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
                </div>
                @endforeach
            @endforelse
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function filterProjects(tag) {
    const items = document.querySelectorAll('.project-item');
    const btns = document.querySelectorAll('.filter-btn');

    btns.forEach(b => {
        b.classList.toggle('active', b.dataset.filter === tag);
    });

    items.forEach(item => {
        const tags = item.dataset.tags || '';
        const match = tag === 'all' || tags.includes(tag);
        item.style.opacity = match ? '1' : '0.2';
        item.style.transform = match ? 'scale(1)' : 'scale(0.95)';
        item.style.transition = 'all 0.3s ease';
    });
}
</script>
@endpush