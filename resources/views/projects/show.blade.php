@extends('layouts.app')

@section('title', ($project->title ?? 'Project') . ' — Ahmad Almughrabi')

@section('content')
<div class="pt-32 pb-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        {{-- Back Link --}}
        <a href="{{ route('projects.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-muted hover:text-white transition-colors mb-12 group">
            <svg class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
            </svg>
            Back to Projects
        </a>

        <div class="grid lg:grid-cols-3 gap-12">

            {{-- Main Content --}}
            <div class="lg:col-span-2">

                {{-- Hero Image / Gallery --}}
                <div class="glass-card rounded-3xl overflow-hidden mb-10">
                    <div class="relative h-72 md:h-96 bg-gradient-to-br from-charcoal-700 to-charcoal-800 flex items-center justify-center" id="main-image">
                        @if(isset($project->images[0]))
                            <img src="{{ Storage::url($project->images[0]) }}"
                                 alt="{{ $project->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-20 h-20 rounded-3xl bg-electric-500/10 flex items-center justify-center border border-electric-500/20">
                                <svg class="w-10 h-10 text-electric-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Thumbnail Gallery --}}
                    @if(isset($project->images) && count($project->images) > 1)
                    <div class="p-4 flex gap-3 overflow-x-auto">
                        @foreach($project->images as $i => $image)
                        <button onclick="setMainImage('{{ Storage::url($image) }}')"
                                class="w-20 h-16 rounded-xl overflow-hidden flex-shrink-0 opacity-60 hover:opacity-100 transition-opacity duration-200 border border-white/10 hover:border-electric-400/50">
                            <img src="{{ Storage::url($image) }}" class="w-full h-full object-cover">
                        </button>
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- Status Badge --}}
                @if(isset($project->status))
                <div class="mb-4">
                    @if($project->status === 'in_progress')
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">In Progress</span>
                    @else
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-electric-500/20 text-electric-400 border border-electric-500/30">Completed</span>
                    @endif
                </div>
                @endif

                {{-- Title --}}
                <h1 class="font-display font-bold text-4xl lg:text-5xl text-white mb-6">
                    {{ $project->title ?? 'Project Title' }}
                </h1>

                {{-- Description (Markdown supported) --}}
                <div class="prose-dark">
                    {!! $project->description_html ?? '<p class="text-slate-accent leading-relaxed">Project description will appear here with full markdown support including code blocks, lists, and formatted text.</p>' !!}
                </div>

            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">

                {{-- Action Buttons --}}
                <div class="glass-card rounded-2xl p-6">
                    <div class="space-y-3">
                        @if(isset($project->live_url) && $project->live_url)
                        <a href="{{ $project->live_url }}" target="_blank"
                           class="w-full flex items-center justify-center gap-3 px-6 py-3 rounded-xl bg-electric-500 hover:bg-electric-400 text-white font-medium transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            View Live
                        </a>
                        @endif
                        @if(isset($project->github_url) && $project->github_url)
                        <a href="{{ $project->github_url }}" target="_blank"
                           class="w-full flex items-center justify-center gap-3 px-6 py-3 rounded-xl glass-card hover:border-electric-500/30 text-white font-medium transition-all duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/>
                            </svg>
                            Source Code
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Tech Stack --}}
                <div class="glass-card rounded-2xl p-6">
                    <h3 class="font-display font-semibold text-white mb-4 text-sm uppercase tracking-wider">Tech Stack</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($project->tech_stack ?? ['Laravel', 'PHP', 'MySQL', 'REST API'] as $tech)
                        <x-tech-badge :tech="$tech" />
                        @endforeach
                    </div>
                </div>

                {{-- Project Meta --}}
                <div class="glass-card rounded-2xl p-6">
                    <h3 class="font-display font-semibold text-white mb-4 text-sm uppercase tracking-wider">Details</h3>
                    <div class="space-y-4">
                        @if(isset($project->created_at))
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-muted">Year</span>
                            <span class="text-slate-accent">{{ $project->created_at->format('Y') }}</span>
                        </div>
                        @endif
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-muted">Category</span>
                            <span class="text-slate-accent">{{ $project->category ?? 'Web Application' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-muted">Role</span>
                            <span class="text-slate-accent">{{ $project->role ?? 'Full-Stack Developer' }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function setMainImage(src) {
    const container = document.getElementById('main-image');
    const img = container.querySelector('img');
    if (img) {
        img.style.opacity = '0';
        setTimeout(() => {
            img.src = src;
            img.style.opacity = '1';
        }, 200);
        img.style.transition = 'opacity 0.2s ease';
    }
}
</script>
@endpush