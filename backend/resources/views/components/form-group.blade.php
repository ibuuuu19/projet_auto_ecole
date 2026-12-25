@props([
    'name',
    'label',
    'type' => 'text',
    'required' => false,
    'placeholder' => ''
])

<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name) }}"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600
               dark:bg-gray-700 dark:text-white
               shadow-sm focus:border-purple-500 focus:ring-purple-500
               transition duration-300 ease-in-out"
    >

    @error($name)
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>
