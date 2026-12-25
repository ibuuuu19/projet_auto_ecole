@props(['active'])

@php
$base = '
    relative inline-flex items-center gap-2
    px-3 py-2
    rounded-xl
    text-sm font-semibold
    transition-all duration-300 ease-out
    focus:outline-none focus-visible:ring-2
    focus-visible:ring-indigo-500/60
    focus-visible:ring-offset-2
    focus-visible:ring-offset-white
    dark:focus-visible:ring-offset-gray-900
';

$activeClasses = '
    text-indigo-700 dark:text-indigo-300
    bg-indigo-50 dark:bg-indigo-900/30
    shadow-sm
';

$inactiveClasses = '
    text-gray-600 dark:text-gray-400
    hover:text-indigo-600 dark:hover:text-indigo-300
    hover:bg-gray-100 dark:hover:bg-gray-800
';

$indicator = $active
    ? 'after:absolute after:-bottom-1 after:left-1/2 after:-translate-x-1/2
       after:w-6 after:h-[3px]
       after:rounded-full
       after:bg-gradient-to-r after:from-indigo-500 after:to-purple-500'
    : '';
@endphp

<a {{ $attributes->merge([
    'class' => $base . ($active ? $activeClasses : $inactiveClasses) . $indicator
]) }}>
    {{ $slot }}
</a>
