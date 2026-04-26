<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::ordered()->paginate(15);
        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'nullable|string|max:100',
            'role'        => 'nullable|string|max:100',
            'tech_stack'  => 'nullable|string',
            'live_url'    => 'nullable|url|max:500',
            'github_url'  => 'nullable|url|max:500',
            'status'      => 'required|in:draft,published,in_progress',
            'sort_order'  => 'nullable|integer',
            'images.*'    => 'nullable|image|max:5120',
        ]);

        // Parse tech stack from comma-separated string
        $techStack = $this->parseTechStack($request->input('tech_stack', ''));

        // Handle image uploads
        [$imagePaths, $thumbnail] = $this->handleImageUploads($request);

        $project = Project::create([
            'title'       => $validated['title'],
            'slug'        => Str::slug($validated['title']),
            'description' => $validated['description'] ?? null,
            'category'    => $validated['category'] ?? 'Web Application',
            'role'        => $validated['role'] ?? null,
            'tech_stack'  => $techStack,
            'images'      => $imagePaths,
            'thumbnail'   => $thumbnail,
            'live_url'    => $validated['live_url'] ?? null,
            'github_url'  => $validated['github_url'] ?? null,
            'status'      => $validated['status'],
            'sort_order'  => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', "Project \"{$project->title}\" created successfully.");
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'nullable|string|max:100',
            'role'        => 'nullable|string|max:100',
            'tech_stack'  => 'nullable|string',
            'live_url'    => 'nullable|url|max:500',
            'github_url'  => 'nullable|url|max:500',
            'status'      => 'required|in:draft,published,in_progress',
            'sort_order'  => 'nullable|integer',
            'images.*'    => 'nullable|image|max:5120',
            'existing_images' => 'nullable|array',
        ]);

        $techStack = $this->parseTechStack($request->input('tech_stack', ''));

        // Keep existing images that weren't removed, then append new uploads
        $existingImages = $request->input('existing_images', []);
        [$newImages, $newThumbnail] = $this->handleImageUploads($request);

        // Delete removed images from storage
        $removedImages = array_diff($project->images ?? [], $existingImages);
        foreach ($removedImages as $removedImage) {
            Storage::disk('public')->delete($removedImage);
        }

        $allImages   = array_merge($existingImages, $newImages);
        $thumbnail   = $newThumbnail ?: ($existingImages[0] ?? $project->thumbnail);

        $project->update([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'category'    => $validated['category'] ?? 'Web Application',
            'role'        => $validated['role'] ?? null,
            'tech_stack'  => $techStack,
            'images'      => $allImages,
            'thumbnail'   => $thumbnail,
            'live_url'    => $validated['live_url'] ?? null,
            'github_url'  => $validated['github_url'] ?? null,
            'status'      => $validated['status'],
            'sort_order'  => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', "Project \"{$project->title}\" updated successfully.");
    }

    public function destroy(Project $project): RedirectResponse
    {
        // Delete all associated images
        foreach ($project->images ?? [] as $image) {
            Storage::disk('public')->delete($image);
        }

        $title = $project->title;
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', "Project \"{$title}\" deleted.");
    }

    // ─── Helpers ─────────────────────────────────────────────

    private function parseTechStack(string $raw): array
    {
        if (empty(trim($raw))) return [];

        return array_values(
            array_filter(
                array_map('trim', explode(',', $raw))
            )
        );
    }

    private function handleImageUploads(Request $request): array
    {
        $paths     = [];
        $thumbnail = null;

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $file) {
                $path    = $file->store('projects', 'public');
                $paths[] = $path;
                if ($i === 0) {
                    $thumbnail = $path;
                }
            }
        }

        return [$paths, $thumbnail];
    }
}