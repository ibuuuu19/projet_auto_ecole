<div class="relative" x-data="{ open: false }">
<button @click="open = !open" class="flex items-center gap-1 hover:text-white/80 uppercase font-bold text-[11px] tracking-widest">
{{ app()->getLocale() }}
<i class="fas fa-chevron-down text-[8px]"></i>
</button>

<div x-show="open" @click.outside="open = false" x-cloak 
     class="absolute right-0 mt-2 w-24 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-100 dark:border-gray-700 py-1 z-[70]">
    @foreach(['fr' => 'Français', 'en' => 'English', 'wo' => 'Wolof'] as $code => $label)
        <a href="{{ route('lang.switch', $code) }}" class="block px-3 py-2 text-[11px] font-bold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
            {{ $label }}
        </a>
    @endforeach
</div>


</div>