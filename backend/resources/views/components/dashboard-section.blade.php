@props([
    'title',
    'icon' => null
])

<div class="relative rounded-[2rem] p-8
            bg-white/80 dark:bg-white/5
            backdrop-blur-xl
            border border-gray-200/60 dark:border-white/10
            shadow-[0_30px_80px_-30px_rgba(0,0,0,0.5)]
            space-y-6
            transition">

    {{-- Glow décoratif --}}
    <div class="absolute -top-10 -right-10 w-32 h-32
                bg-indigo-500/20 dark:bg-indigo-400/20
                blur-3xl rounded-full"></div>

    <h2 class="flex items-center gap-3 text-xl font-extrabold
               text-gray-900 dark:text-gray-100">

        @if($icon)
            <span class="flex items-center justify-center
                         w-10 h-10 rounded-full
                         bg-indigo-100 dark:bg-indigo-900/40
                         text-indigo-600 dark:text-indigo-400
                         shadow">
                <i class="fas fa-{{ $icon }}"></i>
            </span>
        @endif

        {{ $title }}
    </h2>

    <div class="relative z-10">
        {{ $slot }}
    </div>
</div>
