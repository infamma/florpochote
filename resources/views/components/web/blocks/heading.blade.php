@props(['content'])

@php
    // Extraemos los datos del array 'content' con valores por defecto.
    $level = $content['level'] ?? 'h2';
    $text = $content['text'] ?? '';
@endphp

{{-- Centramos el encabezado para un mayor impacto visual. --}}
<div class="max-w-4xl mx-auto text-center">
    {{-- Usamos la etiqueta de encabezado dinámica (h2, h3, etc.) --}}
    <{{ $level }} class="text-3xl md:text-4xl font-bold tracking-tight">
        {{ $text }}
    </{{ $level }}>
</div>