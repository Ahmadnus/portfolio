@props(['tech', 'size' => 'md'])

@php
$colors = [
    'Laravel'    => ['bg' => 'bg-red-500/15',    'text' => 'text-red-400',    'border' => 'border-red-500/20'],
    'PHP'        => ['bg' => 'bg-purple-500/15',  'text' => 'text-purple-400', 'border' => 'border-purple-500/20'],
    'Flutter'    => ['bg' => 'bg-sky-500/15',     'text' => 'text-sky-400',    'border' => 'border-sky-500/20'],
    'Dart'       => ['bg' => 'bg-sky-500/15',     'text' => 'text-sky-400',    'border' => 'border-sky-500/20'],
    'MySQL'      => ['bg' => 'bg-orange-500/15',  'text' => 'text-orange-400', 'border' => 'border-orange-500/20'],
    'Redis'      => ['bg' => 'bg-red-500/15',     'text' => 'text-red-400',    'border' => 'border-red-500/20'],
    'Filament'   => ['bg' => 'bg-amber-500/15',   'text' => 'text-amber-400',  'border' => 'border-amber-500/20'],
    'REST API'   => ['bg' => 'bg-emerald-500/15', 'text' => 'text-emerald-400','border' => 'border-emerald-500/20'],
    'RESTful API'=> ['bg' => 'bg-emerald-500/15', 'text' => 'text-emerald-400','border' => 'border-emerald-500/20'],
    'GetX'       => ['bg' => 'bg-teal-500/15',    'text' => 'text-teal-400',   'border' => 'border-teal-500/20'],
    'Tailwind'   => ['bg' => 'bg-cyan-500/15',    'text' => 'text-cyan-400',   'border' => 'border-cyan-500/20'],
    'JavaScript' => ['bg' => 'bg-yellow-500/15',  'text' => 'text-yellow-400', 'border' => 'border-yellow-500/20'],
    'RBAC'       => ['bg' => 'bg-indigo-500/15',  'text' => 'text-indigo-400', 'border' => 'border-indigo-500/20'],
];

$color = $colors[$tech] ?? ['bg' => 'bg-slate-500/15', 'text' => 'text-slate-400', 'border' => 'border-slate-500/20'];
$padding = $size === 'sm' ? 'px-2.5 py-0.5 text-xs' : 'px-3 py-1 text-sm';
@endphp

<span class="inline-flex items-center {{ $padding }} rounded-md font-medium {{ $color['bg'] }} {{ $color['text'] }} {{ $color['border'] }} border">
    {{ $tech }}
</span>