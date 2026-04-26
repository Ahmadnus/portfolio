<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description')->nullable();
            $table->string('category')->default('Web Application');
            $table->string('role')->nullable();

            // JSON columns
            $table->json('tech_stack')->nullable();  // ["Laravel", "PHP", "MySQL"]
            $table->json('images')->nullable();       // ["path/to/img1.jpg", "path/to/img2.jpg"]
            $table->string('thumbnail')->nullable();  // path to primary image

            // Links
            $table->string('live_url')->nullable();
            $table->string('github_url')->nullable();

            // Meta
            $table->enum('status', ['draft', 'published', 'in_progress'])->default('draft');
            $table->integer('sort_order')->default(0);
            $table->boolean('featured')->default(false);

            $table->timestamps();

            // Indexes
            $table->index(['status', 'sort_order']);
            $table->index('featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};