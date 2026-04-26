@extends('layouts.admin')

@section('title', isset($project) ? 'Edit Project' : 'New Project')
@section('page-title', isset($project) ? 'Edit Project' : 'New Project')

@section('content')

<div class="max-w-4xl">
    <form method="POST"
          action="{{ isset($project) ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
          enctype="multipart/form-data"
          class="space-y-8">
        @csrf
        @if(isset($project)) @method('PUT') @endif

        @if($errors->any())
        <div class="px-4 py-3 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Basic Info --}}
        <div class="glass-card rounded-2xl p-8">
            <h2 class="font-display font-semibold text-white mb-6">Basic Information</h2>

            <div class="grid md:grid-cols-2 gap-6">
                {{-- Title --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-[#94a3b8] uppercase tracking-wider mb-2">
                        Project Title <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title', $project->title ?? '') }}"
                           placeholder="e.g. E-commerce Platform"
                           class="w-full bg-[#0f1117] border border-white/[0.08] rounded-xl px-4 py-3 text-white placeholder-[#64748b] focus:outline-none focus:border-[#0ea5e9]/50 focus:ring-1 focus:ring-[#0ea5e9]/20 transition-all duration-200 text-sm">
                </div>

                {{-- Category --}}
                <div>
                    <label class="block text-xs font-medium text-[#94a3b8] uppercase tracking-wider mb-2">Category</label>
                    <select name="category"
                            class="w-full bg-[#0f1117] border border-white/[0.08] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#0ea5e9]/50 transition-all duration-200 text-sm">
                        @foreach(['Web Application', 'Mobile Application', 'Backend API', 'Full-Stack', 'Game Backend'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $project->category ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-xs font-medium text-[#94a3b8] uppercase tracking-wider mb-2">Status</label>
                    <select name="status"
                            class="w-full bg-[#0f1117] border border-white/[0.08] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#0ea5e9]/50 transition-all duration-200 text-sm">
                        <option value="published" {{ old('status', $project->status ?? '') === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ old('status', $project->status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="in_progress" {{ old('status', $project->status ?? '') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    </select>
                </div>

                {{-- Role --}}
                <div>
                    <label class="block text-xs font-medium text-[#94a3b8] uppercase tracking-wider mb-2">Your Role</label>
                    <input type="text" name="role" value="{{ old('role', $project->role ?? '') }}"
                           placeholder="e.g. Full-Stack Developer"
                           class="w-full bg-[#0f1117] border border-white/[0.08] rounded-xl px-4 py-3 text-white placeholder-[#64748b] focus:outline-none focus:border-[#0ea5e9]/50 transition-all duration-200 text-sm">
                </div>

                {{-- Sort Order --}}
                <div>
                    <label class="block text-xs font-medium text-[#94a3b8] uppercase tracking-wider mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}"
                           class="w-full bg-[#0f1117] border border-white/[0.08] rounded-xl px-4 py-3 text-white placeholder-[#64748b] focus:outline-none focus:border-[#0ea5e9]/50 transition-all duration-200 text-sm">
                </div>
            </div>
        </div>

        {{-- Description --}}
        <div class="glass-card rounded-2xl p-8">
            <h2 class="font-display font-semibold text-white mb-2">Description</h2>
            <p class="text-xs text-[#64748b] mb-4">Supports Markdown formatting</p>
            <textarea name="description" rows="10"
                      placeholder="Describe the project... **bold**, *italic*, `code`, etc."
                      class="w-full bg-[#0f1117] border border-white/[0.08] rounded-xl px-4 py-3 text-white placeholder-[#64748b] focus:outline-none focus:border-[#0ea5e9]/50 transition-all duration-200 text-sm font-mono leading-relaxed resize-none">{{ old('description', $project->description ?? '') }}</textarea>
        </div>

        {{-- Tech Stack --}}
        <div class="glass-card rounded-2xl p-8">
            <h2 class="font-display font-semibold text-white mb-2">Tech Stack</h2>
            <p class="text-xs text-[#64748b] mb-4">Comma-separated values</p>
            <input type="text" name="tech_stack"
                   value="{{ old('tech_stack', isset($project) ? implode(', ', $project->tech_stack ?? []) : '') }}"
                   placeholder="Laravel, PHP, MySQL, Redis, REST API"
                   class="w-full bg-[#0f1117] border border-white/[0.08] rounded-xl px-4 py-3 text-white placeholder-[#64748b] focus:outline-none focus:border-[#0ea5e9]/50 transition-all duration-200 text-sm">

            {{-- Quick Add Buttons --}}
            <div class="flex flex-wrap gap-2 mt-4" id="quick-tech">
                @foreach(['Laravel', 'PHP', 'MySQL', 'Redis', 'Flutter', 'Dart', 'GetX', 'REST API', 'Filament', 'RBAC', 'JavaScript', 'Tailwind'] as $tech)
                <button type="button"
                        onclick="addTech('{{ $tech }}')"
                        class="px-3 py-1.5 rounded-lg text-xs bg-white/5 text-[#94a3b8] hover:bg-[#0ea5e9]/10 hover:text-[#38bdf8] border border-transparent hover:border-[#0ea5e9]/20 transition-all duration-200">
                    + {{ $tech }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- Links --}}
        <div class="glass-card rounded-2xl p-8">
            <h2 class="font-display font-semibold text-white mb-6">Links</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-medium text-[#94a3b8] uppercase tracking-wider mb-2">Live URL</label>
                    <input type="url" name="live_url" value="{{ old('live_url', $project->live_url ?? '') }}"
                           placeholder="https://your-project.com"
                           class="w-full bg-[#0f1117] border border-white/[0.08] rounded-xl px-4 py-3 text-white placeholder-[#64748b] focus:outline-none focus:border-[#0ea5e9]/50 transition-all duration-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#94a3b8] uppercase tracking-wider mb-2">GitHub URL</label>
                    <input type="url" name="github_url" value="{{ old('github_url', $project->github_url ?? '') }}"
                           placeholder="https://github.com/username/repo"
                           class="w-full bg-[#0f1117] border border-white/[0.08] rounded-xl px-4 py-3 text-white placeholder-[#64748b] focus:outline-none focus:border-[#0ea5e9]/50 transition-all duration-200 text-sm">
                </div>
            </div>
        </div>

        {{-- Images --}}
        <div class="glass-card rounded-2xl p-8">
            <h2 class="font-display font-semibold text-white mb-2">Images</h2>
            <p class="text-xs text-[#64748b] mb-6">First image is used as thumbnail. Max 5MB per image.</p>

            {{-- Existing Images --}}
            @if(isset($project) && count($project->images ?? []) > 0)
            <div class="flex gap-4 mb-6 flex-wrap">
                @foreach($project->images as $i => $image)
                <div class="relative group">
                    <img src="{{ Storage::url($image) }}" class="w-24 h-20 object-cover rounded-xl border border-white/10">
                    <button type="button"
                            onclick="removeImage({{ $i }})"
                            class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                    <input type="hidden" name="existing_images[]" value="{{ $image }}">
                </div>
                @endforeach
            </div>
            @endif

            <div class="border-2 border-dashed border-white/[0.08] rounded-xl p-8 text-center hover:border-[#0ea5e9]/30 transition-colors duration-200 relative">
                <input type="file" name="images[]" multiple accept="image/*"
                       class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                <svg class="w-10 h-10 text-[#64748b] mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-[#64748b] text-sm">Click to upload or drag images here</p>
                <p class="text-[#475569] text-xs mt-1">PNG, JPG, WEBP up to 5MB each</p>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex items-center gap-4">
            <button type="submit"
                    class="px-8 py-3 rounded-xl bg-[#0ea5e9] hover:bg-[#38bdf8] text-white font-semibold transition-all duration-200 hover:shadow-[0_8px_25px_rgba(14,165,233,0.3)]">
                {{ isset($project) ? 'Update Project' : 'Create Project' }}
            </button>
            <a href="{{ route('admin.projects.index') }}"
               class="px-6 py-3 rounded-xl glass-card text-[#94a3b8] hover:text-white transition-all duration-200 font-medium text-sm">
                Cancel
            </a>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
function addTech(tech) {
    const input = document.querySelector('input[name="tech_stack"]');
    const current = input.value.trim();
    if (current === '') {
        input.value = tech;
    } else if (!current.toLowerCase().includes(tech.toLowerCase())) {
        input.value = current + ', ' + tech;
    }
}

function removeImage(index) {
    const inputs = document.querySelectorAll('input[name="existing_images[]"]');
    const containers = document.querySelectorAll('.relative.group');
    if (containers[index]) {
        containers[index].remove();
    }
}
</script>
@endpush