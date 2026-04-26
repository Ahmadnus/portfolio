@props(['project'])

<article class="group relative rounded-2xl overflow-hidden glass-card hover:border-electric-500/30 transition-all duration-500 hover:-translate-y-1 hover:shadow-[0_20px_60px_rgba(14,165,233,0.1)]">

    {{-- Thumbnail --}}
    <div class="relative h-52 overflow-hidden bg-charcoal-800">
        @if($project->thumbnail)
            <img src="{{ Storage::url($project->thumbnail) }}"
                 alt="{{ $project->title }}"
                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
        @else
            <div class="w-full h-full flex items-center justify-center">
                <div class="w-16 h-16 rounded-2xl bg-electric-500/10 flex items-center justify-center border border-electric-500/20">
                    <svg class="w-8 h-8 text-electric-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                </div>
            </div>
        @endif

        {{-- Glass Overlay on Hover --}}
        <div class="absolute inset-0 bg-gradient-to-t from-charcoal-950/90 via-charcoal-900/40 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-300"></div>

        {{-- Status Badge --}}
        @if($project->status === 'in_progress')
        <div class="absolute top-4 right-4">
            <span class="px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 backdrop-blur-sm">
                In Progress
            </span>
        </div>
        @endif
    </div>

    {{-- Content --}}
    <div class="p-6">
        <h3 class="font-display font-semibold text-lg text-white mb-2 group-hover:text-electric-400 transition-colors duration-300">
            {{ $project->title }}
        </h3>
        <p class="text-slate-muted text-sm leading-relaxed line-clamp-3 mb-5">
            {{ Str::limit(strip_tags($project->description), 120) }}
        </p>

        {{-- Tech Stack Badges --}}
        <div class="flex flex-wrap gap-2 mb-5">
            @foreach($project->tech_stack ?? [] as $tech)
            <x-tech-badge :tech="$tech" size="sm" />
            @endforeach
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-between pt-4 border-t border-white/[0.06]">
            <a href="{{ route('projects.show', $project->slug) }}"
               class="inline-flex items-center gap-2 text-sm font-medium text-electric-400 hover:text-electric-300 transition-colors duration-200">
                View Details
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>

            @if($project->live_url)
            <a href="{{ $project->live_url }}" target="_blank"
               class="w-8 h-8 rounded-lg bg-white/5 hover:bg-electric-500/10 flex items-center justify-center text-slate-muted hover:text-electric-400 transition-all duration-200">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
            @endif
        </div>
    </div>
</article>