@props(['gallery'])

<a href="{{ route('galleries.show', $gallery) }}"
   class="group relative block w-full aspect-video bg-gray-800 rounded-lg overflow-hidden shadow-lg transition-transform duration-300 ease-in-out hover:scale-105">

    {{-- Imagen de fondo --}}
    @if ($gallery->images->isNotEmpty())
        <img src="{{ asset('storage/' . $gallery->images->first()->path) }}" alt="{{ $gallery->name }}"
             class="absolute inset-0 w-full h-full object-cover transition-opacity duration-300 group-hover:opacity-80">
    @else
        {{-- Placeholder si no hay imagen --}}
        <div class="flex items-center justify-center h-full">
            <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        </div>
    @endif

    {{-- Overlay y Título --}}
    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-black/20"></div>
    <div class="absolute bottom-0 left-0 p-4 md:p-6">
        <h3 class="text-lg md:text-xl font-bold text-white text-shadow">
            {{ $gallery->name }}
        </h3>
        <span class="text-sm text-gray-300">{{ $gallery->images_count }} {{ Str::plural('foto', $gallery->images_count) }}</span>
    </div>
</a>