@props(['content'])

@php
    $url = $content['url'] ?? '';
    $caption = $content['caption'] ?? '';
@endphp

{{-- Reducimos el contenedor de 5xl a 2xl para que sea más angosto --}}
<div class="max-w-2xl mx-auto my-6 px-4">
    <figure class="relative group">
        {{-- 
            1. mx-auto: Centra la imagen.
            2. max-h-[500px]: IMPORTANTE. Nunca dejará que la imagen mida más de 500px de alto.
            3. w-auto: El ancho se ajustará automáticamente para respetar la proporción.
        --}}
        <img src="{{ $url }}" 
             alt="{{ $caption ?: 'Imagen' }}" 
             class="rounded-lg shadow-md mx-auto w-auto max-h-[400px] md:max-h-[500px] object-contain bg-gray-50 dark:bg-gray-800"
             loading="lazy">

        @if ($caption)
            <figcaption class="mt-3 text-center text-xs md:text-sm text-gray-500 italic">
                {{ $caption }}
            </figcaption>
        @endif
    </figure>
</div>