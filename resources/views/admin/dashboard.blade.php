@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stats Grid --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
    @foreach([
        ['Total Projects', $stats['total'] ?? 0, 'text-[#38bdf8]', 'bg-[#0ea5e9]/10', 'border-[#0ea5e9]/20', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>'],
        ['Published', $stats['published'] ?? 0, 'text-emerald-400', 'bg-emerald-500/10', 'border-emerald-500/20', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/>'],
        ['In Progress', $stats['in_progress'] ?? 0, 'text-amber-400', 'bg-amber-500/10', 'border-amber-500/20', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
        ['Draft', $stats['draft'] ?? 0, 'text-slate-400', 'bg-slate-500/10', 'border-slate-500/20', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>'],
    ] as [$label, $val, $textColor, $bgColor, $borderColor, $icon])
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-10 h-10 rounded-xl {{ $bgColor }} border {{ $borderColor }} flex items-center justify-center">
                <svg class="w-5 h-5 {{ $textColor }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">{!! $icon !!}</svg>
            </div>
        </div>
        <div class="font-display font-bold text-3xl text-white mb-1">{{ $val }}</div>
        <div class="text-xs text-[#64748b] uppercase tracking-wider">{{ $label }}</div>
    </div>
    @endforeach
</div>

{{-- Recent Projects --}}
<div class="glass-card rounded-2xl overflow-hidden">
    <div class="flex items-center justify-between p-6 border-b border-white/[0.06]">
        <h2 class="font-display font-semibold text-lg">Recent Projects</h2>
        <a href="{{ route('admin.projects.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0ea5e9]/10 text-[#38bdf8] border border-[#0ea5e9]/20 text-sm font-medium hover:bg-[#0ea5e9]/20 transition-all duration-200">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Project
        </a>
    </div>

    <div class="divide-y divide-white/[0.04]">
        @forelse($recentProjects ?? [] as $project)
        <div class="flex items-center justify-between p-5 hover:bg-white/[0.02] transition-colors">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-[#161b24] border border-white/[0.06] flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-[#38bdf8]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                </div>
                <div>
                    <div class="font-medium text-white text-sm">{{ $project->title }}</div>
                    <div class="text-xs text-[#64748b]">{{ $project->created_at->diffForHumans() }}</div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 rounded-lg text-xs font-medium
                    {{ $project->status === 'published' ? 'bg-emerald-500/10 text-emerald-400' : ($project->status === 'in_progress' ? 'bg-amber-500/10 text-amber-400' : 'bg-slate-500/10 text-slate-400') }}">
                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                </span>
                <a href="{{ route('admin.projects.edit', $project) }}"
                   class="text-[#64748b] hover:text-[#38bdf8] transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>
            </div>
        </div>
        @empty
        <div class="p-10 text-center text-[#64748b]">
            <svg class="w-12 h-12 mx-auto mb-4 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
            No projects yet. <a href="{{ route('admin.projects.create') }}" class="text-[#38bdf8] hover:underline">Create your first one.</a>
        </div>
        @endforelse
    </div>
</div>

@endsection