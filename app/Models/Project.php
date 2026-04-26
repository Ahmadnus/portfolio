<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Parsedown;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'category',
        'role',
        'tech_stack',
        'images',
        'thumbnail',
        'live_url',
        'github_url',
        'status',
        'sort_order',
        'featured',
    ];

    protected $casts = [
        'tech_stack' => 'array',
        'images'     => 'array',
        'featured'   => 'boolean',
    ];

    // Auto-generate slug on creation
    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title);
            }
        });

        static::updating(function (Project $project) {
            if ($project->isDirty('title') && !$project->isDirty('slug')) {
                $project->slug = Str::slug($project->title);
            }
        });
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('created_at');
    }

    // Accessors
    public function getDescriptionHtmlAttribute(): string
    {
        if (!$this->description) return '';

        // Use Parsedown if installed, otherwise basic markdown
        if (class_exists(Parsedown::class)) {
            return (new Parsedown())->text($this->description);
        }

        // Basic fallback: wrap in paragraphs
        return '<p class="text-slate-accent leading-relaxed">' .
               nl2br(e($this->description)) .
               '</p>';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}