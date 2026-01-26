@props(['content'])

@php
    $text = $content['text'] ?? 'Saber Más';
    $url = $content['url'] ?? '#';
    $target = ($content['target'] ?? false) ? '_blank' : '_self';
@endphp

<div class="text-center">
    <a href="{{ $url }}"
       target="{{ $target }}"
       rel="{{ $target === '_blank' ? 'noopener noreferrer' : '' }}"
       class="inline-block bg-teal-500 hover:bg-teal-600 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition-transform duration-300 ease-in-out hover:scale-105">
        {{ $text }}
    </a>
</div>