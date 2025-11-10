@props([
    'title',
    'index' => 0, // índice del item
    'active' => false, // permite abrir uno por defecto
])

<div x-data="{ open: @js($active) }" x-init="$watch('open', value => {
    if (value) {
        $root.querySelectorAll('[x-data]').forEach(el => {
            if (el !== $el) el.__x.$data.open = false;
        })
    }
})" class="border-b">
    <!-- Header -->
    <button type="button" @click="open = !open"
        class="flex justify-between items-center w-full px-4 py-2 text-left text-gray-800 font-semibold hover:bg-gray-100 focus:outline-none">
        <span>{{ $title }}</span>
        <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
        </svg>
    </button>

    <!-- Contenido -->
    <div x-show="open" x-collapse class="px-4 py-2 bg-gray-50">
        {{ $slot }}
    </div>
</div>
