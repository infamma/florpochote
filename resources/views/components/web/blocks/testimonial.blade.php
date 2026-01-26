@props(['content'])

@php
    $text = $content['text'] ?? '';
    $author = $content['author'] ?? '';
    $role = $content['role'] ?? '';
@endphp

<div class="max-w-3xl mx-auto text-center">
    <blockquote class="relative">
        {{-- Icono de comillas para decorar --}}
        <svg class="absolute top-0 left-0 transform -translate-x-6 -translate-y-6 h-16 w-16 text-gray-700" fill="currentColor" viewBox="0 0 32 32" aria-hidden="true">
            <path d="M9.333 4C4.18 4 0 8.18 0 13.333c0 5.153 4.18 9.333 9.333 9.333.34 0 .66-.02.98-.06-1.42-1.9-2.313-4.14-2.313-6.613 0-4.52 3.693-8.213 8.213-8.213h.787V4H9.333zm13.334 0c-5.153 0-9.333 4.18-9.333 9.333 0 5.153 4.18 9.333 9.333 9.333.34 0 .66-.02.98-.06-1.42-1.9-2.313-4.14-2.313-6.613 0-4.52 3.693-8.213 8.213-8.213h.787V4h-7.667z" />
        </svg>
        <p class="text-xl md:text-2xl italic leading-relaxed">"{{ $text }}"</p>
        <footer class="mt-6">
            <div class="font-bold text-lg">{{ $author }}</div>
            @if ($role)
                <div class="text-gray-400">{{ $role }}</div>
            @endif
        </footer>
    </blockquote>
</div>