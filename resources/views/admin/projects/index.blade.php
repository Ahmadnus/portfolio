@extends('layouts.admin')

@section('title', 'Projects')
@section('page-title', 'Projects')

@section('content')

<div class="flex justify-between items-center mb-8">
    <p class="text-[#64748b] text-sm">Manage your portfolio projects</p>
    <a href="{{ route('admin.projects.create') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0ea5e9] hover:bg-[#38bdf8] text-white text-sm font-medium transition-all duration-200">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        New Project
    </a>
</div>

<div class="glass-card rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-white/[0.06]">
                <th class="text-left p-5 text-xs font-medium text-[#64748b] uppercase tracking-wider">Project</th>
                <th class="text-left p-5 text-xs font-medium text-[#64748b] uppercase tracking-wider hidden md:table-cell">Stack</th>
                <th class="text-left p-5 text-xs font-medium text-[#64748b] uppercase tracking-wider">Status</th>
                <th class="text-right p-5 text-xs font-medium text-[#64748b] uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/[0.04]">
            @forelse($projects as $project)
            <tr class="hover:bg-white/[0.02] transition-colors">
                <td class="p-5">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-[#161b24] border border-white/[0.06] overflow-hidden flex-shrink-0">
                            @if($project->thumbnail)
                                <img src="{{ Storage::url($project->thumbnail) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-[#38bdf8]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div>
                            <div class="font-medium text-white text-sm">{{ $project->title }}</div>
                            <div class="text-xs text-[#64748b] mt-0.5">{{ $project->created_at->format('M j, Y') }}</div>
                        </div>
                    </div>
                </td>
                <td class="p-5 hidden md:table-cell">
                    <div class="flex flex-wrap gap-1.5 max-w-xs">
                        @foreach(array_slice($project->tech_stack ?? [], 0, 3) as $tech)
                        <span class="px-2 py-0.5 rounded text-xs bg-white/5 text-[#94a3b8]">{{ $tech }}</span>
                        @endforeach
                        @if(count($project->tech_stack ?? []) > 3)
                        <span class="px-2 py-0.5 rounded text-xs bg-white/5 text-[#64748b]">+{{ count($project->tech_stack) - 3 }}</span>
                        @endif
                    </div>
                </td>
                <td class="p-5">
                    <span class="px-2.5 py-1 rounded-lg text-xs font-medium
                        {{ $project->status === 'published' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' :
                           ($project->status === 'in_progress' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' :
                           'bg-slate-500/10 text-slate-400 border border-slate-500/20') }}">
                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                    </span>
                </td>
                <td class="p-5">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('projects.show', $project->slug) }}" target="_blank"
                           class="p-2 rounded-lg hover:bg-white/5 text-[#64748b] hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                        <a href="{{ route('admin.projects.edit', $project) }}"
                           class="p-2 rounded-lg hover:bg-[#0ea5e9]/10 text-[#64748b] hover:text-[#38bdf8] transition-all">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}"
                              onsubmit="return confirm('Delete this project?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="p-2 rounded-lg hover:bg-red-500/10 text-[#64748b] hover:text-red-400 transition-all">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="p-12 text-center text-[#64748b]">
                    No projects found. <a href="{{ route('admin.projects.create') }}" class="text-[#38bdf8] hover:underline">Add your first project.</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if(method_exists($projects, 'links'))
<div class="mt-6">{{ $projects->links() }}</div>
@endif

@endsection