@props(['openIndex' => 0])

<div x-data="{ open: {{ $openIndex }} }" class="space-y-2">
    {{ $slot }}
</div>
