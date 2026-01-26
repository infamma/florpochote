@props(['content'])

@php
    // Buscamos la galería en la base de datos usando el ID guardado.
    // Cargamos las imágenes relacionadas para evitar consultas N+1.
    $gallery = \App\Models\Gallery::with('images')->find($content['gallery_id'] ?? null);
@endphp

@if ($gallery && $gallery->images->count())
    <div class="max-w-6xl mx-auto">
        <h3 class="text-2xl font-bold mb-6 text-center">{{ $gallery->name }}</h3>

        {{-- Usamos Spotlight.js para la visualización de imágenes en lightbox. --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" data-spotlight="group">
            @foreach ($gallery->images as $image)
                <a href="{{ asset('storage/' . $image->path) }}"
                   class="group relative block w-full aspect-square bg-gray-800 rounded-lg overflow-hidden shadow-lg transition-transform duration-300 ease-in-out hover:scale-105"
                   data-title="{{ $image->alt_text ?: $gallery->name }}"
                   data-description="{{ $image->caption }}">
                    <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->alt_text ?: 'Imagen de la galería' }}"
                         class="absolute inset-0 w-full h-full object-cover transition-opacity duration-300 group-hover:opacity-75">
                </a>
            @endforeach
        </div>
    </div>
@endif