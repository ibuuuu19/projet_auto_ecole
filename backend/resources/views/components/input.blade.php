@props([
    'name',
    'label' => null,
    'type' => 'text',
    'icon' => null,
    'required' => false,
])

<div class="space-y-1">

    {{-- LABEL --}}
    @if ($label)
        <label for="{{ $name }}"
               class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    {{-- INPUT WRAPPER --}}
    <div class="relative group">

        {{-- ICON (OPTIONAL) --}}
        @if($icon)
            <i class="fas fa-{{ $icon }}
                      absolute left-4 top-1/2 -translate-y-1/2
                      text-indigo-400 dark:text-indigo-500
                      transition-all duration-300
                      group-focus-within:text-indigo-600
                      group-focus-within:scale-110"></i>
        @endif

        {{-- INPUT --}}
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name) }}"
            @if($required) required @endif

            {{ $attributes->merge([
                'class' => '
                    w-full ' . ($icon ? 'pl-12' : 'pl-4') . ' pr-4 py-3.5
                    rounded-xl
                    bg-gray-50 dark:bg-gray-800
                    border border-gray-300 dark:border-gray-700
                    text-gray-900 dark:text-white
                    placeholder-gray-400 dark:placeholder-gray-500
                    focus:outline-none
                    focus:ring-2 focus:ring-indigo-500
                    focus:border-indigo-500
                    transition-all
                '
            ]) }}
        />

    </div>

    {{-- ERROR --}}
    @error($name)
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror

</div>
