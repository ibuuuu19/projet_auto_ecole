@props([
    'href',
    'icon' => null,
    'color' => 'indigo', // indigo | green | red | gray | purple
])

@php
    $gradients = [
        'indigo' => 'from-indigo-600 to-purple-600',
        'green'  => 'from-emerald-500 to-green-600',
        'red'    => 'from-rose-500 to-red-600',
        'gray'   => 'from-gray-600 to-gray-700',
        'purple' => 'from-purple-600 to-fuchsia-600',
    ];

    $gradient = $gradients[$color] ?? $gradients['indigo'];
@endphp

<a href="{{ $href }}"
   class="group inline-flex items-center justify-center gap-3
          px-8 py-3 rounded-full
          font-bold text-white
          bg-gradient-to-r {{ $gradient }}
          shadow-lg shadow-black/20
          transition-all duration-300
          hover:scale-105 hover:shadow-2xl">

    @if($icon)
        <i class="fas fa-{{ $icon }}
                  text-white/90
                  transition-transform duration-300
                  group-hover:rotate-[-6deg]"></i>
    @endif

    <span class="relative">
        {{ $slot }}
        <span class="absolute -bottom-1 left-0 w-0 h-[2px]
                     bg-white/70 transition-all duration-300
                     group-hover:w-full"></span>
    </span>
</a>
