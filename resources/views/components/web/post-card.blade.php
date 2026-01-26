@props(['post'])

@php
    // Si el post tiene imagen asociada, úsala; si no, usa la imagen por defecto
    $imagePath = $post->image ? asset('storage/' . $post->image->path) : asset('images/default-post.jpg');
@endphp

<div 
    x-data="{ open: false }" 
    class="group relative rounded-lg overflow-hidden shadow-lg aspect-video flex-shrink-0 snap-start w-80" {{-- Tamaño fijo --}}
>
    {{-- Imagen de fondo con aspect-ratio fijo --}}
    <a href="#" @click.prevent="open = true" class="block w-full h-full">
        <div class="aspect-video w-full h-full overflow-hidden">
            <img src="{{ $imagePath }}" alt="{{ $post->title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" />
        </div>
    </a>

    {{-- Overlay y Título --}}
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
    <div class="absolute bottom-0 left-0 p-4">
        <h3 class="text-lg font-bold text-white mb-2">{{ $post->title }}</h3>
        <div class="text-gray-300 text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            {{ $post->excerpt }}
        </div>
    </div>

    {{-- MODAL --}}
    <div 
        x-show="open" 
        x-cloak 
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70"
        @click.away="open = false"
    >
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-2xl max-w-lg w-full p-8 relative">
            <button @click="open = false" class="absolute top-4 right-4 text-gray-500 hover:text-gray-900 dark:hover:text-white text-2xl">&times;</button>
            <img src="{{ $imagePath }}" alt="{{ $post->title }}" class="w-full h-48 object-cover rounded-lg mb-6" />
            <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">{{ $post->title }}</h2>
            <div class="text-gray-700 dark:text-gray-300 prose prose-invert max-w-none">
                {!! $post->body !!}
            </div>
        </div>
    </div>
</div>