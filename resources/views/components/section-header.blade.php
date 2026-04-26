@props(['eyebrow', 'title', 'description' => null, 'align' => 'left'])

<div class="mb-16 {{ $align === 'center' ? 'text-center' : '' }}">
    @if($eyebrow)
    <div class="inline-flex items-center gap-2 mb-4">
        <div class="w-8 h-px bg-electric-400"></div>
        <span class="text-xs font-medium uppercase tracking-[0.2em] text-electric-400">{{ $eyebrow }}</span>
        <div class="w-8 h-px bg-electric-400"></div>
    </div>
    @endif

    <h2 class="font-display font-bold text-4xl lg:text-5xl text-white leading-tight">
        {!! $title !!}
    </h2>

    @if($description)
    <p class="mt-4 text-slate-accent text-lg leading-relaxed {{ $align === 'center' ? 'max-w-2xl mx-auto' : 'max-w-2xl' }}">
        {{ $description }}
    </p>
    @endif
</div>